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

    // 🔥 percent FINAL dari controller (dikunci 0–100)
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

        {{-- STORAGE INFO (ADMIN & STAFF) --}}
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
            <p class="mb-2">
                Digunakan:
                <strong>{{ formatBytes($usedStorage) }}</strong>
                dari {{ formatBytes($maxStorage) }}
            </p>

            <div class="progress mb-2" style="height: 20px;">
                <div class="progress-bar
                    {{ $percent >= 90 ? 'bg-danger' : ($percent >= 70 ? 'bg-warning' : 'bg-success') }}"
                    role="progressbar"
                    style="width: {{ $percent }}%">
                    {{ $percent }}%
                </div>
            </div>

            @if($percent >= 100)
                <div class="alert alert-danger mt-2 mb-0">
                    <i class="fas fa-ban"></i>
                    Storage penuh! Upload dinonaktifkan.
                </div>
            @elseif($percent >= 90)
                <div class="alert alert-danger mt-2 mb-0">
                    <i class="fas fa-exclamation-triangle"></i>
                    Storage hampir penuh!
                </div>
            @elseif($percent >= 70)
                <div class="alert alert-warning mt-2 mb-0">
                    <i class="fas fa-info-circle"></i>
                    Storage mulai menipis.
                </div>
            @endif
        </div>
    </div>
</div>


        {{-- STAT BOX --}}
        <div class="col-lg-6 col-md-12">
            <div class="row">

                @if($user->role === 'admin')
                    <div class="col-md-6 mb-3">
                        <div class="small-box bg-info text-white p-3 rounded shadow-sm">
                            <div class="inner">
                                <h3>{{ $totalUsers }}</h3>
                                <p>Total Users</p>
                            </div>
                            <div class="icon">
                                <i class="fas fa-users"></i>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="col-md-6 mb-3">
                    <div class="small-box bg-success text-white p-3 rounded shadow-sm">
                        <div class="inner">
                            <h3>{{ $totalDocuments }}</h3>
                            <p>Total Dokumen</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-file-alt"></i>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>

    {{-- DOKUMEN TERBARU --}}
    <div class="row mt-3">
        <div class="col-12">
            <div class="card card-primary card-outline">

                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-clock"></i> Dokumen Terbaru
                    </h3>
                </div>

                <div class="card-body table-responsive p-0">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Nama Dokumen</th>
                                <th>Uploader</th>
                                <th>Ukuran</th>
                                <th>Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($latestDocuments as $doc)
                                <tr>
                                    <td>{{ $doc->title }}</td>
                                    <td>{{ $doc->user->name ?? 'User Dihapus' }}</td>
                                    <td>{{ formatBytes($doc->file_size) }}</td>
                                    <td>{{ $doc->created_at->format('d M Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">
                                        Belum ada dokumen
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>

</div>
@endsection
