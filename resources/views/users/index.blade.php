@extends('layout.app')

@section('content')
<div class="container-fluid">

    {{-- ALERT --}}
    @foreach (['success','error'] as $msg)
        @if(session($msg))
            <div class="alert alert-{{ $msg === 'success' ? 'success' : 'warning' }} alert-dismissible fade show auto-hide shadow-sm">
                <i class="fas {{ $msg === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle' }}"></i>
                {{ session($msg) }}
            </div>
        @endif
    @endforeach

    @if($errors->any())
        <div class="alert alert-danger auto-hide shadow-sm">
            <i class="fas fa-exclamation-triangle"></i>
            <ul class="mb-0 mt-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

{{-- HEADER --}}
<div class="row mb-3 align-items-center">
    
    <div class="col d-flex align-items-center">
        <div>
            <h4 class="mb-0">
                <i class="fas fa-users text-info me-1"></i>
                Manajemen User
            </h4>
            <small class="text-muted">Kelola akun admin & staff</small>
        </div>
    </div>

    <div class="col-auto ms-auto">
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary me-2">
            <i class="fas fa-arrow-left"></i>
        </a>
        <a href="{{ route('users.create') }}" class="btn btn-primary">
            <i class="fas fa-user-plus me-1"></i> Tambah User
        </a>
    </div>

</div>


    {{-- SEARCH --}}
    <div class="row mb-2">
        <div class="col-md-4">
            <div class="input-group shadow-sm">
                <input type="text" id="searchUser" class="form-control" placeholder="Cari nama / email...">
                <span class="input-group-text bg-info text-white">
                    <i class="fas fa-search"></i>
                </span>
            </div>
        </div>
    </div>

    {{-- TABLE --}}
    <div class="card shadow-sm border-0">
        <div class="card-body table-responsive p-0">

            <table class="table table-hover table-bordered mb-0" id="userTable">
                <thead class="bg-info text-white text-center">
                    <tr>
                        <th width="50">No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th width="120">Role</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($users as $index => $user)
                        <tr class="user-row">
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td class="fw-semibold">{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td class="text-center">
                                <span class="badge {{ $user->role === 'admin' ? 'bg-danger' : 'bg-info' }}">
                                    {{ strtoupper($user->role) }}
                                </span>
                            </td>
                            <td class="text-center">
                                @if(Auth::user()->isAdmin() && $user->role !== 'admin')
                                    <a href="{{ route('users.edit', $user->id) }}"
                                       class="btn btn-warning btn-sm"
                                       data-bs-toggle="tooltip"
                                       title="Edit User">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                @endif

                                @if($user->role !== 'admin')
                                    <button class="btn btn-danger btn-sm btn-delete"
                                            data-id="{{ $user->id }}"
                                            data-name="{{ $user->name }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                @else
                                    <span class="text-muted small">Protected</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                <i class="fas fa-user-slash"></i> Tidak ada user
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>

        <div class="card-footer d-flex justify-content-between">
            <small class="text-muted">
                Total User: <strong id="userCount">{{ $users->count() }}</strong>
            </small>
        </div>
    </div>
</div>

{{-- DELETE MODAL --}}
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-trash"></i> Hapus User
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <form method="POST" id="deleteForm">
                @csrf
                @method('DELETE')

                <div class="modal-body">
                    <p>Yakin ingin menghapus user:</p>
                    <h6 class="fw-bold text-danger" id="deleteUserName"></h6>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <button class="btn btn-danger">
                        Ya, Hapus
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- SCRIPT --}}
<script>
document.addEventListener('DOMContentLoaded', () => {

    // 🔍 LIVE SEARCH
    const search = document.getElementById('searchUser');
    const rows   = document.querySelectorAll('.user-row');
    const count  = document.getElementById('userCount');

    search.addEventListener('keyup', () => {
        let visible = 0;
        const value = search.value.toLowerCase();

        rows.forEach(row => {
            const match = row.innerText.toLowerCase().includes(value);
            row.style.display = match ? '' : 'none';
            if (match) visible++;
        });

        count.innerText = visible;
    });

    // 🗑 DELETE MODAL
    const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
    const deleteForm  = document.getElementById('deleteForm');
    const deleteName  = document.getElementById('deleteUserName');

    document.querySelectorAll('.btn-delete').forEach(btn => {
        btn.addEventListener('click', () => {
            deleteName.innerText = btn.dataset.name;
            deleteForm.action = `/users/${btn.dataset.id}`;
            deleteModal.show();
        });
    });

    // ✨ TOOLTIP
    new bootstrap.Tooltip(document.body, {
        selector: '[data-bs-toggle="tooltip"]'
    });

    // ⏱ AUTO HIDE ALERT
    setTimeout(() => {
        document.querySelectorAll('.auto-hide').forEach(el => {
            el.style.opacity = '0';
            setTimeout(() => el.remove(), 500);
        });
    }, 4000);
});
</script>
@endsection
