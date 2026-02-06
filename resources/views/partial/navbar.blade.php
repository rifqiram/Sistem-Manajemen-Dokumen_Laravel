<nav class="main-header navbar navbar-expand navbar-white navbar-light shadow-sm">

    <!-- LEFT -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link nav-icon-hover" data-widget="pushmenu" href="#">
                <i class="fas fa-bars"></i>
            </a>
        </li>
    </ul>

    <!-- RIGHT -->
    <ul class="navbar-nav ml-auto">

        <!-- USER PROFILE -->
        <li class="nav-item dropdown user-menu">
            <a href="#"
               class="nav-link dropdown-toggle d-flex align-items-center nav-user-hover"
               data-toggle="dropdown">
                <img src="{{ asset('adminlte/dist/img/user2-160x160.jpg') }}"
                     class="user-image img-circle elevation-2"
                     alt="User Image">

                <span class="d-none d-md-inline ml-1 font-weight-semibold">
                    {{ auth()->user()->name }}
                </span>
            </a>

            <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right shadow-lg border-0">

                <!-- USER HEADER -->
                <li class="user-header bg-gradient-primary">
                    <img src="{{ asset('adminlte/dist/img/user2-160x160.jpg') }}"
                         class="img-circle elevation-3 mb-2"
                         alt="User Image">

                    <p class="mb-0 font-weight-bold">
                        {{ auth()->user()->name }}
                    </p>

                    <span class="badge badge-light mt-1">
                        {{ strtoupper(auth()->user()->role) }}
                    </span>
                </li>

                <!-- FOOTER -->
                <li class="user-footer d-flex justify-content-between">
                    <a href="{{ route('profile.index') }}"
                       class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-user"></i> Profile
                    </a>

                    <form action="{{ route('logout') }}"
                          method="POST">
                        @csrf
                        <button type="submit"
                                class="btn btn-outline-danger btn-sm">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </li>

            </ul>
        </li>

    </ul>
</nav>

{{-- STYLE ENHANCEMENT --}}
<style>
.nav-icon-hover {
    transition: all .25s ease;
}
.nav-icon-hover:hover {
    transform: rotate(-90deg);
}

.nav-user-hover {
    transition: background .25s ease, box-shadow .25s ease;
    border-radius: 50px;
    padding: 6px 10px;
}
.nav-user-hover:hover {
    background: rgba(0,0,0,0.04);
    box-shadow: inset 0 0 0 1px rgba(0,0,0,0.05);
}

.user-menu .user-image {
    width: 32px;
    height: 32px;
    object-fit: cover;
}

.bg-gradient-primary {
    background: linear-gradient(135deg, #007bff, #00bcd4);
}
</style>

{{-- MICRO JS --}}
<script>
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.nav-icon-hover').forEach(el => {
        el.addEventListener('click', () => {
            el.classList.add('text-primary');
            setTimeout(() => el.classList.remove('text-primary'), 300);
        });
    });
});
</script>
