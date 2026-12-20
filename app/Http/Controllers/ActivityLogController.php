<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserActivity;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $userId = (string) $request->input('user_id', '');
        $module = (string) $request->input('module', '');
        $action = (string) $request->input('action', '');
        $dateFrom = (string) $request->input('date_from', '');
        $dateTo = (string) $request->input('date_to', '');
        $search = trim((string) $request->input('search', ''));

        $activities = UserActivity::with(['user'])
            ->when($userId !== '', fn ($query) => $query->where('user_id', $userId))
            ->when($module !== '', fn ($query) => $query->where('module', $module))
            ->when($action !== '', fn ($query) => $query->where('action', $action))
            ->when($dateFrom !== '', fn ($query) => $query->whereDate('created_at', '>=', $dateFrom))
            ->when($dateTo !== '', fn ($query) => $query->whereDate('created_at', '<=', $dateTo))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('description', 'like', "%{$search}%")
                        ->orWhere('ip_address', 'like', "%{$search}%")
                        ->orWhere('module', 'like', "%{$search}%")
                        ->orWhere('action', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('created_at')
            ->paginate(20)
            ->withQueryString();

        $users = User::orderBy('name')->get(['id', 'name', 'username']);
        $modules = UserActivity::query()->select('module')->distinct()->orderBy('module')->pluck('module');
        $actions = UserActivity::query()->select('action')->distinct()->orderBy('action')->pluck('action');

        return view('pages.activity-log.index', get_defined_vars());
    }

    public function show($id)
    {
        $data = UserActivity::with(['user'])->findOrFail($id);

        return view('pages.activity-log.show', get_defined_vars())->renderSections()['content'];
    }
}
