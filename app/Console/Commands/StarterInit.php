<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class StarterInit extends Command
{
    protected $signature = 'starter:init
                            {--skip-db : Lewati langkah migrate dan seed database}
                            {--force : Jalankan tanpa pertanyaan konfirmasi (non-interaktif)}';

    protected $description = 'Bootstrap cepat saat memulai project baru dari Laravel Starter Kit';

    public function handle(): int
    {
        $this->info('=== Laravel Starter Kit Bootstrap ===');

        // 1. Ensure .env exists
        $envPath = base_path('.env');
        $envExamplePath = base_path('.env.example');

        if (!File::exists($envPath)) {
            if (!File::exists($envExamplePath)) {
                $this->error('File .env.example tidak ditemukan.');
                return self::FAILURE;
            }
            File::copy($envExamplePath, $envPath);
            $this->info('[OK] File .env dibuat dari .env.example.');
        } else {
            $this->line('[SKIP] File .env sudah ada.');
        }

        // 2. Generate APP_KEY if empty
        if (!$this->envFileHasValue($envPath, 'APP_KEY')) {
            $this->call('key:generate', ['--ansi' => true]);
        } else {
            $this->line('[SKIP] APP_KEY sudah terisi.');
        }

        // 3. Generate JWT_SECRET if empty
        if (!$this->envFileHasValue($envPath, 'JWT_SECRET')) {
            try {
                $this->call('jwt:secret', ['--ansi' => true, '--force' => true]);
            } catch (\Throwable $e) {
                $this->warn('Gagal menjalankan jwt:secret: ' . $e->getMessage());
            }
        } else {
            $this->line('[SKIP] JWT_SECRET sudah terisi.');
        }

        // 4. Create storage symlink if missing
        if (!File::exists(public_path('storage'))) {
            $this->call('storage:link');
        } else {
            $this->line('[SKIP] Symlink public/storage sudah ada.');
        }

        // 5. Optional safe migrate & seed (never runs destructive commands)
        if (!$this->option('skip-db')) {
            $dbReady = false;
            try {
                DB::connection()->getPdo();
                $dbReady = true;
            } catch (\Throwable $e) {
                $this->warn('[WARN] Database belum dapat dihubungi: ' . $e->getMessage());
                $this->line('Atur koneksi DB di .env lalu jalankan: php artisan migrate --seed');
            }

            if ($dbReady) {
                $shouldMigrate = $this->option('force') || $this->confirm('Jalankan migrasi database (php artisan migrate)?', true);
                if ($shouldMigrate) {
                    $this->call('migrate', ['--force' => (bool) $this->option('force')]);
                }

                $shouldSeed = $this->option('force') || $this->confirm('Jalankan seeder awal (php artisan db:seed)?', false);
                if ($shouldSeed) {
                    $this->call('db:seed', ['--force' => (bool) $this->option('force')]);
                    $this->call('routes:sync', ['--assign-superadmin' => true]);
                }
            }
        } else {
            $this->line('[SKIP] Langkah database dilewati (--skip-db).');
        }

        // 6. Clear stale caches
        $this->call('config:clear');
        $this->call('cache:clear');
        $this->call('view:clear');

        $this->newLine();
        $this->info('Bootstrap selesai! Project siap dikembangkan.');

        return self::SUCCESS;
    }

    private function envFileHasValue(string $envPath, string $key): bool
    {
        if (!File::exists($envPath)) {
            return false;
        }

        $content = File::get($envPath);
        if (preg_match('/^' . preg_quote($key, '/') . '=(.*)$/m', $content, $matches)) {
            return trim($matches[1], " \t\n\r\0\x0B\"'") !== '';
        }

        return false;
    }
}
