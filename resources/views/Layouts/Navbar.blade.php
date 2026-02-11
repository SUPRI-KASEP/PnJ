<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="#">Sistem Rekrutmen</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">

                @auth

                    {{-- Menu Admin --}}
                    @if(auth()->user()->role == 'admin')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard Admin</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Kelola User</a>
                        </li>
                    @endif

                    {{-- Menu Recruitment --}}
                    @if(auth()->user()->role == 'recruitment')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('recruitment.dashboard') }}">Dashboard Recruitment</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Lowongan</a>
                        </li>
                    @endif

                    {{-- Menu Applicant --}}
                    @if(auth()->user()->role == 'applicant')
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('applicant.dashboard') }}">Dashboard Applicant</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#">Lamaran Saya</a>
                        </li>
                    @endif

                    {{-- Nama User --}}
                    <li class="nav-item">
                        <span class="nav-link text-warning">
                            {{ auth()->user()->name }} ({{ auth()->user()->role }})
                        </span>
                    </li>

                    {{-- Logout --}}
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button class="btn btn-sm btn-danger ms-2">Logout</button>
                        </form>
                    </li>

                @endauth

                @guest
                    <li class="nav-item">
                        <a class="btn btn-secondary" href="{{ route('login') }}">Login</a>
                    </li>
                @endguest

            </ul>
        </div>
    </div>
</nav>
