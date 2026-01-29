<aside class="main-sidebar sidebar-dark-primary elevation-4 d-flex flex-column" style="height: 100vh; position: fixed;">

    <!-- Brand Logo -->
    <a href="{{ route('dashboard') }}" class="brand-link text-center">
        <span class="brand-text font-weight-light">Manajemen Dokumen</span>
    </a>

    <!-- Sidebar Menu -->
    <div class="sidebar d-flex flex-column flex-grow-1 p-0">
        
        <!-- Nav items: scrollable -->
        <nav class="mt-2 flex-grow-1 overflow-auto">
            <ul class="nav nav-pills nav-sidebar flex-column" role="menu">

                {{-- Dashboard --}}
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                {{-- Dokumen Aktif --}}
                <li class="nav-item">
                    <a href="{{ route('documents.index') }}" class="nav-link {{ request()->routeIs('documents.index') && !request()->get('status') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-file"></i>
                        <p>Dokumen Aktif</p>
                    </a>
                </li>

                {{-- Arsip Dokumen --}}
                <li class="nav-item">
                    <a href="{{ route('documents.arsip') }}" class="nav-link {{ request()->routeIs('documents.arsip') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-archive"></i>
                        <p>Arsip Dokumen</p>
                    </a>
                </li>

                {{-- Manajemen User (Admin Only) --}}
                @if(auth()->user()->role === 'admin')
                    <li class="nav-item">
                        <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-users"></i>
                            <p>Manajemen User</p>
                        </a>
                    </li>
                @endif

            </ul>
        </nav>

        <!-- Logout di bagian bawah -->
        <div class="p-3">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-danger w-100">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>

    </div>

</aside>

<!-- Adjust main content margin -->
<style>
    .content-wrapper {
        margin-left: 250px; /* sesuaikan dengan lebar sidebar */
    }
</style>
