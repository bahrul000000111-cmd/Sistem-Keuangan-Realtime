<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Keuangan Realtime</title>
    <!-- Tambahin CSS Bootstrap atau Tailwind di sini -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <a class="navbar-brand" href="{{ url('/') }}">Sistem Keuangan</a>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav mr-auto">
                {{-- MENU DAFTAR SPM CUMA MUNCUL BUAT USER BIASA --}}
                @if(Auth::check() && Auth::user()->role == 'user')
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('spm.index') }}">Daftar SPM</a>
                </li>
                @endif

                {{-- MENU DASHBOARD --}}
                @if(Auth::check() && (Auth::user()->role == 'staff' || Auth::user()->role == 'admin'))
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('dashboard.index') }}">Dashboard</a>
                </li>
                @endif

                <li class="nav-item dropdown">
                    <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown">
                        <i class="fas fa-bell"></i>
                        @php
                        use App\Models\Spm;
                        
                            $notif_count = Spm::where('user_id', Auth::id())
                                            ->where('is_read', false)
                                            ->count();
                        @endphp
                        @if($notif_count > 0)
                            <span class="badge badge-danger">{{ $notif_count }}</span>
                        @endif
                    </a>
                    <div class="dropdown-menu">
                        <a class="dropdown-item" href="{{ route('spm.index') }}">
                            Ada {{ $notif_count }} SPM yang statusnya berubah!
                        </a>
                    </div>
                </li>

                {{-- MENU KELOLA SPM BUAT STAFF & ADMIN --}}
                @if(Auth::check() && (Auth::user()->role == 'staff' || Auth::user()->role == 'admin'))
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('spm.kelola') }}">Kelola SPM</a>
                </li>
                @endif
            </ul>

            {{-- BAGIAN NAMA USER & LOGOUT --}}
            <ul class="navbar-nav ml-auto">
                @auth
                    <li class="nav-item dropdown">
                        <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown">
                            {{ Auth::user()->name }}
                        </a>
                        <div class="dropdown-menu dropdown-menu-right">
                            <a class="dropdown-item" href="{{ route('logout') }}"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                Logout
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </div>
                    </li>
                @endauth
            </ul>
        </div>
    </nav>

    <div class="container">
        @yield('content')
    </div>

    <!-- Tambahin JS Bootstrap -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>