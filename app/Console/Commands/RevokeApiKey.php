<?php

namespace App\Console\Commands;

use App\Models\ApiKey;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;

class RevokeApiKey extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'api:revoke-key
                            {prefix : The non-secret prefix of the API key to revoke}
                            {--permanent : Permanently delete the key instead of deactivating}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Revoke or delete an API key';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $prefix = $this->argument('prefix');
        $permanent = $this->option('permanent');

        $exitCode = 0;
        $action = null;

        $apiKey = ApiKey::where('key_prefix', $prefix)->first();

        if (!$apiKey) {
            $this->error("API key with prefix {$prefix} not found.");
            $exitCode = 1;
        } else {
            // Show API key details
            $this->info('API Key Details:');
            $this->table(
                ['Property', 'Value'],
                [
                    ['Prefix', $apiKey->key_prefix],
                    ['Name', $apiKey->name],
                    ['Application', $apiKey->application ?? 'N/A'],
                    ['Status', $apiKey->is_active ? 'Active' : 'Inactive'],
                    ['Created', $apiKey->created_at->format('Y-m-d H:i:s')],
                    ['Last Used', $apiKey->last_used_at ? $apiKey->last_used_at->format('Y-m-d H:i:s') : 'Never'],
                ]
            );

            // Confirm action and perform it if confirmed
            if ($permanent) {
                if ($this->confirm('Are you sure you want to PERMANENTLY DELETE this API key?')) {
                    $apiKey->forceDelete();
                    $action = 'deleted';
                } else {
                    $this->info('Operation cancelled.');
                }
            } else {
                if ($this->confirm('Are you sure you want to DEACTIVATE this API key?')) {
                    $apiKey->update([
                        'is_active' => false,
                        'updated_by' => auth()->id(),
                    ]);
                    $action = 'deactivated';
                } else {
                    $this->info('Operation cancelled.');
                }
            }

            // If an action was taken, clear caches and show message
            if (!is_null($action)) {
                Cache::forget('api_key_' . $apiKey->key_hash);
                Cache::forget('api_rate_limit_' . $apiKey->id);
                RateLimiter::clear('api_rate_limit_' . $apiKey->id);
                $this->info("✅ API key successfully {$action}!");
            }
        }

        return $exitCode;
    }
}
