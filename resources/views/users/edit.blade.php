@extends('layout.app')

@section('content')
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="row mb-3 align-items-center">
        <div class="col-md-6">
            <h4 class="mb-0">
                <i class="fas fa-user-edit text-info"></i> Edit User
            </h4>
            <small class="text-muted">Perbarui data akun pengguna</small>
        </div>

    </div>

    {{-- ALERT ERROR --}}
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show auto-hide">
            <i class="fas fa-exclamation-triangle me-1"></i>
            <strong>Terjadi kesalahan!</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    {{-- CARD FORM --}}
    <div class="card shadow-sm border-0 card-info card-outline">

        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-user-cog"></i> Form Edit User
            </h3>
        </div>

        <form action="{{ route('users.update', $user->id) }}" method="POST" id="editUserForm">
            @csrf
            @method('PUT')

            <div class="card-body">

                <div class="row">

                    {{-- NAMA --}}
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label class="fw-bold">Nama</label>
                            <input type="text"
                                   name="name"
                                   class="form-control"
                                   value="{{ old('name', $user->name) }}"
                                   required>
                        </div>
                    </div>

                    {{-- EMAIL --}}
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label class="fw-bold">Email</label>
                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   value="{{ old('email', $user->email) }}"
                                   required>
                        </div>
                    </div>

                    {{-- PASSWORD --}}
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label class="fw-bold">
                                Password Baru
                                <small class="text-muted">(opsional)</small>
                            </label>
                            <div class="input-group">
                                <input type="password"
                                       name="password"
                                       id="password"
                                       class="form-control"
                                       placeholder="Kosongkan jika tidak diubah">
                                <div class="input-group-append">
                                    <button type="button"
                                            class="btn btn-outline-secondary toggle-password"
                                            data-target="password">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- KONFIRMASI PASSWORD --}}
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label class="fw-bold">Konfirmasi Password</label>
                            <div class="input-group">
                                <input type="password"
                                       name="password_confirmation"
                                       id="password_confirmation"
                                       class="form-control"
                                       placeholder="Ulangi password baru">
                                <div class="input-group-append">
                                    <button type="button"
                                            class="btn btn-outline-secondary toggle-password"
                                            data-target="password_confirmation">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ROLE --}}
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label class="fw-bold">Role</label>

                            @if(Auth::user()->role === 'admin')
                                <select name="role" class="form-control" required>
                                    <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>
                                        Admin
                                    </option>
                                    <option value="staff" {{ old('role', $user->role) === 'staff' ? 'selected' : '' }}>
                                        Staff
                                    </option>
                                </select>
                            @else
                                <input type="text"
                                       class="form-control"
                                       value="{{ strtoupper($user->role) }}"
                                       disabled>
                            @endif
                        </div>
                    </div>

                </div>

            </div>

            {{-- FOOTER --}}
            <div class="card-footer d-flex justify-content-end gap-2">
                <a href="{{ route('users.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Batal
                </a>

                <button type="submit" class="btn btn-info" id="submitBtn">
                    <i class="fas fa-save"></i> Simpan Perubahan
                </button>
            </div>

        </form>

    </div>

</div>

{{-- JS --}}
<script>
document.addEventListener('DOMContentLoaded', () => {

    // 👁️ TOGGLE PASSWORD
    document.querySelectorAll('.toggle-password').forEach(btn => {
        btn.addEventListener('click', () => {
            const input = document.getElementById(btn.dataset.target);
            const icon = btn.querySelector('i');

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        });
    });

    // ⏳ LOADING SUBMIT
    const form = document.getElementById('editUserForm');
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
