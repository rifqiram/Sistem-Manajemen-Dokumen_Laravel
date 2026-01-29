@extends('layout.app')

@section('title', 'Manajemen User')

@section('content')
<div class="container-fluid">

    {{-- ALERT SUCCESS / ERROR --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show auto-hide" role="alert">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-warning alert-dismissible fade show auto-hide" role="alert">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show auto-hide" role="alert">
            <i class="fas fa-exclamation-triangle"></i> 
            <ul class="mb-0 mt-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Action Buttons --}}
    <div class="row mb-3">
        <div class="col-md-12 text-end">
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Dashboard
            </a>
            <a href="{{ route('users.create') }}" class="btn btn-primary">
                <i class="fas fa-user-plus"></i> Tambah User
            </a>
        </div>
    </div>

    {{-- Users Table --}}
    <div class="card card-info card-outline">

        <div class="card-body table-responsive p-0">
            <table class="table table-hover table-bordered table-striped">
                <thead class="bg-info text-white">
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th style="width: 120px;">Role</th>
                        <th style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $index => $user)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                <span class="badge {{ $user->role === 'admin' ? 'bg-danger' : 'bg-info' }}">
                                    {{ strtoupper($user->role) }}
                                </span>
                            </td>
                            <td class="text-center">
                                {{-- Edit hanya jika current user admin dan target bukan admin --}}
                                @if(Auth::user()->isAdmin() && $user->role !== 'admin')
                                    <a href="{{ route('users.edit', $user->id) }}" class="btn btn-warning btn-sm mb-1">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                @endif

                                {{-- Delete hanya jika target bukan admin --}}
                                @if($user->role !== 'admin')
                                    <form action="{{ route('users.destroy', $user->id) }}" method="POST" 
                                          onsubmit="return confirm('Yakin hapus user ini?')" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger btn-sm mb-1">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                @else
                                    <span class="text-muted small">Protected</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Tidak ada user</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card-footer text-end">
            <small>Total Users: {{ $users->count() }}</small>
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
