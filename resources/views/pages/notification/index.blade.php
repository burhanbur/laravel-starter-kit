@extends('layouts.main')

@section('title', config('app.alias') . ' | Notifikasi')

@push('styles')
<style>
    .sk-notif-item {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 1rem;
        padding: 1rem;
        border-bottom: 1px solid rgba(100, 116, 139, 0.16);
    }
    .sk-notif-item:last-child {
        border-bottom: none;
    }
    .sk-notif-unread {
        background: rgba(59, 130, 246, 0.06);
        border-left: 3px solid #2563eb;
    }
</style>
@endpush

@section('content')
    <x-card title="Pusat Notifikasi">
        <x-slot:actions>
            <div class="d-flex align-items-center" style="gap: 0.5rem;">
                <a href="{{ route('notification.index', ['filter' => $filter === 'unread' ? 'all' : 'unread']) }}" class="btn btn-sm btn-outline-secondary">
                    {{ $filter === 'unread' ? 'Tampilkan Semua' : 'Belum Dibaca (' . $unreadCount . ')' }}
                </a>
                @if($unreadCount > 0)
                    <form method="POST" action="{{ route('notification.read-all') }}" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-primary">
                            <i class="fa fa-check-double mr-1"></i> Tandai Semua Dibaca
                        </button>
                    </form>
                @endif
            </div>
        </x-slot:actions>

        @forelse($notifications as $item)
            @php
                $isUnread = $item->read_at === null;
                $title = $item->data['title'] ?? 'Notifikasi';
                $message = $item->data['message'] ?? '';
            @endphp
            <div class="sk-notif-item {{ $isUnread ? 'sk-notif-unread' : '' }}">
                <div>
                    <div class="d-flex align-items-center mb-1" style="gap: 0.5rem;">
                        <span class="font-weight-bold fw-semibold">{{ $title }}</span>
                        @if($isUnread)
                            <span class="badge badge-primary">Baru</span>
                        @endif
                    </div>
                    @if($message)
                        <div class="small text-muted mb-1">{{ $message }}</div>
                    @endif
                    <div class="text-muted" style="font-size: 0.75rem;">
                        <i class="fa fa-clock mr-1"></i> {{ formatDateTime($item->created_at) }}
                    </div>
                </div>
                <div class="d-flex align-items-center" style="gap: 0.4rem; flex-shrink: 0;">
                    @if($isUnread || !empty($item->data['url']))
                        <form method="POST" action="{{ route('notification.read', $item->id) }}" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-primary" title="{{ !empty($item->data['url']) ? 'Buka & Tandai Dibaca' : 'Tandai Dibaca' }}">
                                <i class="fa {{ !empty($item->data['url']) ? 'fa-external-link-alt' : 'fa-check' }}"></i>
                            </button>
                        </form>
                    @endif
                    <form method="POST" action="{{ route('notification.destroy', $item->id) }}" class="m-0">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger js-submit-confirm" title="Hapus Notifikasi">
                            <i class="fa fa-trash-alt"></i>
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="text-center text-muted py-5">
                <i class="fa fa-bell-slash fa-2x mb-2 d-block" style="opacity: 0.35;"></i>
                Tidak ada notifikasi {{ $filter === 'unread' ? 'yang belum dibaca' : 'saat ini' }}.
            </div>
        @endforelse

        @if($notifications->hasPages())
            <x-slot:footer>
                <div class="d-flex justify-content-end">
                    {{ $notifications->links() }}
                </div>
            </x-slot:footer>
        @endif
    </x-card>
@endsection
