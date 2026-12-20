@extends('layouts.main')

@section('title', config('app.alias') . ' | Pengaturan Aplikasi')

@section('content')
    <x-card title="Pengaturan Aplikasi">
        @if($settings->isEmpty())
            <div class="text-center text-muted py-4">
                <i class="fa fa-cog fa-2x mb-2 d-block" style="opacity: 0.35;"></i>
                Belum ada pengaturan aplikasi. Jalankan <code>php artisan db:seed --class=SettingSeeder</code> untuk mengisi nilai default.
            </div>
        @else
            <form method="POST" action="{{ route('setting.update') }}">
                @csrf
                @method('PUT')

                @foreach($settings as $groupName => $items)
                    <div class="mb-4">
                        <h6 class="text-uppercase text-muted font-weight-bold fw-bold mb-3" style="font-size: 0.78rem; letter-spacing: 0.5px; border-bottom: 1px solid rgba(100,116,139,0.2); padding-bottom: 0.5rem;">
                            {{ $groupName }}
                        </h6>

                        <div class="row">
                            @foreach($items as $setting)
                                <div class="col-md-6 col-12">
                                    <div class="form-group">
                                        <label class="font-weight-bold fw-semibold mb-1" for="setting_{{ $setting->key }}">
                                            {{ $setting->label }}
                                        </label>
                                        @if($setting->type === 'textarea')
                                            <textarea
                                                id="setting_{{ $setting->key }}"
                                                name="settings[{{ $setting->key }}]"
                                                class="form-control"
                                                rows="3">{{ old('settings.' . $setting->key, $setting->value) }}</textarea>
                                        @elseif($setting->type === 'email')
                                            <input
                                                type="email"
                                                id="setting_{{ $setting->key }}"
                                                name="settings[{{ $setting->key }}]"
                                                class="form-control"
                                                value="{{ old('settings.' . $setting->key, $setting->value) }}">
                                        @else
                                            <input
                                                type="text"
                                                id="setting_{{ $setting->key }}"
                                                name="settings[{{ $setting->key }}]"
                                                class="form-control"
                                                value="{{ old('settings.' . $setting->key, $setting->value) }}">
                                        @endif
                                        @if($setting->description)
                                            <small class="form-text text-muted d-block mt-1">{{ $setting->description }}</small>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach

                <div class="mt-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-save mr-1"></i> Simpan Pengaturan
                    </button>
                </div>
            </form>
        @endif
    </x-card>
@endsection
