<?php

namespace App\Console\Commands;

use App\Models\Role;
use App\Models\RolePermission;
use App\Models\Route as RouteModel;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route as RouteFacade;
use Illuminate\Support\Str;

class SyncRoutes extends Command
{
    protected $signature = 'routes:sync
                            {--assign-superadmin : Assign semua route hasil sinkronisasi ke role Super Admin (SA)}
                            {--prune : Soft-delete route di DB yang sudah tidak ada di routes/web.php}
                            {--dry-run : Tampilkan perubahan tanpa menyimpan ke database}';

    protected $description = 'Sinkronisasi named route ber-middleware permission dari Laravel Router ke tabel routes';

    public function handle(): int
    {
        $dryRun = (bool) $this->option('dry-run');
        $assignSA = (bool) $this->option('assign-superadmin');
        $prune = (bool) $this->option('prune');

        $discovered = $this->discoverPermissionRoutes();

        if (empty($discovered)) {
            $this->warn('Tidak ada named route dengan middleware "permission" yang ditemukan.');
            return self::SUCCESS;
        }

        $created = [];
        $updated = [];
        $unchanged = 0;
        $pruned = [];

        $existingByName = RouteModel::withTrashed()->get()->keyBy('name');

        if ($dryRun) {
            foreach ($discovered as $name => $meta) {
                $existing = $existingByName->get($name);
                if (!$existing) {
                    $created[] = $name;
                } elseif ($existing->trashed() || $existing->method !== $meta['method'] || $existing->module !== $meta['module']) {
                    $updated[] = $name;
                } else {
                    $unchanged++;
                }
            }

            if ($prune) {
                foreach ($existingByName as $name => $model) {
                    if (!$model->trashed() && !array_key_exists($name, $discovered)) {
                        $pruned[] = $name;
                    }
                }
            }

            $this->info('[DRY RUN] Tidak ada perubahan yang disimpan ke database.');
            $this->printSummary($created, $updated, $unchanged, $pruned, 0);

            return self::SUCCESS;
        }

        $assignedCount = 0;

        DB::beginTransaction();

        try {
            $syncedIds = [];

            foreach ($discovered as $name => $meta) {
                $existing = $existingByName->get($name);

                if (!$existing) {
                    $model = RouteModel::create([
                        'name' => $name,
                        'method' => $meta['method'],
                        'module' => $meta['module'],
                        'description' => $meta['description'],
                    ]);
                    $created[] = $name;
                    $syncedIds[] = $model->id;
                } else {
                    $dirty = $existing->trashed() || $existing->method !== $meta['method'] || $existing->module !== $meta['module'];

                    if ($existing->trashed()) {
                        $existing->restore();
                    }

                    if ($dirty) {
                        $existing->update([
                            'method' => $meta['method'],
                            'module' => $meta['module'],
                            'description' => $existing->description ?: $meta['description'],
                        ]);
                        $updated[] = $name;
                    } else {
                        $unchanged++;
                    }

                    $syncedIds[] = $existing->id;
                }
            }

            if ($prune) {
                foreach ($existingByName as $name => $model) {
                    if (!$model->trashed() && !array_key_exists($name, $discovered)) {
                        $model->delete();
                        $pruned[] = $name;
                    }
                }
            }

            if ($assignSA && !empty($syncedIds)) {
                $saRole = Role::where('code', 'SA')->first();
                if (!$saRole) {
                    $this->warn('Role dengan kode "SA" tidak ditemukan. Lewati opsi --assign-superadmin.');
                } else {
                    $alreadyAssigned = RolePermission::where('role_id', $saRole->id)
                        ->whereIn('route_id', $syncedIds)
                        ->pluck('route_id')
                        ->all();

                    foreach (array_diff($syncedIds, $alreadyAssigned) as $routeId) {
                        RolePermission::create([
                            'role_id' => $saRole->id,
                            'route_id' => $routeId,
                            'created_by' => null,
                        ]);
                        $assignedCount++;
                    }
                }
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->error('Gagal sinkronisasi routes: ' . $e->getMessage());
            return self::FAILURE;
        }

        $this->printSummary($created, $updated, $unchanged, $pruned, $assignedCount);

        return self::SUCCESS;
    }

    /**
     * Collect all named routes guarded by the "permission" middleware.
     *
     * @return array<string, array{method: string, module: string, description: string}>
     */
    private function discoverPermissionRoutes(): array
    {
        $result = [];

        foreach (RouteFacade::getRoutes() as $route) {
            $name = $route->getName();
            if (!$name) {
                continue;
            }

            $middlewares = $route->gatherMiddleware();
            if (!in_array('permission', $middlewares, true)) {
                continue;
            }

            $methods = array_values(array_diff($route->methods(), ['HEAD', 'OPTIONS']));
            $method = strtoupper($methods[0] ?? 'GET');
            $module = $this->deriveModule($name);

            $result[$name] = [
                'method' => $method,
                'module' => $module,
                'description' => "Akses route {$name} ({$method})",
            ];
        }

        ksort($result);

        return $result;
    }

    private function deriveModule(string $routeName): string
    {
        $prefix = Str::before($routeName, '.');

        return match ($prefix) {
            'user' => 'Users',
            'role' => 'Roles',
            'route' => 'Routes',
            'menu' => 'Menus',
            'api-key' => 'API Key',
            'activity-log' => 'Activity Log',
            'setting' => 'Settings',
            'health' => 'System',
            'impersonate', 'leave-impersonate' => 'Impersonate',
            default => Str::of($prefix)->replace(['-', '_'], ' ')->title()->toString(),
        };
    }

    private function printSummary(array $created, array $updated, int $unchanged, array $pruned, int $assignedCount): void
    {
        $this->table(
            ['Status', 'Jumlah'],
            [
                ['Ditambahkan', count($created)],
                ['Diperbarui / Dipulihkan', count($updated)],
                ['Tidak berubah', $unchanged],
                ['Dihapus (prune)', count($pruned)],
                ['Assign ke Super Admin', $assignedCount],
            ]
        );

        if (!empty($created)) {
            $this->line('<fg=green>Route baru:</> ' . implode(', ', $created));
        }
        if (!empty($updated)) {
            $this->line('<fg=yellow>Route diperbarui:</> ' . implode(', ', $updated));
        }
        if (!empty($pruned)) {
            $this->line('<fg=red>Route di-prune:</> ' . implode(', ', $pruned));
        }
    }
}
