<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'KlinikSehat') }} – @yield('title', 'Dashboard')</title>

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        :root {
            --brand: #B2D0CC;
            --brand-dark: #7BAAA5;
            --brand-light: #E0EDEC;
            --sidebar-width: 240px;
        }
        body { background: #f4f8f7; font-family: 'Segoe UI', system-ui, sans-serif; }

        /* navbar */
        .navbar-brand { font-weight: 700; letter-spacing: -.5px; color: #1a3c3a !important; }
        .navbar { background: #fff !important; border-bottom: 2px solid var(--brand); box-shadow: 0 2px 8px rgba(0,0,0,.06); }
        .nav-link { color: #4a6965 !important; font-weight: 500; }
        .nav-link:hover, .nav-link.active { color: #1a3c3a !important; }
        .navbar-nav .nav-item.dropdown .dropdown-menu { border: 1px solid var(--brand-light); border-radius: 10px; box-shadow: 0 4px 16px rgba(0,0,0,.1); }

        /* badge role */
        .badge-admin  { background: #e74c3c; }
        .badge-dokter { background: #2980b9; }
        .badge-pasien { background: var(--brand-dark); }

        /* cards */
        .card { border: none; border-radius: 12px; box-shadow: 0 2px 12px rgba(0,0,0,.06); }
        .card-header { background: var(--brand-light); border-bottom: 1px solid var(--brand); border-radius: 12px 12px 0 0 !important; font-weight: 600; color: #1a3c3a; }

        /* buttons */
        .btn-brand { background: var(--brand); color: #1a3c3a; border: none; font-weight: 600; }
        .btn-brand:hover { background: var(--brand-dark); color: #fff; }

        /* table */
        .table thead th { background: var(--brand-light); color: #1a3c3a; font-weight: 600; border-bottom: 2px solid var(--brand); }

        /* flash message */
        .flash-message { position: fixed; top: 80px; right: 20px; z-index: 9999; min-width: 300px; animation: slideIn .3s ease; }
        @keyframes slideIn { from { opacity:0; transform: translateX(40px); } to { opacity:1; transform: translateX(0); } }

        /* page header */
        .page-header { background: linear-gradient(135deg, var(--brand) 0%, var(--brand-dark) 100%); color: #1a3c3a; padding: 1.5rem 2rem; margin-bottom: 1.5rem; }
        .page-header h1 { font-size: 1.5rem; font-weight: 700; margin: 0; }
        .page-header p { margin: 0; opacity: .7; font-size: .9rem; }

        /* status badge */
        .status-badge { padding: .3em .75em; border-radius: 20px; font-size: .8rem; font-weight: 600; }

        /* queue */
        .queue-card { border-left: 4px solid var(--brand); }
        .queue-number { font-size: 1.1rem; font-weight: 700; color: var(--brand-dark); }
    </style>

    @stack('styles')
</head>
<body>
    {{-- NAVBAR --}}
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('dashboard') }}">KlinikSehat</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarMain">
                {{-- ADMIN NAV --}}
                @if(auth()->user()->isAdmin())
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link @active('admin.dashboard')" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link @active('admin.specializations.*')" href="{{ route('admin.specializations.index') }}">Spesialisasi</a></li>
                    <li class="nav-item"><a class="nav-link @active('admin.doctors.*')" href="{{ route('admin.doctors.index') }}">Dokter</a></li>
                    <li class="nav-item"><a class="nav-link @active('admin.patients.*')" href="{{ route('admin.patients.index') }}">Pasien</a></li>
                    <li class="nav-item"><a class="nav-link @active('admin.reports.*')" href="{{ route('admin.reports.index') }}">Laporan</a></li>
                    <li class="nav-item"><a class="nav-link @active('queue.*')" href="{{ route('queue.index') }}">Antrian</a></li>
                </ul>
                @elseif(auth()->user()->isDoctor())
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link @active('doctor.dashboard')" href="{{ route('doctor.dashboard') }}">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link @active('doctor.schedules.*')" href="{{ route('doctor.schedules.index') }}">Jadwal Saya</a></li>
                    <li class="nav-item"><a class="nav-link @active('doctor.appointments.*')" href="{{ route('doctor.appointments.index') }}">Appointment</a></li>
                    <li class="nav-item"><a class="nav-link @active('queue.*')" href="{{ route('queue.index') }}">Antrian</a></li>
                </ul>
                @else
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link @active('patient.dashboard')" href="{{ route('patient.dashboard') }}">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link @active('patient.appointments.*')" href="{{ route('patient.appointments.index') }}">Appointment Saya</a></li>
                    <li class="nav-item"><a class="nav-link @active('patient.history.*')" href="{{ route('patient.history.index') }}">Riwayat</a></li>
                    <li class="nav-item"><a class="nav-link @active('queue.*')" href="{{ route('queue.index') }}">Antrian</a></li>
                </ul>
                @endif

                {{-- USER DROPDOWN --}}
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" data-bs-toggle="dropdown">
                            <span class="badge rounded-pill badge-{{ auth()->user()->role }} text-white" style="font-size:.7rem">{{ ucfirst(auth()->user()->role) }}</span>
                            {{ auth()->user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person me-2"></i>Profil</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Keluar</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    {{-- FLASH MESSAGES --}}
    @if(session('success'))
    <div class="flash-message alert alert-success alert-dismissible shadow" role="alert">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif
    @if(session('error'))
    <div class="flash-message alert alert-danger alert-dismissible shadow" role="alert">
        <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    {{-- MAIN CONTENT --}}
    <main class="container py-4">
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer class="text-center py-3 mt-4" style="color:#7BAAA5; font-size:.85rem; border-top: 1px solid var(--brand-light);">
        &copy; {{ date('Y') }} KlinikSehat. All rights reserved.
    </footer>

    {{-- Scripts --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    {{-- Auto-dismiss flash --}}
    <script>
        setTimeout(() => {
            document.querySelectorAll('.flash-message').forEach(el => {
                bootstrap.Alert.getOrCreateInstance(el)?.close();
            });
        }, 4000);
    </script>

    @stack('scripts')
</body>
</html>