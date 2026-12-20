<?php

namespace App\Http\Controllers;

use App\Http\Requests\ApiKey\StoreApiKeyRequest;
use App\Http\Requests\ApiKey\UpdateApiKeyRequest;
use App\Models\ApiKey;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Session;

class ApiKeyController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));
        $status = (string) $request->input('status', '');

        $apiKeys = ApiKey::with(['creator'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('application', 'like', "%{$search}%")
                        ->orWhere('key_prefix', 'like', "%{$search}%");
                });
            })
            ->when($status === 'active', function ($query) {
                $query->where('is_active', true)
                    ->where(function ($q) {
                        $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
                    });
            })
            ->when($status === 'inactive', fn ($query) => $query->where('is_active', false))
            ->when($status === 'expired', fn ($query) => $query->whereNotNull('expires_at')->where('expires_at', '<=', now()))
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        $totalKeys = ApiKey::count();
        $activeKeys = ApiKey::where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->count();
        $expiredKeys = ApiKey::whereNotNull('expires_at')->where('expires_at', '<=', now())->count();

        return view('pages.api-key.index', get_defined_vars());
    }

    public function create()
    {
        return view('pages.api-key.create', get_defined_vars())->renderSections()['content'];
    }

    public function edit($id)
    {
        $data = ApiKey::findOrFail($id);

        return view('pages.api-key.edit', get_defined_vars())->renderSections()['content'];
    }

    public function store(StoreApiKeyRequest $request)
    {
        $data = $request->validated();

        DB::beginTransaction();

        try {
            $rawKey = ApiKey::generate();

            $payload = [
                'name' => $data['name'],
                'application' => $data['application'] ?? null,
                'description' => $data['description'] ?? null,
                'key_prefix' => ApiKey::prefixFromRawKey($rawKey),
                'key_hash' => ApiKey::hashRawKey($rawKey),
                'ip_whitelist' => $this->parseList($data['ip_whitelist'] ?? null),
                'permissions' => $this->parseList($data['permissions'] ?? null),
                'rate_limit' => (int) $data['rate_limit'],
                'expires_at' => $data['expires_at'] ?? null,
                'is_active' => $request->boolean('is_active'),
                'created_by' => auth()->id(),
                'updated_by' => auth()->id(),
            ];

            $apiKey = ApiKey::create($payload);
            logActivity('CREATE', 'API Key', "Membuat API key baru: {$apiKey->name} ({$apiKey->key_prefix})");

            DB::commit();

            Session::flash('generated_api_key', [
                'name' => $apiKey->name,
                'key' => $rawKey,
            ]);
            Session::flash('notification', ['level' => 'success', 'message' => 'API key berhasil dibuat. Simpan key yang ditampilkan sekarang karena hanya muncul sekali.']);

            return redirect()->route('api-key.index');
        } catch (Exception $ex) {
            DB::rollBack();
            Log::error($ex->getMessage());
            Session::flash('notification', ['level' => 'error', 'message' => 'Gagal membuat API key.']);

            return redirect()->back()->withInput();
        }
    }

    public function update(UpdateApiKeyRequest $request, $id)
    {
        $data = $request->validated();

        DB::beginTransaction();

        try {
            $apiKey = ApiKey::findOrFail($id);

            $apiKey->update([
                'name' => $data['name'],
                'application' => $data['application'] ?? null,
                'description' => $data['description'] ?? null,
                'ip_whitelist' => $this->parseList($data['ip_whitelist'] ?? null),
                'permissions' => $this->parseList($data['permissions'] ?? null),
                'rate_limit' => (int) $data['rate_limit'],
                'expires_at' => $data['expires_at'] ?? null,
                'is_active' => $request->boolean('is_active'),
                'updated_by' => auth()->id(),
            ]);

            $this->clearApiKeyCache($apiKey);
            logActivity('UPDATE', 'API Key', "Memperbarui API key: {$apiKey->name} ({$apiKey->key_prefix})");

            DB::commit();
            Session::flash('notification', ['level' => 'success', 'message' => 'API key berhasil diperbarui.']);

            return redirect()->route('api-key.index');
        } catch (Exception $ex) {
            DB::rollBack();
            Log::error($ex->getMessage());
            Session::flash('notification', ['level' => 'error', 'message' => 'Gagal memperbarui API key.']);

            return redirect()->back()->withInput();
        }
    }

    public function regenerate($id)
    {
        DB::beginTransaction();

        try {
            $apiKey = ApiKey::findOrFail($id);
            $oldHash = $apiKey->key_hash;
            $rawKey = ApiKey::generate();

            $apiKey->update([
                'key_prefix' => ApiKey::prefixFromRawKey($rawKey),
                'key_hash' => ApiKey::hashRawKey($rawKey),
                'updated_by' => auth()->id(),
            ]);

            Cache::forget('api_key_' . $oldHash);
            $this->clearApiKeyCache($apiKey);
            logActivity('REGENERATE', 'API Key', "Membuat ulang secret API key: {$apiKey->name}");

            DB::commit();

            Session::flash('generated_api_key', [
                'name' => $apiKey->name,
                'key' => $rawKey,
            ]);
            Session::flash('notification', ['level' => 'success', 'message' => 'API key berhasil dibuat ulang. Key lama sudah tidak berlaku.']);

            return redirect()->route('api-key.index');
        } catch (Exception $ex) {
            DB::rollBack();
            Log::error($ex->getMessage());
            Session::flash('notification', ['level' => 'error', 'message' => 'Gagal membuat ulang API key.']);

            return redirect()->back();
        }
    }

    public function toggleStatus($id)
    {
        DB::beginTransaction();

        try {
            $apiKey = ApiKey::findOrFail($id);
            $apiKey->is_active = !$apiKey->is_active;
            $apiKey->updated_by = auth()->id();
            $apiKey->save();

            $this->clearApiKeyCache($apiKey);
            $statusLabel = $apiKey->is_active ? 'diaktifkan' : 'dinonaktifkan';
            logActivity('TOGGLE_STATUS', 'API Key', "API key {$apiKey->name} {$statusLabel}.");

            DB::commit();

            return response()->json([
                'success' => true,
                'is_active' => $apiKey->is_active,
                'message' => "API key {$apiKey->name} berhasil {$statusLabel}.",
            ]);
        } catch (Exception $ex) {
            DB::rollBack();
            Log::error($ex->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui status API key.',
            ], 500);
        }
    }

    public function destroy($id)
    {
        DB::beginTransaction();

        try {
            $apiKey = ApiKey::findOrFail($id);
            $name = $apiKey->name;

            $apiKey->deleted_by = auth()->id();
            $apiKey->updated_by = auth()->id();
            $apiKey->is_active = false;
            $apiKey->save();
            $apiKey->delete();

            $this->clearApiKeyCache($apiKey);
            logActivity('DELETE', 'API Key', "Menghapus API key: {$name}");

            DB::commit();
            Session::flash('notification', ['level' => 'success', 'message' => 'API key berhasil dihapus.']);

            return redirect()->route('api-key.index');
        } catch (Exception $ex) {
            DB::rollBack();
            Log::error($ex->getMessage());
            Session::flash('notification', ['level' => 'error', 'message' => 'Gagal menghapus API key.']);

            return redirect()->back();
        }
    }

    private function clearApiKeyCache(ApiKey $apiKey): void
    {
        Cache::forget('api_key_' . $apiKey->key_hash);
        Cache::forget('api_rate_limit_' . $apiKey->id);
        RateLimiter::clear('api_rate_limit_' . $apiKey->id);
    }

    private function parseList(?string $raw): ?array
    {
        if ($raw === null || trim($raw) === '') {
            return null;
        }

        $items = preg_split('/[\r\n,]+/', $raw) ?: [];
        $items = array_values(array_unique(array_filter(array_map('trim', $items), fn ($v) => $v !== '')));

        return empty($items) ? null : $items;
    }
}
