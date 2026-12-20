@extends('layouts.main')

@section('title', config('app.alias') . ' | Dashboard')

@push('styles')
<style>
    .sk-dash-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
        gap: 1rem;
        margin-bottom: 1.5rem;
    }
    .sk-dash-stat {
        border: 1px solid rgba(100, 116, 139, 0.16);
        border-radius: 10px;
        padding: 1.25rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: var(--bs-body-bg, #ffffff);
        box-shadow: 0 1px 4px rgba(15, 23, 42, 0.04);
    }
    .sk-dash-stat-label {
        font-size: 0.78rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        color: #64748b;
        margin-bottom: 0.3rem;
    }
    .sk-dash-stat-value {
        font-size: 1.75rem;
        font-weight: 700;
        line-height: 1.1;
    }
    .sk-dash-stat-sub {
        font-size: 0.76rem;
        color: #94a3b8;
        margin-top: 0.25rem;
    }
    .sk-dash-icon {
        width: 46px;
        height: 46px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        flex-shrink: 0;
    }
    .sk-dash-avatar {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.75rem;
        background: rgba(59, 130, 246, 0.12);
        color: #2563eb;
        margin-right: 10px;
        flex-shrink: 0;
    }
    .sk-dash-user-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.7rem 0;
        border-bottom: 1px solid rgba(100, 116, 139, 0.12);
    }
    .sk-dash-user-row:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }
</style>
@endpush

@section('content')
    <div class="mb-3">
        <h4 class="font-weight-bold fw-bold mb-1">Selamat datang, {{ auth()->user()->name ?? 'Pengguna' }}</h4>
        <p class="text-muted small mb-0">Ringkasan singkat kondisi sistem dan aktivitas terbaru pada {{ config('app.name') }}.</p>
    </div>

    <div class="sk-dash-stats">
        <div class="sk-dash-stat">
            <div>
                <div class="sk-dash-stat-label">Pengguna Aktif</div>
                <div class="sk-dash-stat-value text-primary">{{ number_format($activeUsers) }}</div>
                <div class="sk-dash-stat-sub">dari {{ number_format($totalUsers) }} total pengguna</div>
            </div>
            <span class="sk-dash-icon" style="background: rgba(59, 130, 246, 0.12); color: #2563eb;">
                <i class="fa fa-users"></i>
            </span>
        </div>

        <div class="sk-dash-stat">
            <div>
                <div class="sk-dash-stat-label">Total Peran</div>
                <div class="sk-dash-stat-value">{{ number_format($totalRoles) }}</div>
                <div class="sk-dash-stat-sub">Konfigurasi RBAC aktif</div>
            </div>
            <span class="sk-dash-icon" style="background: rgba(99, 102, 241, 0.12); color: #4f46e5;">
                <i class="fa fa-user-shield"></i>
            </span>
        </div>

        <div class="sk-dash-stat">
            <div>
                <div class="sk-dash-stat-label">API Key Aktif</div>
                <div class="sk-dash-stat-value text-success">{{ number_format($activeApiKeys) }}</div>
                <div class="sk-dash-stat-sub">Siap digunakan integrasi</div>
            </div>
            <span class="sk-dash-icon" style="background: rgba(16, 185, 129, 0.12); color: #059669;">
                <i class="fa fa-key"></i>
            </span>
        </div>

        <div class="sk-dash-stat">
            <div>
                <div class="sk-dash-stat-label">Failed Jobs</div>
                <div class="sk-dash-stat-value {{ $failedJobsCount > 0 ? 'text-danger' : 'text-success' }}">
                    {{ number_format($failedJobsCount) }}
                </div>
                <div class="sk-dash-stat-sub">
                    {{ $failedJobsCount > 0 ? 'Perlu pengecekan antrean' : 'Semua antrean sehat' }}
                </div>
            </div>
            <span class="sk-dash-icon" style="background: {{ $failedJobsCount > 0 ? 'rgba(239, 68, 68, 0.12)' : 'rgba(16, 185, 129, 0.12)' }}; color: {{ $failedJobsCount > 0 ? '#dc2626' : '#059669' }};">
                <i class="fa fa-heartbeat"></i>
            </span>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8 col-12 mb-4">
            <x-card title="Aktivitas Terbaru">
                <x-slot:actions>
                    <a href="{{ route('activity-log.index') }}" class="btn btn-sm btn-outline-primary">
                        Lihat Semua
                    </a>
                </x-slot:actions>

                @if($recentActivities->isEmpty())
                    <div class="text-center text-muted py-4 small">
                        Belum ada aktivitas yang tercatat.
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-sm table-hover mb-0">
                            <thead>
                                <tr>
                                    <th class="text-muted small">Waktu</th>
                                    <th class="text-muted small">Pengguna</th>
                                    <th class="text-muted small">Modul</th>
                                    <th class="text-muted small">Aksi</th>
                                    <th class="text-muted small">Deskripsi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentActivities as $act)
                                    <tr>
                                        <td class="small text-muted" style="white-space: nowrap;">{{ formatDateTime($act->created_at) }}</td>
                                        <td class="small font-weight-bold fw-semibold">{{ $act->user->name ?? 'Sistem' }}</td>
                                        <td><span class="badge badge-secondary">{{ $act->module }}</span></td>
                                        <td><span class="badge badge-info">{{ $act->action }}</span></td>
                                        <td class="small">{{ \Illuminate\Support\Str::limit($act->description ?: '-', 65) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </x-card>
        </div>

        <div class="col-lg-4 col-12 mb-4">
            <x-card title="Pengguna Terbaru">
                <x-slot:actions>
                    <a href="{{ route('user.index') }}" class="btn btn-sm btn-outline-primary">
                        Kelola
                    </a>
                </x-slot:actions>

                @forelse($recentUsers as $u)
                    @php
                        $parts = explode(' ', trim($u->name ?? ''));
                        $init = '';
                        foreach (array_slice($parts, 0, 2) as $p) {
                            $init .= mb_strtoupper(mb_substr($p, 0, 1));
                        }
                        $init = $init ?: 'U';
                    @endphp
                    <div class="sk-dash-user-row">
                        <div class="d-flex align-items-center" style="min-width: 0;">
                            <div class="sk-dash-avatar">{{ $init }}</div>
                            <div style="min-width: 0;">
                                <div class="font-weight-bold fw-semibold small text-truncate">{{ $u->name }}</div>
                                <div class="text-muted text-truncate" style="font-size: 0.74rem;">{{ $u->email }}</div>
                            </div>
                        </div>
                        <span class="badge {{ $u->is_active ? 'badge-success' : 'badge-secondary' }}" style="flex-shrink: 0;">
                            {{ $u->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>
                @empty
                    <div class="text-center text-muted py-4 small">Belum ada pengguna.</div>
                @endforelse
            </x-card>
        </div>
    </div>
@endsection
