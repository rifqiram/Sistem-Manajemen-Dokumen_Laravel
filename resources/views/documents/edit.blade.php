@extends('layout.app')

@section('title', 'Edit Dokumen')

@section('content')
<div class="container-fluid">

    <div class="card card-warning">

        {{-- Header --}}
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-edit mr-1"></i> Edit Dokumen
            </h3>
        </div>

        <form id="form-edit-dokumen"
              method="POST"
              action="{{ route('documents.update', $document->id) }}"
              enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="card-body">

                {{-- Error --}}
                @if($errors->any())
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle"></i>
                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Nama Dokumen --}}
                <div class="form-group">
                    <label>Nama Dokumen</label>
                    <input type="text"
                           name="title"
                           class="form-control"
                           value="{{ old('title', $document->title) }}"
                           placeholder="Masukkan nama dokumen"
                           required>
                </div>

                {{-- File Saat Ini --}}
                <div class="form-group">
                    <label>File Saat Ini</label><br>
                    <span class="badge badge-info">
                        <i class="fas fa-file mr-1"></i>
                        {{ strtoupper($document->file_type) }}
                    </span>
                </div>

                {{-- Ganti File --}}
                <div class="form-group">
                    <label>Ganti File (Opsional)</label>
                    <input type="file"
                           name="file"
                           id="fileInput"
                           class="form-control">

                    <small class="text-muted">
                        Kosongkan jika tidak ingin mengganti file
                    </small>

                    {{-- Preview nama file --}}
                    <div id="filePreview"
                         class="mt-2 text-sm text-success"
                         style="display:none;">
                        <i class="fas fa-check-circle"></i>
                        File dipilih: <span id="fileName"></span>
                    </div>
                </div>

            </div>

            {{-- Footer --}}
            <div class="card-footer d-flex justify-content-end">
                <a href="{{ route('documents.index') }}" class="btn btn-secondary mr-2">
                    <i class="fas fa-times"></i> Batalkan
                </a>

                <button type="submit"
                        id="btnUpdate"
                        class="btn btn-warning">
                    <i class="fas fa-save"></i> Update
                </button>
            </div>

        </form>

    </div>

</div>

{{-- JS Enhancement --}}
@push('scripts')
<script>
    // Preview nama file
    document.getElementById('fileInput').addEventListener('change', function () {
        const preview = document.getElementById('filePreview');
        const fileName = document.getElementById('fileName');

        if (this.files.length > 0) {
            fileName.textContent = this.files[0].name;
            preview.style.display = 'block';
        } else {
            preview.style.display = 'none';
        }
    });

    // Konfirmasi submit + loading state
    document.getElementById('form-edit-dokumen').addEventListener('submit', function () {
        const btn = document.getElementById('btnUpdate');

        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';
    });
</script>
@endpush
@endsection
