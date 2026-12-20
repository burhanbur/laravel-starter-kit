@section('content')
<form method="POST" action="{{ route('api-key.store') }}" class="m-0">
    @csrf
    <div class="modal-body p-4">
        <div class="row">
            <div class="col-md-6 col-12">
                <div class="form-group">
                    <label class="font-weight-bold fw-semibold mb-1">Nama API Key <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" required value="{{ old('name') }}" placeholder="Contoh: Integrasi HRIS">
                </div>
            </div>
            <div class="col-md-6 col-12">
                <div class="form-group">
                    <label class="font-weight-bold fw-semibold mb-1">Aplikasi</label>
                    <input type="text" name="application" class="form-control" value="{{ old('application') }}" placeholder="Contoh: HRIS / Mobile App">
                </div>
            </div>
            <div class="col-md-6 col-12">
                <div class="form-group">
                    <label class="font-weight-bold fw-semibold mb-1">Rate Limit (req/menit) <span class="text-danger">*</span></label>
                    <input type="number" name="rate_limit" class="form-control" min="1" max="100000" required value="{{ old('rate_limit', 60) }}">
                </div>
            </div>
            <div class="col-md-6 col-12">
                <div class="form-group">
                    <label class="font-weight-bold fw-semibold mb-1">Kedaluwarsa</label>
                    <input type="datetime-local" name="expires_at" class="form-control" value="{{ old('expires_at') }}">
                    <small class="text-muted">Kosongkan jika tidak memiliki batas waktu.</small>
                </div>
            </div>
            <div class="col-md-6 col-12">
                <div class="form-group">
                    <label class="font-weight-bold fw-semibold mb-1">IP Whitelist</label>
                    <textarea name="ip_whitelist" class="form-control" rows="2" placeholder="Pisahkan dengan koma atau baris baru">{{ old('ip_whitelist') }}</textarea>
                    <small class="text-muted">Kosongkan untuk mengizinkan semua IP.</small>
                </div>
            </div>
            <div class="col-md-6 col-12">
                <div class="form-group">
                    <label class="font-weight-bold fw-semibold mb-1">Permissions</label>
                    <textarea name="permissions" class="form-control" rows="2" placeholder="Contoh: *, users.read">{{ old('permissions') }}</textarea>
                    <small class="text-muted">Pisahkan dengan koma atau baris baru.</small>
                </div>
            </div>
            <div class="col-12">
                <div class="form-group">
                    <label class="font-weight-bold fw-semibold mb-1">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="2" placeholder="Catatan penggunaan API key ini">{{ old('description') }}</textarea>
                </div>
            </div>
            <div class="col-12">
                <input type="hidden" name="is_active" value="0">
                <label class="d-inline-flex align-items-center mb-0" style="cursor: pointer;">
                    <input type="checkbox" name="is_active" value="1" class="mr-2" {{ old('is_active', true) ? 'checked' : '' }}>
                    <span>Aktifkan API key segera setelah dibuat</span>
                </label>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" data-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary">
            <i class="fa fa-key mr-1"></i> Generate & Simpan
        </button>
    </div>
</form>
@endsection
