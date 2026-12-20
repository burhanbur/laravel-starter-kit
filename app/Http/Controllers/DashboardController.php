<?php

namespace App\Http\Controllers;

use App\Models\ApiKey;
use App\Models\Role;
use App\Models\User;
use App\Models\UserActivity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $totalUsers = User::count();
        $activeUsers = User::where('is_active', true)->count();
        $totalRoles = Role::count();
        $activeApiKeys = Schema::hasTable('api_keys')
            ? ApiKey::where('is_active', true)
                ->where(function ($q) {
                    $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
                })
                ->count()
            : 0;
        $failedJobsCount = Schema::hasTable('failed_jobs')
            ? DB::table('failed_jobs')->count()
            : 0;

        $recentActivities = Schema::hasTable('user_activities')
            ? UserActivity::with(['user'])->orderByDesc('created_at')->limit(8)->get()
            : collect();

        $recentUsers = User::with(['roles'])->orderByDesc('created_at')->limit(5)->get();

        return view('pages.dashboard.index', get_defined_vars());
    }
}
