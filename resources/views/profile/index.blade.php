@extends('layout.app')

@section('title', 'Profile')

@section('content')
<div class="container-fluid">

    {{-- ALERTS SUCCESS / ERROR --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show auto-hide">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-warning alert-dismissible fade show auto-hide">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show auto-hide">
            <i class="fas fa-exclamation-triangle"></i>
            <ul class="mb-0 mt-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">
        <!-- PROFILE CARD -->
        <div class="col-md-4">
            <div class="card card-primary card-outline">
                <div class="card-body box-profile text-center">

                    <img class="profile-user-img img-fluid img-circle"
                         src="{{ auth()->user()->profile_photo ? asset('storage/' . auth()->user()->profile_photo) : asset('adminlte/dist/img/user2-160x160.jpg') }}"
                         alt="User profile picture"
                         style="width: 120px; height: 120px; object-fit: cover;">

                    <h3 class="profile-username mt-3">{{ auth()->user()->name }}</h3>
                    <p class="text-muted">{{ strtoupper(auth()->user()->role) }}</p>

                    <ul class="list-group list-group-unbordered mb-3">
                        <li class="list-group-item">
                            <b>Email</b> <span class="float-right">{{ auth()->user()->email }}</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- EDIT PROFILE FORM -->
        <div class="col-md-8">
            <div class="card card-primary">
                <div class="card-header">
                    <h3 class="card-title">Edit Profile</h3>
                </div>

                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="card-body">

                        <div class="form-group">
                            <label>Nama</label>
                            <input type="text" name="name" class="form-control"
                                   value="{{ old('name', auth()->user()->name) }}" required>
                        </div>

                        <div class="form-group">
                            <label>Password Baru (opsional)</label>
                            <input type="password" name="password" class="form-control">
                        </div>

                        <div class="form-group">
                            <label>Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" class="form-control">
                        </div>

                        <div class="form-group">
                            <label>Foto Profil</label>
                            <input type="file" name="profile_photo" class="form-control">
                            @if(auth()->user()->profile_photo)
                                <img src="{{ asset('storage/' . auth()->user()->profile_photo) }}"
                                     width="100" class="mt-2 img-thumbnail">
                            @endif
                        </div>

                    </div>

                    <div class="card-footer d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>

{{-- SCRIPT FADE-OUT ALERT --}}
<script>
    window.addEventListener('DOMContentLoaded', () => {
        const alerts = document.querySelectorAll('.auto-hide');
        alerts.forEach(alert => {
            setTimeout(() => {
                alert.style.transition = 'opacity 0.8s';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 800);
            }, 4000); // 4 detik
        });
    });
</script>
@endsection
