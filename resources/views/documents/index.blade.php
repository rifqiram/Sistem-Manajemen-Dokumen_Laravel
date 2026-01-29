@extends('layout.app')

@section('content')
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="row mb-3 align-items-center">
        <div class="col-md-6">
            <h3 class="m-0">
                <i class="fas fa-folder-open"></i>
                Daftar Dokumen
            </h3>
        </div>

        <div class="col-md-6 text-right">
            <div class="d-inline-flex gap-2">
                <a href="{{ route('documents.history') }}" class="btn btn-secondary">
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

    {{-- ALERT --}}
    @foreach (['success','error'] as $msg)
        @if(session($msg))
            <div class="alert alert-{{ $msg === 'success' ? 'success' : 'warning' }} auto-hide">
                {{ session($msg) }}
            </div>
        @endif
    @endforeach

    {{-- TABLE --}}
    <div class="card shadow-sm">
        <div class="card-body table-responsive p-0">
            <table class="table table-hover align-middle mb-0">
                <thead class="thead-light">
                    <tr>
                        <th width="40">No</th>
                        <th class="text-center">Preview</th>
                        <th>Dokumen</th>
                        <th>Uploader</th>
                        <th class="text-center">Ukuran</th>
                        <th class="text-center">Download</th>
                        <th class="text-center">Aktivitas Terakhir</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>

                @forelse($documents as $i => $doc)
                    @php
                        $isArchive  = $doc instanceof \App\Models\Archive;
                        $user       = $isArchive ? ($doc->originalUser ?? null) : ($doc->user ?? null);

                        // Ambil log terakhir (view/download/create/update/delete)
                        $lastLog    = $isArchive ? null : $doc->logs->sortByDesc('created_at')->first();

                        $downloads  = $isArchive ? collect() : ($doc->logs->where('action','download') ?? collect());
                    @endphp


                    <tr class="{{ $isArchive ? 'table-secondary' : '' }}">
                        <td>{{ $i + 1 }}</td>

                        {{-- PREVIEW --}}
                        <td class="text-center">
                            @if($doc->file_type === 'pdf' && !$isArchive)
                                <button class="btn btn-link p-0" data-toggle="modal" data-target="#previewModal{{ $doc->id }}">
                                    <i class="fas fa-file-pdf fa-lg text-danger"></i>
                                </button>
                            @elseif(in_array($doc->file_type, ['doc','docx']))
                                <button type="button"
                                        class="btn btn-link p-0 preview-word"
                                        data-title="{{ $doc->title }}">
                                    <i class="fas fa-file-word fa-lg text-primary"></i>
                                </button>
                            @else
                                <i class="fas fa-file fa-lg text-secondary"></i>
                            @endif
                        </td>

                        {{-- TITLE --}}
                        <td class="font-weight-bold">
                            {{ $doc->title }}
                            @if($isArchive)
                                <span class="badge badge-secondary">Arsip</span>
                            @endif
                        </td>

                        {{-- UPLOADER --}}
                        <td>
                            @if($user)
                                {{ $user->name }} <br>
                                <small class="text-muted">{{ strtoupper($user->role) }}</small>
                            @else
                                <span class="text-muted">- Tidak ada -</span>
                            @endif
                        </td>

                        {{-- SIZE --}}
                        <td class="text-center">
                            {{ number_format($doc->file_size / 1024 / 1024, 2) }} MB
                        </td>

                        {{-- DOWNLOAD --}}
                        <td class="text-center">
                            <span class="badge badge-success">{{ $downloads->count() }}</span>
                        </td>


                        {{-- LAST ACTIVITY --}}
                        <td class="text-center">
                            @if($lastLog)
                                @php
                                    $badge = match($lastLog->action) {
                                        'view' => 'info',
                                        'download' => 'success',
                                        'create' => 'primary',
                                        'update' => 'warning',
                                        'delete' => 'danger',
                                        'archive' => 'secondary',
                                        'restore' => 'success',
                                        default => 'secondary'
                                    };
                                @endphp
                                <span class="badge bg-{{ $badge }}">{{ strtoupper($lastLog->action) }}</span>
                                <br>
                                <small class="text-muted">{{ $lastLog->created_at->diffForHumans() }}</small>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>


                        {{-- ACTION --}}
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-1">

                                {{-- STAFF --}}
                                @if(!$isArchive && auth()->user()->role === 'staff')
                                    <button class="btn btn-sm btn-success"
                                            data-toggle="modal"
                                            data-target="#downloadModal{{ $doc->id }}">
                                        <i class="fas fa-download"></i>
                                    </button>

                                {{-- ADMIN --}}
                                @elseif(auth()->user()->role === 'admin')

                                    {{-- DOKUMEN AKTIF --}}
                                    @if(!$isArchive)
                                        <a href="{{ route('documents.edit',$doc->id) }}"
                                           class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <form action="{{ route('documents.destroy',$doc->id) }}"
                                              method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button onclick="return confirm('Arsipkan dokumen ini?')"
                                                    class="btn btn-sm btn-danger">
                                                <i class="fas fa-archive"></i>
                                            </button>
                                        </form>

                                    {{-- ARSIP → RESTORE --}}
                                    @else
                                        <form action="{{ route('archives.restore',$doc->id) }}"
                                              method="POST" class="d-inline">
                                            @csrf
                                            <button onclick="return confirm('Pulihkan dokumen ini?')"
                                                    class="btn btn-sm btn-success">
                                                <i class="fas fa-undo"></i>
                                            </button>
                                        </form>
                                    @endif
                                @endif
                            </div>
                        </td>
                    </tr>

                    {{-- MODAL DOWNLOAD --}}
                    @if(!$isArchive)
                    <div class="modal fade" id="downloadModal{{ $doc->id }}" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                            
                                <div class="modal-header">
                                    <h5 class="modal-title">
                                        <i class="fas fa-download"></i> Konfirmasi Download
                                    </h5>
                                    <button type="button" class="close" data-dismiss="modal">
                                        <span>&times;</span>
                                    </button>
                                </div>
                            
                                <div class="modal-body text-center">
                                    <p>Yakin ingin mendownload dokumen berikut?</p>
                                    <strong>{{ $doc->title }}</strong>
                                    <br>
                                    <small class="text-muted">
                                        {{ number_format($doc->file_size / 1024 / 1024, 2) }} MB
                                    </small>
                                </div>
                            
                                <div class="modal-footer justify-content-between">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                        Batal
                                    </button>
                                
                                    <a href="{{ route('documents.download',$doc->id) }}"
                                       class="btn btn-success btn-confirm-download">
                                        <i class="fas fa-download"></i> Download
                                    </a>
                                </div>
                            
                            </div>
                        </div>
                    </div>
                    @endif


                    {{-- MODAL PREVIEW PDF --}}
                    @if($doc->file_type === 'pdf' && !$doc->is_archived)
                    <div class="modal fade" id="previewModal{{ $doc->id }}" tabindex="-1">
                        <div class="modal-dialog modal-lg modal-dialog-centered" style="max-width:90%;">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Preview: {{ $doc->title }}</h5>
                                    <button type="button" class="close" data-dismiss="modal">
                                        <span>&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body" style="height:80vh;">
                                    <iframe src="{{ route('documents.view_pdf',$doc->id) }}"
                                            data-doc-id="{{ $doc->id }}"
                                            class="iframe-preview"
                                            style="width:100%; height:100%;" frameborder="0"></iframe>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted">
                            Belum ada dokumen
                        </td>
                    </tr>
                @endforelse

                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- AUTO HIDE ALERT --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Ketika modal dibuka, log view via AJAX
    document.querySelectorAll('.modal').forEach(modal => {
        modal.addEventListener('shown.bs.modal', function () {
            const iframe = this.querySelector('.iframe-preview');
            if (!iframe) return;
            const docId = iframe.dataset.docId;

            fetch("{{ route('documents.log_view') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ document_id: docId })
            }).then(res => res.json())
            .then(data => {
                if(data.success){
                    console.log('Log view tercatat untuk dokumen ID ' + docId);
                }
            });
        });
    });

        // WORD PREVIEW ALERT
    document.querySelectorAll('.preview-word').forEach(btn => {
        btn.addEventListener('click', function () {
            const title = this.dataset.title;

            alert(
                "❌ Preview tidak tersedia\n\n" +
                "Dokumen Word tidak bisa dipreview.\n" +
                "Silakan download file untuk membuka:\n\n" +
                title
            );
        });
    });

    // AUTO CLOSE MODAL SETELAH DOWNLOAD
    document.querySelectorAll('.btn-confirm-download').forEach(btn => {
        btn.addEventListener('click', function () {
            const modal = this.closest('.modal');
            if (modal) {
                setTimeout(() => {
                    $(modal).modal('hide');
                }, 300);
            }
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
