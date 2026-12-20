<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\LoginController;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RouteController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\RoleMenuController;
use App\Http\Controllers\RolePermissionController;
use App\Http\Controllers\ApiKeyController;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\HealthController;

Auth::routes();

if (!isProduction()) {
    Route::get('component-ui', function() {
        return view('components-showcase');
    });
}

Route::group(['middleware' => ['auth']], function () {
    Route::get('/', [DashboardController::class, 'index'])->name('home');
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::post('leave-impersonate', [UserController::class, 'leaveImpersonate'])->name('leave-impersonate');

    // ---------------------- Self-Service Routes ------------------ //
    Route::group(['prefix' => 'profile'], function () {
        Route::get('/', [ProfileController::class, 'index'])->name('profile.index');
        Route::put('/', [ProfileController::class, 'update'])->name('profile.update');
        Route::put('password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    });

    Route::group(['prefix' => 'notification'], function () {
        Route::get('/', [NotificationController::class, 'index'])->name('notification.index');
        Route::post('read-all', [NotificationController::class, 'readAll'])->name('notification.read-all');
        Route::post('{id}/read', [NotificationController::class, 'read'])->name('notification.read');
        Route::delete('{id}', [NotificationController::class, 'destroy'])->name('notification.destroy');
    });

    Route::group(['middleware' => ['permission']], function () {
        Route::post('impersonate/{user}', [UserController::class, 'impersonate'])->name('impersonate');

        // ---------------------- Super Admin Routes ------------------ //
        Route::group(['prefix' => 'user'], function () {
            Route::get('/', [UserController::class, 'index'])->name('user.index');
            Route::get('create', [UserController::class, 'create'])->name('user.create');
            Route::get('edit/{id}', [UserController::class, 'edit'])->name('user.edit');
            Route::get('change-password/{id}', [UserController::class, 'changePassword'])->name('user.change-password');
            Route::post('toggle-status/{id}', [UserController::class, 'toggleStatus'])->name('user.toggle-status');

            Route::post('/', [UserController::class, 'store'])->name('user.store');
            Route::put('/{id}', [UserController::class, 'update'])->name('user.update');
            Route::put('update-password/{id}', [UserController::class, 'updatePassword'])->name('user.update-password');
            Route::delete('/{id}', [UserController::class, 'destroy'])->name('user.destroy');
        });

        Route::group(['prefix' => 'role'], function () {
            Route::get('/', [RoleController::class, 'index'])->name('role.index');
            Route::get('create', [RoleController::class, 'create'])->name('role.create');
            Route::get('edit/{id}', [RoleController::class, 'edit'])->name('role.edit');
            
            // Role Menu Management
            Route::get('menu/{id}', [RoleMenuController::class, 'show'])->name('role.menu.show');
            Route::post('menu/{id}', [RoleMenuController::class, 'update'])->name('role.menu.update');
            
            // Role Permission Management
            Route::get('permission/{id}', [RolePermissionController::class, 'show'])->name('role.permission.show');
            Route::post('permission/{id}', [RolePermissionController::class, 'update'])->name('role.permission.update');

            Route::post('/', [RoleController::class, 'store'])->name('role.store');
            Route::put('/{id}', [RoleController::class, 'update'])->name('role.update');
            Route::delete('/{id}', [RoleController::class, 'destroy'])->name('role.destroy');
        });

        Route::group(['prefix' => 'route'], function () {
            Route::get('/', [RouteController::class, 'index'])->name('route.index');
            Route::get('create', [RouteController::class, 'create'])->name('route.create');
            Route::get('edit/{id}', [RouteController::class, 'edit'])->name('route.edit');

            Route::post('/', [RouteController::class, 'store'])->name('route.store');
            Route::put('/{id}', [RouteController::class, 'update'])->name('route.update');
            Route::delete('/{id}', [RouteController::class, 'destroy'])->name('route.destroy');
        });

        Route::group(['prefix' => 'menu'], function () {
            Route::get('/', [MenuController::class, 'index'])->name('menu.index');
            Route::get('create', [MenuController::class, 'create'])->name('menu.create');
            Route::get('edit/{id}', [MenuController::class, 'edit'])->name('menu.edit');

            Route::post('/', [MenuController::class, 'store'])->name('menu.store');
            Route::put('/{id}', [MenuController::class, 'update'])->name('menu.update');
            Route::delete('/{id}', [MenuController::class, 'destroy'])->name('menu.destroy');
        });

        Route::group(['prefix' => 'api-key'], function () {
            Route::get('/', [ApiKeyController::class, 'index'])->name('api-key.index');
            Route::get('create', [ApiKeyController::class, 'create'])->name('api-key.create');
            Route::get('edit/{id}', [ApiKeyController::class, 'edit'])->name('api-key.edit');
            Route::post('/', [ApiKeyController::class, 'store'])->name('api-key.store');
            Route::put('/{id}', [ApiKeyController::class, 'update'])->name('api-key.update');
            Route::post('regenerate/{id}', [ApiKeyController::class, 'regenerate'])->name('api-key.regenerate');
            Route::post('toggle-status/{id}', [ApiKeyController::class, 'toggleStatus'])->name('api-key.toggle-status');
            Route::delete('/{id}', [ApiKeyController::class, 'destroy'])->name('api-key.destroy');
        });

        Route::group(['prefix' => 'activity-log'], function () {
            Route::get('/', [ActivityLogController::class, 'index'])->name('activity-log.index');
            Route::get('show/{id}', [ActivityLogController::class, 'show'])->name('activity-log.show');
        });

        Route::group(['prefix' => 'setting'], function () {
            Route::get('/', [SettingController::class, 'index'])->name('setting.index');
            Route::put('/', [SettingController::class, 'update'])->name('setting.update');
        });

        Route::group(['prefix' => 'health'], function () {
            Route::get('/', [HealthController::class, 'index'])->name('health.index');
            Route::post('clear-cache', [HealthController::class, 'clearCache'])->name('health.clear-cache');
        });
    });
});