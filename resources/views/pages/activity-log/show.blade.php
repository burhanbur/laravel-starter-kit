@section('content')
<div class="modal-body p-4">
    <table class="table table-sm table-borderless mb-0">
        <tr>
            <th style="width: 140px;" class="text-muted">Waktu</th>
            <td>{{ formatDateTime($data->created_at) }}</td>
        </tr>
        <tr>
            <th class="text-muted">Pengguna</th>
            <td>
                @if($data->user)
                    <strong>{{ $data->user->name }}</strong> ({{ '@' . $data->user->username }})
                @else
                    <span class="text-muted">Sistem</span>
                @endif
            </td>
        </tr>
        <tr>
            <th class="text-muted">Modul</th>
            <td><span class="badge badge-secondary">{{ $data->module }}</span></td>
        </tr>
        <tr>
            <th class="text-muted">Aksi</th>
            <td><span class="badge badge-info">{{ $data->action }}</span></td>
        </tr>
        <tr>
            <th class="text-muted">Deskripsi</th>
            <td>{{ $data->description ?: '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted">IP Address</th>
            <td style="font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;">{{ $data->ip_address ?: '-' }}</td>
        </tr>
        <tr>
            <th class="text-muted">User Agent</th>
            <td class="small text-muted" style="word-break: break-word;">{{ $data->user_agent ?: '-' }}</td>
        </tr>
    </table>
</div>
<div class="modal-footer">
    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal" data-dismiss="modal">Tutup</button>
</div>
@endsection
