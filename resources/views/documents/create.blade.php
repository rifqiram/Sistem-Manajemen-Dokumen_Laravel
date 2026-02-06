@extends('layout.app')

@section('content')
<div class="container-fluid">

    {{-- ALERT ERROR --}}
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show auto-hide">
            <i class="fas fa-exclamation-triangle me-1"></i>
            <strong>Gagal menyimpan!</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    {{-- ALERT SUCCESS --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show auto-hide">
            <i class="fas fa-check-circle me-1"></i>
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    {{-- HEADER --}}
    <div class="row mb-3 align-items-center">
        <div class="col">
            <h4 class="mb-0">
                <i class="fas fa-file-upload text-primary me-1"></i>
                Tambah Dokumen
            </h4>
            <small class="text-muted">Upload dan simpan dokumen ke sistem</small>
        </div>

    </div>

    {{-- CARD --}}
    <div class="card shadow-sm border-0">

        <form method="POST"
              action="{{ route('documents.store') }}"
              enctype="multipart/form-data"
              id="documentForm">
            @csrf

            <div class="card-body">

                {{-- NAMA DOKUMEN --}}
                <div class="form-group mb-3">
                    <label class="fw-bold">Nama Dokumen</label>
                    <input type="text"
                           name="title"
                           class="form-control"
                           value="{{ old('title') }}"
                           placeholder="Masukkan nama dokumen"
                           required>
                </div>

                {{-- FILE --}}
                <div class="form-group mb-3">
                    <label class="fw-bold">File Dokumen</label>

                    <div class="border rounded p-3 text-center bg-light position-relative">
                        <input type="file"
                               name="file"
                               id="fileInput"
                               class="form-control position-absolute top-0 start-0 w-100 h-100 opacity-0"
                               required>

                        <i class="fas fa-cloud-upload-alt fa-2x text-primary mb-2"></i>
                        <p class="mb-1">Klik atau seret file ke sini</p>
                        <small class="text-muted">
                            PDF, DOC, DOCX, JPG, PNG (Max 10MB)
                        </small>
                    </div>

                    <div class="mt-2">
                        <small class="text-success d-none" id="fileName">
                            <i class="fas fa-check-circle"></i>
                            <span></span>
                        </small>
                    </div>
                </div>

            </div>

            {{-- FOOTER --}}
            <div class="card-footer d-flex justify-content-end gap-2">
                <a href="{{ route('documents.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </a>

                <button type="submit" class="btn btn-primary" id="submitBtn">
                    <i class="fas fa-save"></i> Simpan Dokumen
                </button>
            </div>

        </form>

    </div>

</div>

{{-- JS --}}
<script>
document.addEventListener('DOMContentLoaded', () => {

    // 📄 PREVIEW NAMA FILE
    const fileInput = document.getElementById('fileInput');
    const fileName = document.getElementById('fileName');
    const fileText = fileName.querySelector('span');

    fileInput.addEventListener('change', () => {
        if (fileInput.files.length > 0) {
            fileText.textContent = fileInput.files[0].name;
            fileName.classList.remove('d-none');
        }
    });

    // ⏳ LOADING SAAT SUBMIT
    const form = document.getElementById('documentForm');
    const submitBtn = document.getElementById('submitBtn');

    form.addEventListener('submit', () => {
        submitBtn.innerHTML =
            '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';
        submitBtn.disabled = true;
    });

    // 🔔 AUTO HIDE ALERT
    setTimeout(() => {
        document.querySelectorAll('.auto-hide').forEach(el => {
            el.style.transition = 'opacity .6s';
            el.style.opacity = '0';
            setTimeout(() => el.remove(), 600);
        });
    }, 4000);

});
</script>
@endsection
