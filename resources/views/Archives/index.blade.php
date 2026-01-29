@extends('layout.app')

@section('content')
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="row mb-3 align-items-center">
        <div class="col-md-6">
            <h3 class="m-0">
                <i class="fas fa-archive"></i> Daftar Dokumen Arsip
            </h3>
        </div>
        <div class="col-md-6 d-flex justify-content-md-end mt-2 mt-md-0">
            <a href="{{ route('documents.index') }}" class="btn btn-primary">
                <i class="fas fa-arrow-left"></i> Kembali ke Dokumen Aktif
            </a>
        </div>
    </div>

    {{-- ALERT SUKSES --}}
    @if(session('success'))
        <div class="alert alert-success auto-hide">{{ session('success') }}</div>
    @endif

    {{-- TABEL ARSIP --}}
    <div class="card shadow-sm">
        <div class="card-body table-responsive p-0">
            @if($archives->count() > 0)
                <table class="table table-bordered table-hover table-striped mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="40">No</th>
                            <th>Judul</th>
                            <th>Pemilik</th>
                            <th class="text-center">Tipe File</th>
                            <th class="text-center">Ukuran</th>
                            <th>Diarsipkan Oleh</th>
                            <th class="text-center">Diarsipkan Pada</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($archives as $index => $archive)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $archive->title }}</td>
                                <td>{{ $archive->originalUser->name ?? 'User Dihapus' }}</td>
                                <td class="text-center">{{ strtoupper($archive->file_type) }}</td>
                                <td class="text-center">{{ $archive->formattedSize() }}</td>
                                <td>{{ $archive->deleterUser->name ?? 'System' }}</td>
                                <td class="text-center">{{ $archive->created_at->format('d M Y H:i') }}</td>
                                <td class="text-center">
                                    @if(auth()->user()->role === 'admin')
                                        <div class="d-flex justify-content-center gap-1 flex-wrap">

                                            {{-- PULIHKAN DOKUMEN --}}
                                            <form action="{{ route('archives.restore', $archive->id) }}"
                                                  method="POST" class="d-inline-block"
                                                  onsubmit="return confirm('Pulihkan dokumen ini ke dokumen aktif?')">
                                                @csrf
                                                <button type="submit"
                                                        class="btn btn-sm btn-warning"
                                                        title="Pulihkan Dokumen">
                                                    <i class="fas fa-undo"></i>
                                                </button>
                                            </form>

                                            {{-- HAPUS PERMANEN --}}
                                            <form action="{{ route('archives.destroy', $archive->id) }}"
                                                  method="POST" class="d-inline-block"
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
                <div class="alert alert-warning text-center py-3 mb-0">
                    Belum ada dokumen yang diarsipkan.
                </div>
            @endif
        </div>
    </div>
</div>

{{-- AUTO HIDE ALERT --}}
<script>
    setTimeout(() => {
        document.querySelectorAll('.auto-hide').forEach(el => {
            el.style.transition = 'opacity 0.5s';
            el.style.opacity = '0';
            setTimeout(() => el.remove(), 500);
        });
    }, 4000);
</script>
@endsection
