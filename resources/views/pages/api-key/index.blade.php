@extends('layouts.main')

@section('title', config('app.alias') . ' | Manajemen API Key')

@push('styles')
<style>
    .sk-stat-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 1rem;
        margin-bottom: 1.25rem;
    }
    .sk-stat-card {
        border: 1px solid rgba(100, 116, 139, 0.18);
        border-radius: 10px;
        padding: 1rem 1.25rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: var(--bs-body-bg, #ffffff);
    }
    .sk-stat-label {
        font-size: 0.78rem;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        color: #64748b;
        font-weight: 600;
        margin-bottom: 0.25rem;
    }
    .sk-stat-value {
        font-size: 1.5rem;
        font-weight: 700;
        line-height: 1.1;
    }
    .sk-stat-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        flex-shrink: 0;
    }
    .sk-key-prefix {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 0.8rem;
        background: rgba(100, 116, 139, 0.12);
        padding: 0.2rem 0.5rem;
        border-radius: 6px;
        display: inline-block;
    }
    .sk-action-group {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .sk-btn-icon {
        width: 32px;
        height: 32px;
        padding: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 7px;
        border: 1px solid rgba(100, 116, 139, 0.25);
        background: transparent;
        font-size: 12px;
        cursor: pointer;
        transition: all 0.15s ease;
        text-decoration: none !important;
    }
    .sk-btn-icon:hover {
        transform: translateY(-1px);
    }
    .sk-btn-edit { color: #2563eb; border-color: rgba(37, 99, 235, 0.3); background: rgba(37, 99, 235, 0.08); }
    .sk-btn-edit:hover { background: #2563eb; color: #fff; }
    .sk-btn-regen { color: #d97706; border-color: rgba(217, 119, 6, 0.3); background: rgba(217, 119, 6, 0.08); }
    .sk-btn-regen:hover { background: #d97706; color: #fff; }
    .sk-btn-delete { color: #dc2626; border-color: rgba(220, 38, 38, 0.3); background: rgba(220, 38, 38, 0.08); }
    .sk-btn-delete:hover { background: #dc2626; color: #fff; }
    .sk-toggle {
        position: relative;
        display: inline-flex;
        align-items: center;
        cursor: pointer;
        margin: 0;
        user-select: none;
    }
    .sk-toggle input {
        position: absolute;
        opacity: 0;
        width: 0;
        height: 0;
    }
    .sk-toggle-track {
        position: relative;
        width: 36px;
        height: 20px;
        background: #cbd5e1;
        border-radius: 20px;
        transition: background 0.2s ease;
        margin-right: 8px;
        flex-shrink: 0;
    }
    .sk-toggle-track::before {
        content: "";
        position: absolute;
        width: 14px;
        height: 14px;
        left: 3px;
        top: 3px;
        border-radius: 50%;
        background: #fff;
        transition: transform 0.2s ease;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
    }
    .sk-toggle input:checked + .sk-toggle-track { background: #10b981; }
    .sk-toggle input:checked + .sk-toggle-track::before { transform: translateX(16px); }
    .sk-filter-bar {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
        align-items: flex-end;
        margin-bottom: 1.25rem;
    }
    .sk-generated-box {
        border: 1px solid #86efac;
        background: rgba(16, 185, 129, 0.08);
        border-radius: 10px;
        padding: 1rem 1.25rem;
        margin-bottom: 1.25rem;
    }
    .sk-table thead th {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.45px;
        color: #64748b;
        font-weight: 600;
        border-bottom-width: 1px;
        white-space: nowrap;
    }
    .sk-table td {
        vertical-align: middle;
    }
</style>
@endpush

@section('content')
    @if(session('generated_api_key'))
        @php $generated = session('generated_api_key'); @endphp
        <div class="sk-generated-box">
            <div class="d-flex justify-content-between align-items-start flex-wrap" style="gap: 0.75rem;">
                <div>
                    <div class="font-weight-bold fw-bold text-success mb-1">
                        <i class="fa fa-key mr-1"></i> API Key Berhasil Dibuat: {{ $generated['name'] }}
                    </div>
                    <div class="text-muted small mb-2">
                        Salin dan simpan key ini sekarang. Demi keamanan, key lengkap tidak akan ditampilkan lagi setelah halaman ini ditutup.
                    </div>
                </div>
            </div>
            <div class="input-group">
                <input type="text" class="form-control" id="generatedRawKey" value="{{ $generated['key'] }}" readonly style="font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;">
                <button type="button" class="btn btn-success" id="btnCopyApiKey">
                    <i class="fa fa-copy mr-1"></i> Salin Key
                </button>
            </div>
        </div>
    @endif

    <div class="sk-stat-grid">
        <div class="sk-stat-card bg-body">
            <div>
                <div class="sk-stat-label">Total API Key</div>
                <div class="sk-stat-value">{{ $totalKeys }}</div>
            </div>
            <span class="sk-stat-icon" style="background: rgba(59, 130, 246, 0.12); color: #2563eb;">
                <i class="fa fa-key"></i>
            </span>
        </div>
        <div class="sk-stat-card bg-body">
            <div>
                <div class="sk-stat-label">Aktif</div>
                <div class="sk-stat-value text-success">{{ $activeKeys }}</div>
            </div>
            <span class="sk-stat-icon" style="background: rgba(16, 185, 129, 0.12); color: #059669;">
                <i class="fa fa-check-circle"></i>
            </span>
        </div>
        <div class="sk-stat-card bg-body">
            <div>
                <div class="sk-stat-label">Kedaluwarsa</div>
                <div class="sk-stat-value text-danger">{{ $expiredKeys }}</div>
            </div>
            <span class="sk-stat-icon" style="background: rgba(239, 68, 68, 0.12); color: #dc2626;">
                <i class="fa fa-clock"></i>
            </span>
        </div>
    </div>

    <x-card title="Manajemen API Key">
        <x-slot:actions>
            <a href="javascript:void(0)"
               data-url="{{ route('api-key.create') }}"
               data-title="Buat API Key Baru"
               class="btn btn-primary btn-sm js-api-key-modal">
                <i class="fa fa-plus mr-1"></i> Buat API Key
            </a>
        </x-slot:actions>

        <form method="GET" action="{{ route('api-key.index') }}" class="sk-filter-bar">
            <div style="flex: 1 1 240px;">
                <label class="small text-muted mb-1 d-block">Pencarian</label>
                <input type="text" name="search" class="form-control form-control-sm" value="{{ $search }}" placeholder="Cari nama, aplikasi, atau prefix...">
            </div>
            <div style="width: 180px;">
                <label class="small text-muted mb-1 d-block">Status</label>
                <select name="status" class="form-control form-select form-control-sm">
                    <option value="">Semua Status</option>
                    <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ $status === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                    <option value="expired" {{ $status === 'expired' ? 'selected' : '' }}>Kedaluwarsa</option>
                </select>
            </div>
            <div class="d-flex" style="gap: 0.5rem;">
                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="fa fa-search mr-1"></i> Filter
                </button>
                @if($search !== '' || $status !== '')
                    <a href="{{ route('api-key.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="fa fa-undo mr-1"></i> Reset
                    </a>
                @endif
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover sk-table mb-0">
                <thead>
                    <tr>
                        <th style="width: 45px;" class="text-center">No</th>
                        <th>Nama & Aplikasi</th>
                        <th>Prefix Key</th>
                        <th>Rate Limit</th>
                        <th>Kedaluwarsa</th>
                        <th>Terakhir Dipakai</th>
                        <th class="text-center" style="width: 130px;">Status</th>
                        <th class="text-center" style="width: 130px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($apiKeys as $i => $item)
                        @php
                            $isExpired = $item->expires_at && $item->expires_at->isPast();
                        @endphp
                        <tr>
                            <td class="text-center text-muted">{{ $apiKeys->firstItem() + $i }}</td>
                            <td>
                                <div class="font-weight-bold fw-semibold">{{ $item->name }}</div>
                                <div class="small text-muted">
                                    {{ $item->application ?: '-' }}
                                    @if(!empty($item->ip_whitelist))
                                        &bull; {{ count($item->ip_whitelist) }} IP Whitelist
                                    @endif
                                </div>
                            </td>
                            <td>
                                <span class="sk-key-prefix">{{ $item->masked_key }}</span>
                            </td>
                            <td>
                                <span class="small">{{ number_format($item->rate_limit) }} / mnt</span>
                            </td>
                            <td>
                                @if($item->expires_at)
                                    <span class="small {{ $isExpired ? 'text-danger font-weight-bold fw-semibold' : '' }}">
                                        {{ formatDateTime($item->expires_at) }}
                                    </span>
                                    @if($isExpired)
                                        <span class="badge badge-danger ml-1">Kedaluwarsa</span>
                                    @endif
                                @else
                                    <span class="small text-muted">Tidak terbatas</span>
                                @endif
                            </td>
                            <td>
                                <span class="small text-muted">
                                    {{ $item->last_used_at ? formatDateTime($item->last_used_at) : 'Belum pernah' }}
                                </span>
                            </td>
                            <td class="text-center">
                                <label class="sk-toggle" title="Aktifkan / Nonaktifkan">
                                    <input type="checkbox"
                                           class="js-toggle-api-key"
                                           data-id="{{ $item->id }}"
                                           {{ $item->is_active ? 'checked' : '' }}>
                                    <span class="sk-toggle-track"></span>
                                    <span class="small font-weight-bold fw-semibold js-status-text {{ $item->is_active ? 'text-success' : 'text-muted' }}" style="min-width: 52px; text-align: left;">
                                        {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </label>
                            </td>
                            <td class="text-center">
                                <div class="sk-action-group">
                                    <a href="javascript:void(0)"
                                       data-url="{{ route('api-key.edit', $item->id) }}"
                                       data-title="Ubah API Key - {{ $item->name }}"
                                       class="sk-btn-icon sk-btn-edit js-api-key-modal"
                                       title="Ubah API Key">
                                        <i class="fa fa-pen"></i>
                                    </a>

                                    <form action="{{ route('api-key.regenerate', $item->id) }}" method="POST" class="d-inline m-0">
                                        @csrf
                                        <button type="submit"
                                                class="sk-btn-icon sk-btn-regen js-confirm-regenerate"
                                                title="Buat Ulang Key">
                                            <i class="fa fa-sync-alt"></i>
                                        </button>
                                    </form>

                                    <form action="{{ route('api-key.destroy', $item->id) }}" method="POST" class="d-inline m-0">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="sk-btn-icon sk-btn-delete js-submit-confirm"
                                                title="Hapus API Key">
                                            <i class="fa fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                <i class="fa fa-key fa-2x mb-2 d-block" style="opacity: 0.35;"></i>
                                Belum ada API key yang terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($apiKeys->hasPages())
            <x-slot:footer>
                <div class="d-flex justify-content-between align-items-center flex-wrap" style="gap: 0.5rem;">
                    <small class="text-muted">
                        Menampilkan {{ $apiKeys->firstItem() }}–{{ $apiKeys->lastItem() }} dari {{ $apiKeys->total() }} data
                    </small>
                    <div>{{ $apiKeys->links() }}</div>
                </div>
            </x-slot:footer>
        @endif
    </x-card>
@endsection

@push('modal')
<div class="modal fade" id="apiKeyModal" tabindex="-1" role="dialog" aria-labelledby="apiKeyModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title font-weight-bold fw-bold m-0" id="apiKeyModalTitle">Formulir API Key</h5>
                <button type="button" class="close btn-close" data-bs-dismiss="modal" data-dismiss="modal" aria-label="Close"></button>
            </div>
            <div id="apiKeyModalContent"></div>
        </div>
    </div>
</div>
@endpush

@push('scripts')
<script>
    (function () {
        const swalClient = window.Swal || window.swal;

        $('#btnCopyApiKey').on('click', function () {
            const input = document.getElementById('generatedRawKey');
            if (!input) return;
            input.select();
            input.setSelectionRange(0, 99999);
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(input.value);
            } else {
                document.execCommand('copy');
            }
            const btn = $(this);
            btn.html('<i class="fa fa-check mr-1"></i> Tersalin');
            setTimeout(() => btn.html('<i class="fa fa-copy mr-1"></i> Salin Key'), 2000);
        });

        $(document).on('click', '.js-api-key-modal', function (e) {
            e.preventDefault();
            const url = $(this).data('url');
            const title = $(this).data('title') || 'Formulir API Key';
            $('#apiKeyModalTitle').text(title);
            $('#apiKeyModalContent').html('<div class="p-4 text-center text-muted">Memuat formulir...</div>');

            const modalEl = document.getElementById('apiKeyModal');
            if (window.bootstrap && window.bootstrap.Modal) {
                bootstrap.Modal.getOrCreateInstance(modalEl, { backdrop: 'static', keyboard: false }).show();
            } else {
                $('#apiKeyModal').modal({ backdrop: 'static', keyboard: false });
            }

            $('#apiKeyModalContent').load(url, function (res, status) {
                if (status === 'error') {
                    $('#apiKeyModalContent').html('<div class="p-4 text-danger">Gagal memuat formulir. Silakan coba lagi.</div>');
                }
            });
        });

        $(document).on('click', '.js-confirm-regenerate', function (e) {
            e.preventDefault();
            const $form = $(this).closest('form');
            if (!swalClient) {
                if (confirm('Buat ulang API key? Key lama tidak akan berlaku lagi.')) {
                    $form.submit();
                }
                return;
            }
            swalClient.fire({
                title: 'Buat ulang API key?',
                text: 'Key lama akan langsung tidak berlaku dan diganti dengan key baru.',
                type: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, buat ulang!',
                cancelButtonText: 'Batal'
            }).then(function (result) {
                if (result.isConfirmed || result.value) {
                    $form.submit();
                }
            });
        });

        $(document).on('change', '.js-toggle-api-key', function () {
            const $cb = $(this);
            const id = $cb.data('id');
            const checked = $cb.is(':checked');
            const $label = $cb.closest('.sk-toggle').find('.js-status-text');

            if ($cb.data('processing')) return;
            $cb.data('processing', true);

            $.ajax({
                url: '{{ url("api-key/toggle-status") }}/' + id,
                type: 'POST',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                data: { _token: '{{ csrf_token() }}' },
                success: function (res) {
                    $cb.data('processing', false);
                    $cb.prop('checked', !!res.is_active);
                    $label.text(res.is_active ? 'Aktif' : 'Nonaktif')
                        .toggleClass('text-success', !!res.is_active)
                        .toggleClass('text-muted', !res.is_active);
                    if (swalClient) {
                        swalClient.fire({ toast: true, position: 'top-end', type: 'success', title: res.message, showConfirmButton: false, timer: 2500 });
                    }
                },
                error: function (xhr) {
                    $cb.data('processing', false);
                    $cb.prop('checked', !checked);
                    const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Gagal memperbarui status API key.';
                    if (swalClient) {
                        swalClient.fire({ type: 'error', title: 'Gagal', text: msg });
                    }
                }
            });
        });
    })();
</script>
@endpush
