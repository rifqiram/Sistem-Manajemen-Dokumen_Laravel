@extends('layout.app')

@section('title', 'Dashboard')

@section('content')
@php
    /**
     * Format byte ke KB / MB / GB
     */
    function formatBytes($bytes, $precision = 2) {
        if ($bytes <= 0) return '0 B';
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $base = floor(log($bytes, 1024));
        $base = min($base, count($units) - 1);
        return round($bytes / pow(1024, $base), $precision) . ' ' . $units[$base];
    }

    $percent = min(max($storagePercentage ?? 0, 0), 100);
@endphp

<div class="container-fluid">

    {{-- GREETING --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="alert alert-info text-center">
                <h4 class="mb-1">
                    Halo 👋 <strong>{{ strtoupper($user->role) }}</strong>
                </h4>
                <small>Selamat datang di Sistem Manajemen Dokumen</small>
            </div>
        </div>
    </div>

    {{-- STORAGE & STAT --}}
    <div class="row mb-4">

        {{-- STORAGE --}}
        <div class="col-lg-6 col-md-12 mb-3">
            <div class="card border
                {{ $percent >= 90 ? 'border-danger' : ($percent >= 70 ? 'border-warning' : 'border-success') }}">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-database"></i>
                        Kapasitas Penyimpanan ({{ strtoupper($user->role) }})
                    </h3>
                </div>
                <div class="card-body">
                    <p>
                        Digunakan <strong>{{ formatBytes($usedStorage) }}</strong>
                        dari {{ formatBytes($maxStorage) }}
                    </p>

                    <div class="progress" style="height: 20px;">
                        <div class="progress-bar
                            {{ $percent >= 90 ? 'bg-danger' : ($percent >= 70 ? 'bg-warning' : 'bg-success') }}"
                            style="width: {{ $percent }}%">
                            {{ $percent }}%
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- STAT --}}
        <div class="col-lg-6 col-md-12">
            <div class="row">
                @if($user->role === 'admin')
                    <div class="col-md-6 mb-3">
                        <div class="small-box bg-info text-white p-3 rounded">
                            <h3>{{ $totalUsers }}</h3>
                            <p>Total Users</p>
                        </div>
                    </div>
                @endif

                <div class="col-md-6 mb-3">
                    <div class="small-box bg-success text-white p-3 rounded">
                        <h3>{{ $totalDocuments }}</h3>
                        <p>Total Dokumen</p>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- DOKUMEN TERBARU --}}
    <div class="row">
        <div class="col-12">
            <div class="card card-primary card-outline">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-clock"></i> Dokumen Terbaru</h3>
                </div>
                <div class="card-body p-0 table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Judul</th>
                                <th>Uploader</th>
                                <th>Ukuran</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($latestDocuments as $doc)
                                <tr>
                                    <td>{{ $doc->title }}</td>
                                    <td>{{ $doc->user->name ?? '-' }}</td>
                                    <td>{{ formatBytes($doc->file_size) }}</td>
                                    <td>{{ $doc->created_at->format('d M Y') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted">Tidak ada data</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- DOKUMEN PALING SERING DIAKSES --}}
    <div class="row mt-4">
        <div class="col-12">
            <div class="card card-success card-outline">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-chart-line"></i>
                        Dokumen Paling Sering Diakses (30 Hari)
                    </h3>
                </div>
                <div class="card-body p-0 table-responsive">
                    <table class="table table-bordered mb-0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Judul</th>
                                <th>User</th>
                                <th>Akses</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($mostAccessedDocuments as $i => $doc)
                                <tr>
                                    <td>{{ $i+1 }}</td>
                                    <td>{{ $doc->title }}</td>
                                    <td>{{ $doc->user->name ?? '-' }}</td>
                                    <td>{{ $doc->access_count }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted">Tidak ada data</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- DOKUMEN PALING POPULER --}}
    <div class="row mt-4">
        <div class="col-12">
            <div class="card card-info card-outline">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-fire"></i>
                        Dokumen Paling Populer
                    </h3>
                    <small class="text-muted">
                        Download (×2) + View (×1)
                    </small>
                </div>
                <div class="card-body p-0 table-responsive">
                    <table class="table table-striped mb-0">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Judul</th>
                                <th>User</th>
                                <th>Skor</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($popularDocuments ?? [] as $i => $doc)
                                <tr>
                                    <td>{{ $i+1 }}</td>
                                    <td>{{ $doc->title }}</td>
                                    <td>{{ $doc->user->name ?? '-' }}</td>
                                    <td>
                                        <span class="badge bg-danger">
                                            {{ $doc->popularity_score }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted">Tidak ada data</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- DOKUMEN TIDAK DIAKSES --}}
    <div class="row mt-4">
        <div class="col-12">
            <div class="card card-warning card-outline">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-exclamation-circle"></i>
                        Dokumen Tidak Diakses ≥ 1 Hari
                    </h3>
                </div>
                <div class="card-body p-0 table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Judul</th>
                                <th>User</th>
                                <th>Terakhir Diakses</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($inactiveDocuments as $doc)
                                <tr>
                                    <td>{{ $doc->title }}</td>
                                    <td>{{ $doc->user->name ?? '-' }}</td>
                                    <td class="text-danger">
                                        {{ $doc->last_accessed_at
                                            ? \Carbon\Carbon::parse($doc->last_accessed_at)->diffForHumans()
                                            : 'Belum Pernah Diakses' }}
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted">Tidak ada data</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
