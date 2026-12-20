@extends('layouts.main')

@section('title', config('app.alias') . ' | Kesehatan Sistem')

@push('styles')
<style>
    .sk-health-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 1rem;
        margin-bottom: 1.5rem;
    }
    .sk-health-card {
        border: 1px solid rgba(100, 116, 139, 0.2);
        border-radius: 10px;
        padding: 1rem 1.25rem;
    }
    .sk-health-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        display: inline-block;
        margin-right: 6px;
    }
</style>
@endpush

@section('content')
    <x-card title="Kesehatan Sistem & Monitor">
        <x-slot:actions>
            <div class="d-flex align-items-center" style="gap: 0.5rem;">
                <a href="{{ route('health.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="fa fa-sync-alt mr-1"></i> Muat Ulang
                </a>
                <form method="POST" action="{{ route('health.clear-cache') }}" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-warning js-confirm">
                        <i class="fa fa-broom mr-1"></i> Bersihkan Cache
                    </button>
                </form>
            </div>
        </x-slot:actions>

        <div class="alert {{ $allHealthy ? 'alert-success' : 'alert-warning' }} mb-4">
            <i class="fa {{ $allHealthy ? 'fa-check-circle' : 'fa-exclamation-triangle' }} mr-1"></i>
            <strong>{{ $allHealthy ? 'Semua layanan berjalan normal.' : 'Ada layanan yang memerlukan perhatian.' }}</strong>
        </div>

        <div class="sk-health-grid">
            @foreach($checks as $check)
                <div class="sk-health-card">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="font-weight-bold fw-semibold">{{ $check['name'] }}</span>
                        <span class="badge {{ $check['status'] ? 'badge-success' : 'badge-danger' }}">
                            <span class="sk-health-dot" style="background: #fff; width: 6px; height: 6px;"></span>
                            {{ $check['status'] ? 'OK' : 'Bermasalah' }}
                        </span>
                    </div>
                    <div class="small text-muted" style="word-break: break-word;">{{ $check['detail'] }}</div>
                </div>
            @endforeach
        </div>

        <div class="row">
            <div class="col-lg-5 col-12 mb-4 mb-lg-0">
                <h6 class="text-uppercase text-muted font-weight-bold fw-bold mb-3" style="font-size: 0.78rem; letter-spacing: 0.5px;">
                    Informasi Lingkungan
                </h6>
                <table class="table table-sm table-hover mb-0">
                    <tbody>
                        @foreach($systemInfo as $label => $value)
                            <tr>
                                <td class="text-muted">{{ $label }}</td>
                                <td class="text-right text-end font-weight-bold fw-semibold">{{ $value }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="col-lg-7 col-12">
                <h6 class="text-uppercase text-muted font-weight-bold fw-bold mb-3" style="font-size: 0.78rem; letter-spacing: 0.5px;">
                    Failed Jobs Terbaru ({{ $failedJobs ?? 0 }})
                </h6>
                @if($recentFailedJobs->isEmpty())
                    <div class="text-muted small py-3 px-3 rounded" style="border: 1px dashed rgba(100,116,139,0.3);">
                        <i class="fa fa-check mr-1 text-success"></i> Tidak ada failed job yang tercatat.
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-sm table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Waktu</th>
                                    <th>Queue</th>
                                    <th>Error</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentFailedJobs as $job)
                                    <tr>
                                        <td class="small text-muted" style="white-space: nowrap;">{{ formatDateTime($job->failed_at) }}</td>
                                        <td><span class="badge badge-secondary">{{ $job->queue }}</span></td>
                                        <td class="small text-danger">{{ \Illuminate\Support\Str::limit($job->exception, 100) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </x-card>
@endsection
