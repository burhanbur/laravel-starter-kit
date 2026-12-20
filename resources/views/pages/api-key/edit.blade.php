@section('content')
<form method="POST" action="{{ route('api-key.update', $data->id) }}" class="m-0">
    @csrf
    @method('PUT')
    <div class="modal-body p-4">
        <div class="row">
            <div class="col-12 mb-3">
                <div class="small text-muted mb-1">Prefix Key Saat Ini</div>
                <code class="d-inline-block px-2 py-1 rounded" style="background: rgba(100,116,139,0.12);">{{ $data->masked_key }}</code>
            </div>
            <div class="col-md-6 col-12">
                <div class="form-group">
                    <label class="font-weight-bold fw-semibold mb-1">Nama API Key <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" required value="{{ old('name', $data->name) }}">
                </div>
            </div>
            <div class="col-md-6 col-12">
                <div class="form-group">
                    <label class="font-weight-bold fw-semibold mb-1">Aplikasi</label>
                    <input type="text" name="application" class="form-control" value="{{ old('application', $data->application) }}">
                </div>
            </div>
            <div class="col-md-6 col-12">
                <div class="form-group">
                    <label class="font-weight-bold fw-semibold mb-1">Rate Limit (req/menit) <span class="text-danger">*</span></label>
                    <input type="number" name="rate_limit" class="form-control" min="1" max="100000" required value="{{ old('rate_limit', $data->rate_limit) }}">
                </div>
            </div>
            <div class="col-md-6 col-12">
                <div class="form-group">
                    <label class="font-weight-bold fw-semibold mb-1">Kedaluwarsa</label>
                    <input type="datetime-local" name="expires_at" class="form-control" value="{{ old('expires_at', $data->expires_at?->format('Y-m-d\TH:i')) }}">
                    <small class="text-muted">Kosongkan jika tidak memiliki batas waktu.</small>
                </div>
            </div>
            <div class="col-md-6 col-12">
                <div class="form-group">
                    <label class="font-weight-bold fw-semibold mb-1">IP Whitelist</label>
                    <textarea name="ip_whitelist" class="form-control" rows="2">{{ old('ip_whitelist', is_array($data->ip_whitelist) ? implode("\n", $data->ip_whitelist) : '') }}</textarea>
                    <small class="text-muted">Pisahkan dengan koma atau baris baru.</small>
                </div>
            </div>
            <div class="col-md-6 col-12">
                <div class="form-group">
                    <label class="font-weight-bold fw-semibold mb-1">Permissions</label>
                    <textarea name="permissions" class="form-control" rows="2">{{ old('permissions', is_array($data->permissions) ? implode("\n", $data->permissions) : '') }}</textarea>
                    <small class="text-muted">Pisahkan dengan koma atau baris baru.</small>
                </div>
            </div>
            <div class="col-12">
                <div class="form-group">
                    <label class="font-weight-bold fw-semibold mb-1">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="2">{{ old('description', $data->description) }}</textarea>
                </div>
            </div>
            <div class="col-12">
                <input type="hidden" name="is_active" value="0">
                <label class="d-inline-flex align-items-center mb-0" style="cursor: pointer;">
                    <input type="checkbox" name="is_active" value="1" class="mr-2" {{ old('is_active', $data->is_active) ? 'checked' : '' }}>
                    <span>Status API key aktif</span>
                </label>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" data-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary">
            <i class="fa fa-save mr-1"></i> Simpan Perubahan
        </button>
    </div>
</form>
@endsection
