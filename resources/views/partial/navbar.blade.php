<nav class="main-header navbar navbar-expand navbar-white navbar-light ">

    <!-- LEFT -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#">
                <i class="fas fa-bars"></i>
            </a>
        </li>
    </ul>

    <!-- RIGHT -->
    <ul class="navbar-nav ml-auto">

        <!-- USER PROFILE -->
        <li class="nav-item dropdown user-menu">
            <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
                <img src="{{ asset('adminlte/dist/img/user2-160x160.jpg') }}"
                     class="user-image img-circle elevation-2"
                     alt="User Image">
                <span class="d-none d-md-inline">
                    {{ auth()->user()->name }}
                </span>
            </a>

            <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right">

                <li class="user-header bg-primary">
                    <img src="{{ asset('adminlte/dist/img/user2-160x160.jpg') }}"
                         class="img-circle elevation-2"
                         alt="User Image">
                    <p>
                        {{ auth()->user()->name }}
                        <small>{{ strtoupper(auth()->user()->role) }}</small>
                    </p>
                </li>

                <li class="user-footer">
                    <a href="{{ route('profile.index') }}"
                       class="btn btn-default btn-flat">
                        Profile
                    </a>

                    <form action="{{ route('logout') }}"
                          method="POST"
                          class="float-right">
                        @csrf
                        <button type="submit"
                                class="btn btn-danger btn-flat">
                            Logout
                        </button>
                    </form>
                </li>

            </ul>
        </li>

    </ul>
</nav>
