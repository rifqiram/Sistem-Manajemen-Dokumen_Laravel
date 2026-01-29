@extends('layout.app')

@section('title', 'Tambah Dokumen')

@section('content')
<div class="container-fluid">

    {{-- ALERT ERROR --}}
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-triangle"></i>
            <strong>Gagal!</strong>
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
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    {{-- CARD --}}
    <div class="card card-primary">

        {{-- Header --}}
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-file-upload"></i> Tambah Dokumen
            </h3>
        </div>

        <form method="POST"
              action="{{ route('documents.store') }}"
              enctype="multipart/form-data">
            @csrf

            <div class="card-body">

                {{-- Nama Dokumen --}}
                <div class="form-group">
                    <label>Nama Dokumen</label>
                    <input type="text"
                           name="title"
                           class="form-control"
                           value="{{ old('title') }}"
                           placeholder="Masukkan nama dokumen"
                           required>
                </div>

                {{-- File --}}
                <div class="form-group">
                    <label>File Dokumen</label>
                    <input type="file"
                           name="file"
                           class="form-control"
                           required>
                    <small class="text-muted">
                        Format: PDF, DOC, DOCX, JPG, PNG
                    </small>
                </div>

            </div>

            {{-- Footer --}}
            <div class="card-footer d-flex justify-content-end">
                <a href="{{ route('documents.index') }}" class="btn btn-secondary mr-2">
                    <i class="fas fa-times"></i> Batalkan
                </a>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan
                </button>
            </div>

        </form>

    </div>

</div>
@endsection
