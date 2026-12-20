<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;

use App\Models\Role;
use App\Models\Route;
use App\Models\RolePermission;

use Exception;

class RolePermissionController extends Controller
{
    /**
     * Display the role permission configuration form
     */
    public function show($id)
    {
        try {
            $role = Role::findOrFail($id);
            
            // Eager-load all routes grouped by module (avoids N+1 query in view)
            $routesByGroup = Route::whereNotNull('module')
                ->orderBy('module', 'asc')
                ->orderBy('name', 'asc')
                ->get()
                ->groupBy('module');

            $groups = $routesByGroup->keys()->map(fn ($module) => (object) ['group' => $module]);

            // Get existing role permissions
            $myRoutes = RolePermission::where('role_id', $id)
                ->pluck('route_id')
                ->toArray();

            return view('pages.role.permission', get_defined_vars());
        } catch (Exception $ex) {
            Log::error($ex->getMessage());
            Session::flash('notification', ['level' => 'error', 'message' => 'Gagal memuat konfigurasi permission.']);
            return redirect()->route('role.index');
        }
    }

    /**
     * Update the role permission configuration
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'route_id' => ['nullable', 'array'],
            'route_id.*' => ['uuid', 'exists:routes,id'],
        ], [
            'route_id.*.exists' => 'Route permission yang dipilih tidak valid.',
        ]);

        DB::beginTransaction();

        try {
            $role = Role::findOrFail($id);

            // Delete existing role permissions
            RolePermission::where('role_id', $id)->delete();

            // Deduplicate route IDs from request
            $routeIds = array_values(array_unique(array_filter((array) $request->input('route_id', []))));

            // Create new role permissions
            foreach ($routeIds as $routeId) {
                RolePermission::create([
                    'role_id' => $id,
                    'route_id' => $routeId,
                    'created_by' => auth()->user()->id,
                ]);
            }

            logActivity('UPDATE', 'Role Permission', "Memperbarui permission peran {$role->name} (" . count($routeIds) . " route).");

            DB::commit();
            Session::flash('notification', ['level' => 'success', 'message' => 'Konfigurasi permission role berhasil diperbarui.']);
            return redirect()->route('role.index');
        } catch (Exception $ex) {
            DB::rollBack();
            Log::error($ex->getMessage());
            Session::flash('notification', ['level' => 'error', 'message' => 'Gagal memperbarui konfigurasi permission role.']);
            return redirect()->back();
        }
    }

    /**
     * Get routes by module/group
     */
    public function getRoutesByGroup($group)
    {
        return Route::where('module', $group)
            ->orderBy('name', 'asc')
            ->get();
    }
}
