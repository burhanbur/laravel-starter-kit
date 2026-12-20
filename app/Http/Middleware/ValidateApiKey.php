<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\ApiKey;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use App\Traits\ApiResponse;

class ValidateApiKey
{
    use ApiResponse;
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ?string $permission = null): Response
    {
        $apiKey = $request->header('X-API-KEY');

        $error = null;
        $apiKeyModel = null;

        if (empty($apiKey)) {
            $error = $this->errorResponse(
                'API key is required. Please provide X-API-KEY header.',
                401
            );
        } else {
            $keyHash = ApiKey::hashRawKey($apiKey);
            $keyPrefix = ApiKey::prefixFromRawKey($apiKey);
            $cacheKey = 'api_key_' . $keyHash;
            $apiKeyModel = Cache::remember($cacheKey, now()->addMinutes(5), function () use ($keyHash, $keyPrefix) {
                return ApiKey::query()
                    ->where('key_prefix', $keyPrefix)
                    ->where('key_hash', $keyHash)
                    ->first();
            });

            if (!$apiKeyModel || !hash_equals($apiKeyModel->key_hash, $keyHash)) {
                Log::warning('Invalid API key attempt', [
                    'key_prefix' => $keyPrefix,
                    'ip' => $request->ip(),
                    'url' => $request->fullUrl(),
                ]);

                $error = $this->errorResponse('Invalid API key.', 401);
            } elseif (!$apiKeyModel->isValid()) {
                Log::warning('Expired or inactive API key used', [
                    'api_key_id' => $apiKeyModel->id,
                    'application' => $apiKeyModel->application,
                    'ip' => $request->ip(),
                ]);

                $error = $this->errorResponse('API key is expired or inactive.', 401);
            } elseif (!$apiKeyModel->isIpAllowed($request->ip())) {
                Log::warning('API key used from unauthorized IP', [
                    'api_key_id' => $apiKeyModel->id,
                    'application' => $apiKeyModel->application,
                    'ip' => $request->ip(),
                    'allowed_ips' => $apiKeyModel->ip_whitelist,
                ]);

                $error = $this->errorResponse(
                    'Your IP address is not authorized to use this API key.',
                    403
                );
            } elseif ($permission && !$apiKeyModel->hasPermission($permission)) {
                Log::warning('API key used without proper permission', [
                    'api_key_id' => $apiKeyModel->id,
                    'application' => $apiKeyModel->application,
                    'required_permission' => $permission,
                    'ip' => $request->ip(),
                ]);

                $error = $this->errorResponse(
                    'Insufficient permissions for this endpoint.',
                    403
                );
            } else {
                // Atomic per-key rate limiting (60s window)
                $rateLimitKey = 'api_rate_limit_' . $apiKeyModel->id;
                $maxAttempts = max(1, (int) $apiKeyModel->rate_limit);

                if (RateLimiter::tooManyAttempts($rateLimitKey, $maxAttempts)) {
                    $retryAfter = RateLimiter::availableIn($rateLimitKey);
                    $error = $this->errorResponse(
                        'Rate limit exceeded. Please try again in ' . $retryAfter . ' seconds.',
                        429
                    );
                } else {
                    RateLimiter::hit($rateLimitKey, 60);

                    // Record usage asynchronously without mutating updated_at or firing model events
                    $apiKeyId = $apiKeyModel->id;
                    dispatch(function () use ($apiKeyId) {
                        ApiKey::whereKey($apiKeyId)->update(['last_used_at' => now()]);
                    })->afterResponse();

                    // Attach API key to request for later use
                    $request->attributes->set('api_key', $apiKeyModel);
                }
            }
        }

        if (!is_null($error)) {
            return $error;
        }

        return $next($request);
    }
}
