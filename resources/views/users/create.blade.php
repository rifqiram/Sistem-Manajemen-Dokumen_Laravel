@extends('layout.app')

@section('content')
<div class="container-fluid">

    {{-- HEADER --}}
    <div class="row mb-3 align-items-center">
        <div class="col-md-6">
            <h4 class="mb-0">
                <i class="fas fa-user-plus text-info"></i> Tambah User
            </h4>
            <small class="text-muted">Buat akun admin atau staff baru</small>
        </div>

    </div>

    {{-- ALERT ERROR --}}
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show auto-hide">
            <i class="fas fa-exclamation-triangle me-1"></i>
            <strong>Gagal menyimpan data!</strong>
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
                <i class="fas fa-user-edit"></i> Form Tambah User
            </h3>
        </div>

        <form action="{{ route('users.store') }}" method="POST" id="userForm">
            @csrf

            <div class="card-body">

                <div class="row">

                    {{-- NAMA --}}
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label class="fw-bold">Nama</label>
                            <input type="text"
                                   name="name"
                                   class="form-control"
                                   value="{{ old('name') }}"
                                   placeholder="Nama lengkap"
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
                                   value="{{ old('email') }}"
                                   placeholder="email@example.com"
                                   required>
                        </div>
                    </div>

                    {{-- PASSWORD --}}
                    <div class="col-md-6">
                        <div class="form-group mb-3">
                            <label class="fw-bold">Password</label>
                            <div class="input-group">
                                <input type="password"
                                       name="password"
                                       id="password"
                                       class="form-control"
                                       placeholder="Password"
                                       required>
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
                                       placeholder="Ulangi password"
                                       required>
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
                            <select name="role" class="form-control" required>
                                <option value="">-- Pilih Role --</option>
                                <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>
                                    Admin
                                </option>
                                <option value="staff" {{ old('role') === 'staff' ? 'selected' : '' }}>
                                    Staff
                                </option>
                            </select>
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
                    <i class="fas fa-save"></i> Simpan User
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
            const target = document.getElementById(btn.dataset.target);
            const icon = btn.querySelector('i');

            if (target.type === 'password') {
                target.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                target.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        });
    });

    // ⏳ LOADING SUBMIT
    const form = document.getElementById('userForm');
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
