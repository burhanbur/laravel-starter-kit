@extends('layouts.main')

@section('title', config('app.alias') . ' | Log Aktivitas')

@push('styles')
<style>
    .sk-filter-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
        gap: 0.75rem;
        margin-bottom: 1.25rem;
        align-items: end;
    }
    .sk-log-table thead th {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.45px;
        color: #64748b;
        font-weight: 600;
        white-space: nowrap;
    }
    .sk-log-table td {
        vertical-align: middle;
    }
    .sk-action-pill {
        font-size: 0.7rem;
        font-weight: 600;
        letter-spacing: 0.3px;
        padding: 0.25rem 0.55rem;
        border-radius: 6px;
        display: inline-block;
    }
    .sk-action-CREATE, .sk-action-LOGIN { background: rgba(16, 185, 129, 0.14); color: #059669; }
    .sk-action-UPDATE, .sk-action-TOGGLE_STATUS, .sk-action-REGENERATE { background: rgba(59, 130, 246, 0.14); color: #2563eb; }
    .sk-action-DELETE { background: rgba(239, 68, 68, 0.14); color: #dc2626; }
    .sk-action-LOGOUT { background: rgba(100, 116, 139, 0.14); color: #475569; }
    .sk-action-default { background: rgba(245, 158, 11, 0.14); color: #b45309; }
</style>
@endpush

@section('content')
    <x-card title="Log Aktivitas Pengguna">
        <form method="GET" action="{{ route('activity-log.index') }}" class="sk-filter-grid">
            <div>
                <label class="small text-muted mb-1 d-block">Pencarian</label>
                <input type="text" name="search" class="form-control form-control-sm" value="{{ $search }}" placeholder="Deskripsi atau IP...">
            </div>
            <div>
                <label class="small text-muted mb-1 d-block">Pengguna</label>
                <select name="user_id" class="form-control form-select form-control-sm">
                    <option value="">Semua Pengguna</option>
                    @foreach($users as $u)
                        <option value="{{ $u->id }}" {{ $userId === $u->id ? 'selected' : '' }}>{{ $u->name }} ({{ $u->username }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="small text-muted mb-1 d-block">Modul</label>
                <select name="module" class="form-control form-select form-control-sm">
                    <option value="">Semua Modul</option>
                    @foreach($modules as $m)
                        <option value="{{ $m }}" {{ $module === $m ? 'selected' : '' }}>{{ $m }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="small text-muted mb-1 d-block">Aksi</label>
                <select name="action" class="form-control form-select form-control-sm">
                    <option value="">Semua Aksi</option>
                    @foreach($actions as $a)
                        <option value="{{ $a }}" {{ $action === $a ? 'selected' : '' }}>{{ $a }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="small text-muted mb-1 d-block">Dari Tanggal</label>
                <input type="date" name="date_from" class="form-control form-control-sm" value="{{ $dateFrom }}">
            </div>
            <div>
                <label class="small text-muted mb-1 d-block">Sampai Tanggal</label>
                <input type="date" name="date_to" class="form-control form-control-sm" value="{{ $dateTo }}">
            </div>
            <div class="d-flex" style="gap: 0.5rem;">
                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="fa fa-search mr-1"></i> Filter
                </button>
                @if($userId || $module || $action || $dateFrom || $dateTo || $search)
                    <a href="{{ route('activity-log.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="fa fa-undo mr-1"></i> Reset
                    </a>
                @endif
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover sk-log-table mb-0">
                <thead>
                    <tr>
                        <th style="width: 170px;">Waktu</th>
                        <th>Pengguna</th>
                        <th>Modul</th>
                        <th>Aksi</th>
                        <th>Deskripsi</th>
                        <th>IP Address</th>
                        <th class="text-center" style="width: 70px;">Detail</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($activities as $item)
                        @php
                            $actionClass = in_array($item->action, ['CREATE', 'LOGIN', 'UPDATE', 'TOGGLE_STATUS', 'REGENERATE', 'DELETE', 'LOGOUT'])
                                ? 'sk-action-' . $item->action
                                : 'sk-action-default';
                        @endphp
                        <tr>
                            <td class="small text-muted" style="white-space: nowrap;">
                                {{ formatDateTime($item->created_at) }}
                            </td>
                            <td>
                                @if($item->user)
                                    <div class="font-weight-bold fw-semibold small">{{ $item->user->name }}</div>
                                    <div class="text-muted" style="font-size: 0.72rem;">{{ '@' . $item->user->username }}</div>
                                @else
                                    <span class="text-muted small">Sistem</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge badge-secondary">{{ $item->module }}</span>
                            </td>
                            <td>
                                <span class="sk-action-pill {{ $actionClass }}">{{ $item->action }}</span>
                            </td>
                            <td class="small">
                                {{ \Illuminate\Support\Str::limit($item->description ?: '-', 90) }}
                            </td>
                            <td class="small text-muted" style="font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;">
                                {{ $item->ip_address ?: '-' }}
                            </td>
                            <td class="text-center">
                                <button type="button"
                                        class="btn btn-sm btn-outline-primary js-log-detail"
                                        data-url="{{ route('activity-log.show', $item->id) }}"
                                        title="Lihat Detail">
                                    <i class="fa fa-eye"></i>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                <i class="fa fa-history fa-2x mb-2 d-block" style="opacity: 0.35;"></i>
                                Belum ada log aktivitas yang tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($activities->hasPages())
            <x-slot:footer>
                <div class="d-flex justify-content-between align-items-center flex-wrap" style="gap: 0.5rem;">
                    <small class="text-muted">
                        Menampilkan {{ $activities->firstItem() }}–{{ $activities->lastItem() }} dari {{ $activities->total() }} log
                    </small>
                    <div>{{ $activities->links() }}</div>
                </div>
            </x-slot:footer>
        @endif
    </x-card>
@endsection

@push('modal')
<div class="modal fade" id="logDetailModal" tabindex="-1" role="dialog" aria-labelledby="logDetailModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-weight-bold fw-bold m-0" id="logDetailModalTitle">Detail Aktivitas</h5>
                <button type="button" class="close btn-close" data-bs-dismiss="modal" data-dismiss="modal" aria-label="Close"></button>
            </div>
            <div id="logDetailModalContent"></div>
        </div>
    </div>
</div>
@endpush

@push('scripts')
<script>
    $(document).on('click', '.js-log-detail', function () {
        const url = $(this).data('url');
        $('#logDetailModalContent').html('<div class="p-4 text-center text-muted">Memuat detail...</div>');
        const modalEl = document.getElementById('logDetailModal');
        if (window.bootstrap && window.bootstrap.Modal) {
            bootstrap.Modal.getOrCreateInstance(modalEl).show();
        } else {
            $('#logDetailModal').modal('show');
        }
        $('#logDetailModalContent').load(url);
    });
</script>
@endpush
