@extends('layout.app')

@section('content')
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="row mb-3 align-items-center">
        <div class="col-md-6">
            <h3 class="m-0">
                <i class="fas fa-archive text-secondary"></i>
                Daftar Dokumen Arsip
            </h3>
            <small class="text-muted">
                Dokumen yang sudah tidak aktif / dihapus
            </small>
        </div>

        <div class="col-md-6 d-flex justify-content-md-end mt-2 mt-md-0">
            <a href="{{ route('documents.index') }}" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left"></i>
                Kembali ke Dokumen Aktif
            </a>
        </div>
    </div>

    {{-- ALERT --}}
    @if(session('success'))
        <div class="alert alert-success auto-hide">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    {{-- SEARCH --}}
    <div class="row mb-2">
        <div class="col-md-4">
            <input type="text"
                   id="searchArchive"
                   class="form-control form-control-sm"
                   placeholder="🔍 Cari judul / pemilik / tipe file">
        </div>
    </div>

    {{-- TABEL --}}
    <div class="card shadow-sm">
        <div class="card-body table-responsive p-0">

            @if($archives->count() > 0)
                <table class="table table-hover align-middle mb-0" id="archiveTable">
                    <thead class="thead-light sticky-top bg-white">
                        <tr>
                            <th width="40">No</th>
                            <th>Judul</th>
                            <th>Pemilik</th>
                            <th class="text-center">Tipe</th>
                            <th class="text-center">Ukuran</th>
                            <th>Diarsipkan Oleh</th>
                            <th class="text-center">Waktu Arsip</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                    @foreach($archives as $archive)
                        <tr class="archive-row">

                            <td>{{ $loop->iteration }}</td>

                            <td class="font-weight-bold">
                                {{ $archive->title }}
                                <span class="badge badge-secondary ml-1">
                                    ARSIP
                                </span>
                            </td>

                            <td>
                                {{ $archive->originalUser->name ?? 'User Dihapus' }} <br>
                                <small class="text-muted">
                                    {{ optional($archive->originalUser)->role
                                        ? strtoupper($archive->originalUser->role)
                                        : '-' }}
                                </small>
                            </td>

                            <td class="text-center">
                                <span class="badge badge-info">
                                    {{ strtoupper($archive->file_type) }}
                                </span>
                            </td>

                            <td class="text-center">
                                <span class="badge badge-light">
                                    {{ $archive->formattedSize() }}
                                </span>
                            </td>

                            <td>
                                {{ $archive->deleterUser->name ?? 'System' }}
                            </td>

                            <td class="text-center">
                                {{ $archive->created_at->format('d M Y H:i') }}<br>
                                <small class="text-muted">
                                    {{ $archive->created_at->diffForHumans() }}
                                </small>
                            </td>

                            <td class="text-center">
                                @if(auth()->user()->role === 'admin')
                                    <div class="d-flex justify-content-center gap-1 flex-wrap">

                                        {{-- RESTORE --}}
                                        <form action="{{ route('archives.restore', $archive->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Pulihkan dokumen ini ke dokumen aktif?')">
                                            @csrf
                                            <button type="submit"
                                                    class="btn btn-sm btn-warning"
                                                    title="Pulihkan Dokumen">
                                                <i class="fas fa-undo"></i>
                                            </button>
                                        </form>

                                        {{-- DELETE --}}
                                        <form action="{{ route('archives.destroy', $archive->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Dokumen akan dihapus permanen. Lanjutkan?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="btn btn-sm btn-danger"
                                                    title="Hapus Permanen">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>

                                    </div>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>

                        </tr>
                    @endforeach
                    </tbody>
                </table>

            @else
                <div class="alert alert-warning text-center py-4 mb-0">
                    <i class="fas fa-folder-open fa-2x mb-2"></i><br>
                    Belum ada dokumen yang diarsipkan.
                </div>
            @endif

        </div>
    </div>
</div>

{{-- SCRIPT --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    // 🔍 SEARCH REALTIME
    const search = document.getElementById('searchArchive');
    const rows = document.querySelectorAll('.archive-row');

    search.addEventListener('keyup', function () {
        const keyword = this.value.toLowerCase();
        rows.forEach(row => {
            row.style.display = row.innerText.toLowerCase().includes(keyword)
                ? ''
                : 'none';
        });
    });

    // AUTO HIDE ALERT
    setTimeout(() => {
        document.querySelectorAll('.auto-hide').forEach(el => {
            el.style.transition = 'opacity .5s';
            el.style.opacity = '0';
            setTimeout(() => el.remove(), 500);
        });
    }, 4000);
});
</script>
@endsection
