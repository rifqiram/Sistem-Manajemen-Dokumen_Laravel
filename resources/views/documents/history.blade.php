@extends('layout.app')

@section('content')
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-3">

        {{-- KIRI --}}
        <div>
            <a href="{{ route('documents.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>

        {{-- KANAN --}}
        <div class="text-end">
            <h4 class="mb-0">
                <i class="fas fa-history"></i> Riwayat Aktivitas Dokumen
            </h4>
            <small class="text-muted">
                Log view, download, create, update, dan delete dokumen
            </small>
        </div>
    </div>

    {{-- SEARCH --}}
    <div class="row mb-2">
        <div class="col-md-4">
            <input type="text" id="searchHistory"
                   class="form-control form-control-sm"
                   placeholder="🔍 Cari dokumen / user / aksi...">
        </div>

        @if(auth()->user()->role === 'admin')
        <div class="col-md-8 text-end">
            <span id="checkedCounter"
                  class="badge badge-danger d-none">
                0 dipilih
            </span>
        </div>
        @endif
    </div>

    {{-- FORM --}}
    <form action="{{ route('documents.history.delete') }}" method="POST">
        @csrf
        @method('DELETE')

        <div class="card shadow-sm">

            {{-- TABLE --}}
            <div class="card-body table-responsive p-0">
                <table class="table table-hover align-middle mb-0" id="historyTable">
                    <thead class="thead-light sticky-top bg-white">
                        <tr>
                            <th width="50">No</th>
                            <th>Dokumen</th>
                            <th>User</th>
                            <th class="text-center">Aksi</th>
                            <th class="text-center">IP</th>
                            <th class="text-center">Waktu</th>
                            @if(auth()->user()->role === 'admin')
                                <th width="60" class="text-center">
                                    <input type="checkbox" id="checkAll">
                                </th>
                            @endif
                        </tr>
                    </thead>

                    <tbody>
                    @forelse ($logs as $log)
                        <tr class="history-row">
                            <td>{{ $loop->iteration + ($logs->currentPage()-1)*$logs->perPage() }}</td>

                            <td>
                                <strong>{{ $log->document?->title ?? '-' }}</strong>
                            </td>

                            <td>
                                {{ $log->user?->name ?? 'Guest' }} <br>
                                <small class="text-muted">
                                    {{ $log->user?->role ? strtoupper($log->user->role) : '-' }}
                                </small>
                            </td>

                            <td class="text-center">
                                @php
                                    $action = $log->action;
                                    if($action === 'archive' && optional($log->document)->is_archived === false){
                                        $action = 'restore';
                                    }

                                    $badge = match($action) {
                                        'download' => 'success',
                                        'create' => 'primary',
                                        'update' => 'warning',
                                        'delete' => 'danger',
                                        'archive' => 'secondary',
                                        'restore' => 'success',
                                        default => 'secondary'
                                    };
                                @endphp
                                <span class="badge bg-{{ $badge }}">
                                    {{ strtoupper($action) }}
                                </span>
                            </td>

                            <td class="text-center">
                                <code>{{ $log->ip_address ?? '-' }}</code>
                            </td>

                            <td class="text-center">
                                {{ $log->created_at->format('d M Y H:i') }}<br>
                                <small class="text-muted">
                                    {{ $log->created_at->diffForHumans() }}
                                </small>
                            </td>

                            @if(auth()->user()->role === 'admin')
                                <td class="text-center">
                                    <input type="checkbox"
                                           name="log_ids[]"
                                           value="{{ $log->id }}"
                                           class="checkItem">
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ auth()->user()->role === 'admin' ? 7 : 6 }}"
                                class="text-center text-muted py-4">
                                <i class="fas fa-info-circle"></i>
                                Belum ada aktivitas dokumen
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            {{-- ACTION ADMIN --}}
            @if(auth()->user()->role === 'admin')
            <div class="px-3 py-2 d-flex justify-content-end">
                <div style="width: 60px;">
                    <button type="submit"
                            class="btn btn-danger btn-sm w-100"
                            onclick="return confirm('Yakin hapus history yang dipilih?')">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
            @endif

            {{-- PAGINATION --}}
            <div class="card-footer d-flex justify-content-start">
                @if($logs->hasPages())
                    <ul class="pagination mb-0">
                        @if($logs->onFirstPage())
                            <li class="page-item disabled">
                                <span class="page-link">&laquo; Previous</span>
                            </li>
                        @else
                            <li class="page-item">
                                <a class="page-link"
                                   href="{{ $logs->previousPageUrl() }}">
                                    &laquo; Previous
                                </a>
                            </li>
                        @endif

                        @if($logs->hasMorePages())
                            <li class="page-item">
                                <a class="page-link"
                                   href="{{ $logs->nextPageUrl() }}">
                                    Next &raquo;
                                </a>
                            </li>
                        @else
                            <li class="page-item disabled">
                                <span class="page-link">
                                    Next &raquo;
                                </span>
                            </li>
                        @endif
                    </ul>
                @endif
            </div>

        </div>
    </form>
</div>

{{-- SCRIPT --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    // 🔍 SEARCH REALTIME
    const searchInput = document.getElementById('searchHistory');
    const rows = document.querySelectorAll('.history-row');

    searchInput.addEventListener('keyup', function () {
        const keyword = this.value.toLowerCase();
        rows.forEach(row => {
            row.style.display = row.innerText.toLowerCase().includes(keyword)
                ? ''
                : 'none';
        });
    });

    // CHECKBOX ADMIN
    const checkAll = document.getElementById('checkAll');
    const checkItems = document.querySelectorAll('.checkItem');
    const counter = document.getElementById('checkedCounter');

    function updateCounter() {
        const total = Array.from(checkItems).filter(i => i.checked).length;
        if (counter) {
            counter.innerText = total + ' dipilih';
            counter.classList.toggle('d-none', total === 0);
        }
    }

    if (checkAll) {
        checkAll.addEventListener('change', function () {
            checkItems.forEach(cb => cb.checked = this.checked);
            updateCounter();
        });

        checkItems.forEach(cb => {
            cb.addEventListener('change', function () {
                checkAll.checked = Array.from(checkItems).every(i => i.checked);
                updateCounter();
                this.closest('tr').classList.toggle('table-danger', this.checked);
            });
        });
    }
});
</script>
@endsection
