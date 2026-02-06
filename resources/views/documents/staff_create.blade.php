{{-- resources/views/documents/staff/create.blade.php --}}
@extends('layout.app')

@section('title', 'Upload Dokumen (Staff)')

@section('content')
@php
    use App\Models\Document;

    // =============================
    // STAFF STORAGE (1 GB)
    // =============================
    $used = Document::where('is_archived', false)
        ->where('user_id', auth()->id())
        ->sum('file_size');

    $max = 1 * 1024 * 1024 * 1024; // 1 GB

    $percent = $max > 0
        ? round(($used / $max) * 100)
        : 0;

    function formatBytes($bytes) {
        $units = ['B','KB','MB','GB'];
        $i = 0;
        while ($bytes >= 1024 && $i < count($units)-1) {
            $bytes /= 1024;
            $i++;
        }
        return round($bytes, 2).' '.$units[$i];
    }
@endphp

<div class="container-fluid">

    {{-- ALERTS --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show auto-hide">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-warning alert-dismissible fade show auto-hide">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show auto-hide">
            <i class="fas fa-exclamation-triangle"></i>
            <ul class="mb-0 mt-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FORM --}}
    <div class="card card-info card-outline shadow-sm">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-upload mr-1"></i> Upload Dokumen (Staff)
            </h3>
        </div>

        <form id="form-upload"
              method="POST"
              action="{{ route('documents.staff.store') }}"
              enctype="multipart/form-data">
            @csrf

            <div class="card-body">

                {{-- INFO STORAGE --}}
                <div class="alert alert-info">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span>
                            <i class="fas fa-database"></i>
                            Storage digunakan:
                            <strong>{{ formatBytes($used) }}</strong>
                            / {{ formatBytes($max) }}
                        </span>
                        <strong>{{ $percent }}%</strong>
                    </div>

                    {{-- Progress --}}
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar
                            {{ $percent >= 90 ? 'bg-danger' : ($percent >= 70 ? 'bg-warning' : 'bg-success') }}"
                            role="progressbar"
                            style="width: {{ $percent }}%">
                        </div>
                    </div>
                </div>

                @if($percent >= 90)
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle"></i>
                        Storage hampir penuh! Upload mungkin gagal.
                    </div>
                @elseif($percent >= 70)
                    <div class="alert alert-warning">
                        <i class="fas fa-info-circle"></i>
                        Storage mulai menipis.
                    </div>
                @endif

                {{-- Judul --}}
                <div class="form-group">
                    <label>Judul Dokumen</label>
                    <input type="text"
                           name="title"
                           class="form-control"
                           value="{{ old('title') }}"
                           placeholder="Masukkan judul dokumen"
                           required>
                </div>

                {{-- File --}}
                <div class="form-group">
                    <label>File Dokumen</label>
                    <input type="file"
                           name="file"
                           id="fileInput"
                           class="form-control"
                           required>

                    <small class="text-muted">
                        Maks 5 MB | PDF, DOC, DOCX
                    </small>

                    {{-- Preview --}}
                    <div id="filePreview"
                         class="mt-2 text-sm text-success"
                         style="display:none;">
                        <i class="fas fa-check-circle"></i>
                        File dipilih: <strong id="fileName"></strong>
                    </div>
                </div>

            </div>

            {{-- FOOTER --}}
            <div class="card-footer d-flex justify-content-end">
                <a href="{{ route('documents.index') }}" class="btn btn-secondary me-2">
                    <i class="fas fa-times"></i> Batalkan
                </a>

                <button type="submit"
                        id="btnUpload"
                        class="btn btn-primary"
                        {{ $percent >= 100 ? 'disabled' : '' }}>
                    <i class="fas fa-upload"></i> Upload
                </button>
            </div>

        </form>
    </div>

</div>

{{-- JS ENHANCEMENT --}}
<script>
document.addEventListener('DOMContentLoaded', () => {

    // Auto hide alert
    document.querySelectorAll('.auto-hide').forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity .8s';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 800);
        }, 4000);
    });

    // Preview file name
    const fileInput = document.getElementById('fileInput');
    const preview   = document.getElementById('filePreview');
    const fileName  = document.getElementById('fileName');

    if (fileInput) {
        fileInput.addEventListener('change', () => {
            if (fileInput.files.length > 0) {
                fileName.textContent = fileInput.files[0].name;
                preview.style.display = 'block';
            } else {
                preview.style.display = 'none';
            }
        });
    }

    // Loading state
    const form = document.getElementById('form-upload');
    const btn  = document.getElementById('btnUpload');

    if (form && btn) {
        form.addEventListener('submit', () => {
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengupload...';
        });
    }
});
</script>
@endsection
