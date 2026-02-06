@extends('layout.app')

@section('content')
<div class="container-fluid">

    {{-- ================= HEADER ================= --}}
    <div class="row mb-3 align-items-center">
        <div class="col-md-6">
            <h3 class="m-0">
                <i class="fas fa-folder-open text-primary"></i>
                Daftar Dokumen
            </h3>
        </div>

        <div class="col-md-6 text-right">
            <div class="d-inline-flex gap-2">
                <a href="{{ route('documents.history') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-history"></i> History
                </a>

                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('documents.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Tambah Dokumen
                    </a>
                @else
                    <a href="{{ route('documents.staff.create') }}" class="btn btn-success">
                        <i class="fas fa-upload"></i> Upload Dokumen
                    </a>
                @endif
            </div>
        </div>
    </div>

    {{-- ================= ALERT ================= --}}
    @foreach (['success','error'] as $msg)
        @if(session($msg))
            <div class="alert alert-{{ $msg === 'success' ? 'success' : 'warning' }} auto-hide">
                {{ session($msg) }}
            </div>
        @endif
    @endforeach

    {{-- ================= SEARCH ================= --}}
    <div class="row mb-2">
        <div class="col-md-4">
            <div class="input-group">
                <input type="text" id="searchInput" class="form-control" placeholder="Cari dokumen...">
                <div class="input-group-append">
                    <span class="input-group-text">
                        <i class="fas fa-search"></i>
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- ================= TABLE ================= --}}
    <div class="card shadow-sm">
        <div class="card-body table-responsive p-0">
            <table class="table table-hover table-bordered align-middle mb-0" id="documentTable">
                <thead class="thead-light sticky-top">
                    <tr class="text-center">
                        <th width="40">No</th>
                        <th width="70">View</th>
                        <th>Dokumen</th>
                        <th>Uploader</th>
                        <th width="90">Ukuran</th>
                        <th width="90">Download</th>
                        <th width="160">Last Activity</th>
                        <th width="120">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                @forelse($documents as $i => $doc)
                    @php
                        $isArchive = $doc instanceof \App\Models\Archive;
                        $user = $isArchive ? ($doc->originalUser ?? null) : ($doc->user ?? null);

                        $lastLog = $isArchive
                            ? null
                            : $doc->logs
                                ->whereIn('action', ['view','download','update','archive','restore'])
                                ->sortByDesc('created_at')
                                ->first();

                        $downloads = $isArchive
                            ? collect()
                            : $doc->logs->where('action','download');
                    @endphp

                    <tr class="{{ $isArchive ? 'table-secondary' : '' }}">
                        {{-- NO --}}
                        <td class="text-center">{{ $i + 1 }}</td>
                                            
                        {{-- VIEW --}}
                        <td class="text-center">
                            @if(!$isArchive)
                        
                                {{-- PDF --}}
                                @if($doc->file_type === 'pdf')
                                    <a href="{{ route('documents.view', $doc->id) }}"
                                       target="_blank"
                                       title="Lihat PDF">
                                        <i class="fas fa-file-pdf fa-lg text-danger"></i>
                                    </a>
                                
                                {{-- WORD --}}
                                @elseif(in_array($doc->file_type, ['doc', 'docx']))
                                    <a href="{{ route('documents.download', $doc->id) }}"
                                       title="Download Word">
                                        <i class="fas fa-file-word fa-lg text-primary"></i>
                                    </a>
                                
                                {{-- OTHER --}}
                                @else
                                    <a href="{{ route('documents.download', $doc->id) }}"
                                       title="Download File">
                                        <i class="fas fa-file fa-lg text-secondary"></i>
                                    </a>
                                @endif
                                
                            @else
                                <i class="fas fa-file-archive fa-lg text-muted"></i>
                            @endif
                        </td>


                        {{-- TITLE --}}
                        <td class="font-weight-bold">
                            {{ $doc->title }}
                            @if($isArchive)
                                <span class="badge badge-secondary ml-1">Arsip</span>
                            @endif
                        </td>

                        {{-- UPLOADER --}}
                        <td>
                            {{ $user->name ?? 'Tidak ada' }}<br>
                            <small class="text-muted">
                                {{ strtoupper($user->role ?? '-') }}
                            </small>
                        </td>

                        {{-- SIZE --}}
                        <td class="text-center">
                            {{ number_format($doc->file_size / 1024 / 1024, 2) }} MB
                        </td>

                        {{-- DOWNLOAD COUNT --}}
                        <td class="text-center">
                            <span class="badge badge-success">
                                {{ $downloads->count() }}
                            </span>
                        </td>

                        {{-- LAST ACTIVITY --}}
                        <td class="text-center">
                            @if($lastLog)
                                <span class="badge badge-info">
                                    {{ strtoupper($lastLog->action) }}
                                </span><br>
                                <small class="text-muted">
                                    {{ $lastLog->created_at->diffForHumans() }}
                                </small>
                            @else
                                <span class="text-muted">Belum ada</span>
                            @endif
                        </td>

                        {{-- ACTION --}}
                        <td class="text-center">
                            <div class="btn-group btn-group-sm">
                                {{-- STAFF --}}
                                @if(!$isArchive && auth()->user()->role === 'staff')
                                    <a href="{{ route('documents.download',$doc->id) }}"
                                       class="btn btn-success"
                                       title="Download">
                                        <i class="fas fa-download"></i>
                                    </a>
                                @endif

                                {{-- ADMIN --}}
                                @if(auth()->user()->role === 'admin')
                                    @if(!$isArchive)
                                        <a href="{{ route('documents.edit',$doc->id) }}"
                                           class="btn btn-warning"
                                           title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <form action="{{ route('documents.destroy',$doc->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Arsipkan dokumen ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger" title="Arsipkan">
                                                <i class="fas fa-archive"></i>
                                            </button>
                                        </form>
                                    @else
                                        <form action="{{ route('archives.restore',$doc->id) }}" method="POST">
                                            @csrf
                                            <button class="btn btn-success" title="Restore">
                                                <i class="fas fa-undo"></i>
                                            </button>
                                        </form>
                                    @endif
                                @endif
                            </div>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted">
                            Belum ada dokumen
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- ================= JS ================= --}}
<script>
document.addEventListener('DOMContentLoaded', () => {

    // SEARCH
    document.getElementById('searchInput').addEventListener('keyup', function () {
        const val = this.value.toLowerCase();
        document.querySelectorAll('#documentTable tbody tr').forEach(row => {
            row.style.display = row.innerText.toLowerCase().includes(val) ? '' : 'none';
        });
    });

    // AUTO HIDE ALERT
    setTimeout(() => {
        document.querySelectorAll('.auto-hide').forEach(el => {
            el.style.opacity = '0';
            setTimeout(() => el.remove(), 500);
        });
    }, 4000);
});
</script>
@endsection
