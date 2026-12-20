<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;

class HealthController extends Controller
{
    public function index()
    {
        $checks = [];

        // 1. Database check
        $dbStart = microtime(true);
        try {
            DB::select('SELECT 1');
            $latency = round((microtime(true) - $dbStart) * 1000, 2);
            $checks[] = [
                'name' => 'Database',
                'status' => true,
                'detail' => config('database.default') . " ({$latency} ms)",
            ];
        } catch (Exception $ex) {
            $checks[] = [
                'name' => 'Database',
                'status' => false,
                'detail' => $ex->getMessage(),
            ];
        }

        // 2. Cache check
        try {
            $cacheKey = 'health_check_ping_' . now()->timestamp;
            Cache::put($cacheKey, 'ok', 10);
            $ok = Cache::get($cacheKey) === 'ok';
            Cache::forget($cacheKey);
            $checks[] = [
                'name' => 'Cache',
                'status' => $ok,
                'detail' => config('cache.default') . ($ok ? ' (baca/tulis OK)' : ' (gagal baca)'),
            ];
        } catch (Exception $ex) {
            $checks[] = [
                'name' => 'Cache',
                'status' => false,
                'detail' => $ex->getMessage(),
            ];
        }

        // 3. Storage check
        try {
            $probe = 'health-check-probe.txt';
            Storage::disk('local')->put($probe, 'ok');
            $ok = Storage::disk('local')->exists($probe);
            Storage::disk('local')->delete($probe);
            $checks[] = [
                'name' => 'Storage (local)',
                'status' => $ok,
                'detail' => $ok ? 'Writable' : 'Tidak dapat menulis file',
            ];
        } catch (Exception $ex) {
            $checks[] = [
                'name' => 'Storage (local)',
                'status' => false,
                'detail' => $ex->getMessage(),
            ];
        }

        // 4. Queue / Failed Jobs
        $pendingJobs = Schema::hasTable('jobs') ? DB::table('jobs')->count() : null;
        $failedJobs = Schema::hasTable('failed_jobs') ? DB::table('failed_jobs')->count() : null;
        $recentFailedJobs = Schema::hasTable('failed_jobs')
            ? DB::table('failed_jobs')->orderByDesc('failed_at')->limit(10)->get(['id', 'uuid', 'queue', 'exception', 'failed_at'])
            : collect();

        $checks[] = [
            'name' => 'Queue & Jobs',
            'status' => ($failedJobs ?? 0) === 0,
            'detail' => $pendingJobs === null
                ? 'Tabel queue belum tersedia'
                : "{$pendingJobs} pending, {$failedJobs} gagal (driver: " . config('queue.default') . ')',
        ];

        $allHealthy = collect($checks)->every(fn ($c) => $c['status'] === true);

        $diskFree = @disk_free_space(base_path());
        $diskTotal = @disk_total_space(base_path());
        $systemInfo = [
            'PHP Version' => PHP_VERSION,
            'Laravel Version' => app()->version(),
            'Environment' => app()->environment(),
            'Debug Mode' => config('app.debug') ? 'Aktif' : 'Nonaktif',
            'Timezone' => config('app.timezone'),
            'Theme Aktif' => config('theme.active', 'metronic'),
            'Disk Tersedia' => ($diskFree !== false && $diskTotal !== false)
                ? round($diskFree / 1073741824, 2) . ' GB / ' . round($diskTotal / 1073741824, 2) . ' GB'
                : '-',
        ];

        return view('pages.health.index', get_defined_vars());
    }

    public function clearCache()
    {
        try {
            Artisan::call('cache:clear');
            Artisan::call('view:clear');
            logActivity('CLEAR_CACHE', 'Sistem', 'Membersihkan cache aplikasi dan view.');

            Session::flash('notification', ['level' => 'success', 'message' => 'Cache aplikasi dan view berhasil dibersihkan.']);
        } catch (Exception $ex) {
            Log::error($ex->getMessage());
            Session::flash('notification', ['level' => 'error', 'message' => 'Gagal membersihkan cache.']);
        }

        return redirect()->route('health.index');
    }
}
