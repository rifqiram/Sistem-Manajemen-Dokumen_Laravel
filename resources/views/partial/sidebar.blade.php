<aside class="main-sidebar sidebar-dark-primary elevation-4 d-flex flex-column sidebar-modern"
       style="height: 100vh; position: fixed;">

    <!-- Brand Logo -->
    <a href="{{ route('dashboard') }}"
       class="brand-link text-center border-bottom sidebar-brand">
        <span class="brand-text font-weight-semibold">
            <i class="fas fa-folder-open mr-1"></i>
            Manajemen Dokumen
        </span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar d-flex flex-column flex-grow-1 p-0">

        <!-- MENU -->
        <nav class="mt-2 flex-grow-1 overflow-auto">
            <ul class="nav nav-pills nav-sidebar flex-column nav-modern" role="menu">

                {{-- Dashboard --}}
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}"
                       class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                {{-- Dokumen Aktif --}}
                <li class="nav-item">
                    <a href="{{ route('documents.index') }}"
                       class="nav-link {{ request()->routeIs('documents.index') && !request()->get('status') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-file-alt"></i>
                        <p>Dokumen Aktif</p>
                    </a>
                </li>

                {{-- Arsip Dokumen --}}
                <li class="nav-item">
                    <a href="{{ route('documents.arsip') }}"
                       class="nav-link {{ request()->routeIs('documents.arsip') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-archive"></i>
                        <p>Arsip Dokumen</p>
                    </a>
                </li>

                {{-- Manajemen User --}}
                @if(auth()->user()->role === 'admin')
                    <li class="nav-item">
                        <a href="{{ route('users.index') }}"
                           class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-users"></i>
                            <p>Manajemen User</p>
                        </a>
                    </li>
                @endif

            </ul>
        </nav>

        <!-- LOGOUT -->
        <div class="p-3 border-top sidebar-logout">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="btn btn-danger w-100 btn-sm">
                    <i class="fas fa-sign-out-alt mr-1"></i> Logout
                </button>
            </form>
        </div>

    </div>
</aside>

{{-- CONTENT OFFSET --}}
<style>
.content-wrapper {
    margin-left: 250px;
}
</style>

{{-- SIDEBAR STYLE --}}
<style>
.sidebar-modern {
    width: 250px;
}

.sidebar-brand {
    padding: 1rem;
    font-size: 1rem;
    letter-spacing: .3px;
}

.nav-modern .nav-link {
    margin: 4px 10px;
    border-radius: 6px;
    transition: all .25s ease;
}

.nav-modern .nav-link i {
    transition: transform .25s ease;
}

.nav-modern .nav-link:hover {
    background: rgba(255,255,255,.08);
    transform: translateX(4px);
}

.nav-modern .nav-link:hover i {
    transform: scale(1.1);
}

.nav-modern .nav-link.active {
    background: linear-gradient(135deg, #007bff, #00bcd4);
    box-shadow: 0 4px 10px rgba(0,123,255,.35);
    color: #fff;
}

.nav-modern .nav-link.active i {
    color: #fff;
}

.sidebar-logout button {
    transition: all .25s ease;
}

.sidebar-logout button:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 10px rgba(220,53,69,.4);
}
</style>

{{-- MICRO JS (ACTIVE PULSE) --}}
<script>
document.addEventListener('DOMContentLoaded', () => {
    const active = document.querySelector('.nav-modern .nav-link.active');
    if (active) {
        active.classList.add('pulse');
        setTimeout(() => active.classList.remove('pulse'), 600);
    }
});
</script>

<style>
.pulse {
    animation: pulseGlow .6s ease;
}
@keyframes pulseGlow {
    0% { box-shadow: 0 0 0 rgba(0,123,255,0); }
    50% { box-shadow: 0 0 15px rgba(0,123,255,.7); }
    100% { box-shadow: 0 0 0 rgba(0,123,255,0); }
}
</style>
