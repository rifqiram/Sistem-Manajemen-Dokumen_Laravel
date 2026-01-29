@extends('layout.app')

@section('title', 'Edit Dokumen')

@section('content')
<div class="container-fluid">

    <div class="card card-warning">

        {{-- Header --}}
        <div class="card-header">
            <h3 class="card-title">Edit Dokumen</h3>
        </div>

        <form method="POST"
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
                        {{ strtoupper($document->file_type) }}
                    </span>
                </div>

                {{-- Ganti File --}}
                <div class="form-group">
                    <label>Ganti File (Opsional)</label>
                    <input type="file"
                           name="file"
                           class="form-control">
                    <small class="text-muted">
                        Kosongkan jika tidak ingin mengganti file
                    </small>
                </div>

            </div>

            {{-- Footer --}}
            <div class="card-footer d-flex justify-content-end">
                <a href="{{ route('documents.index') }}" class="btn btn-secondary mr-2">
                    <i class="fas fa-times"></i> Batalkan
                </a>

                <button type="submit" class="btn btn-warning">
                    <i class="fas fa-save"></i> Update
                </button>
            </div>

        </form>

    </div>

</div>
@endsection
