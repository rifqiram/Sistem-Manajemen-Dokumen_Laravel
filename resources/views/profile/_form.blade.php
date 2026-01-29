<form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="form-group">
        <label>Nama</label>
        <input type="text" name="name" class="form-control" value="{{ auth()->user()->name }}" required>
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
            <img src="{{ asset('storage/' . auth()->user()->profile_photo) }}" width="100" class="mt-2 img-thumbnail">
        @endif
    </div>

    <button type="submit" class="btn btn-primary">
        <i class="fas fa-save"></i> Simpan
    </button>
</form>
