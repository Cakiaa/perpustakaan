<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — {{ \App\Models\Setting::get('library_name', 'Perpustakaan') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="{{ session('dark_mode') ? 'dark-mode' : '' }}">

<div class="sidebar-overlay"></div>

<!-- Sidebar -->
<aside class="sidebar">
    <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
        @if(file_exists(public_path('images/logo-smamita.png')))
            <img src="{{ asset('images/logo-smamita.png') }}" alt="SMAMITA" class="brand-logo">
        @else
            <div class="brand-logo-placeholder"><i class="bi bi-book-half"></i></div>
        @endif
        <div>
            <div class="brand-text">{{ \App\Models\Setting::get('library_name', 'Perpustakaan') }}</div>
            <div class="brand-sub">{{ \App\Models\Setting::get('school_name', 'Sekolah') }}</div>
        </div>
    </a>

    <div class="sidebar-section">
        <div class="sidebar-section-label">Menu Utama</div>
        <ul class="sidebar-nav">
            <li class="nav-item">
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            </li>
        </ul>
    </div>

    @if(auth()->user()->hasAnyRole(['super_admin','petugas']))
    <div class="sidebar-section">
        <div class="sidebar-section-label">Koleksi</div>
        <ul class="sidebar-nav">
            <li class="nav-item">
                <a href="{{ route('admin.books.index') }}" class="nav-link {{ request()->routeIs('admin.books.*') ? 'active' : '' }}">
                    <i class="bi bi-journals"></i> Manajemen Buku
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.categories.index') }}" class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    <i class="bi bi-tags"></i> Kategori
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.shelves.index') }}" class="nav-link {{ request()->routeIs('admin.shelves.*') ? 'active' : '' }}">
                    <i class="bi bi-box-seam"></i> Rak Penyimpanan
                </a>
            </li>
        </ul>
    </div>
    @endif

    @if(auth()->user()->hasAnyRole(['super_admin','petugas']))
    <div class="sidebar-section">
        <div class="sidebar-section-label">Sirkulasi</div>
        <ul class="sidebar-nav">
            <li class="nav-item">
                <a href="{{ route('admin.members.index') }}" class="nav-link {{ request()->routeIs('admin.members.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i> Anggota
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.borrowings.index') }}" class="nav-link {{ request()->routeIs('admin.borrowings.*') ? 'active' : '' }}">
                    <i class="bi bi-arrow-right-circle"></i> Peminjaman
                    @php $activeCount = \App\Models\Borrowing::where('status','borrowed')->count(); @endphp
                    @if($activeCount > 0)
                        <span class="badge bg-primary">{{ $activeCount }}</span>
                    @endif
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.returns.index') }}" class="nav-link {{ request()->routeIs('admin.returns.*') ? 'active' : '' }}">
                    <i class="bi bi-arrow-left-circle"></i> Pengembalian
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.reservations.index') }}" class="nav-link {{ request()->routeIs('admin.reservations.*') ? 'active' : '' }}">
                    <i class="bi bi-bookmark-check"></i> Reservasi
                    @php $pendingRes = \App\Models\Reservation::where('status','pending')->count(); @endphp
                    @if($pendingRes > 0)
                        <span class="badge bg-warning text-dark">{{ $pendingRes }}</span>
                    @endif
                </a>
            </li>
        </ul>
    </div>
    @endif

    <div class="sidebar-section">
        <div class="sidebar-section-label">Laporan</div>
        <ul class="sidebar-nav">
            <li class="nav-item">
                <a href="#reportsMenu" data-bs-toggle="collapse" class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}" aria-expanded="{{ request()->routeIs('admin.reports.*') ? 'true' : 'false' }}">
                    <i class="bi bi-file-earmark-bar-graph"></i> Laporan
                    <i class="bi bi-chevron-right collapse-arrow"></i>
                </a>
                <div class="collapse {{ request()->routeIs('admin.reports.*') ? 'show' : '' }}" id="reportsMenu">
                    <ul class="sidebar-nav collapse-nav">
                        <li><a href="{{ route('admin.reports.borrowings') }}" class="nav-link {{ request()->routeIs('admin.reports.borrowings') ? 'active' : '' }}">Peminjaman</a></li>
                        <li><a href="{{ route('admin.reports.books') }}" class="nav-link {{ request()->routeIs('admin.reports.books') ? 'active' : '' }}">Buku</a></li>
                        <li><a href="{{ route('admin.reports.members') }}" class="nav-link {{ request()->routeIs('admin.reports.members') ? 'active' : '' }}">Anggota</a></li>
                        <li><a href="{{ route('admin.reports.fines') }}" class="nav-link {{ request()->routeIs('admin.reports.fines') ? 'active' : '' }}">Denda</a></li>
                    </ul>
                </div>
            </li>
        </ul>
    </div>

    @if(auth()->user()->isSuperAdmin())
    <div class="sidebar-section">
        <div class="sidebar-section-label">Administrasi</div>
        <ul class="sidebar-nav">
            <li class="nav-item">
                <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <i class="bi bi-person-gear"></i> Pengguna
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.settings.index') }}" class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}">
                    <i class="bi bi-gear"></i> Pengaturan
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.logs.index') }}" class="nav-link {{ request()->routeIs('admin.logs.*') ? 'active' : '' }}">
                    <i class="bi bi-journal-text"></i> Log Aktivitas
                </a>
            </li>
        </ul>
    </div>
    @endif

    <div class="sidebar-section">
        <ul class="sidebar-nav">
            <li class="nav-item">
                <a href="{{ route('opac.index') }}" target="_blank" class="nav-link">
                    <i class="bi bi-globe"></i> OPAC Publik
                </a>
            </li>
        </ul>
    </div>
</aside>

<!-- Main Wrapper -->
<div class="main-wrapper">
    <!-- Topbar -->
    <nav class="topbar">
        <button id="sidebarToggle" class="btn btn-icon btn-light me-2">
            <i class="bi bi-list fs-5"></i>
        </button>
        <span class="topbar-title d-none d-sm-block">@yield('page-title', 'Dashboard')</span>

        <div class="ms-auto d-flex align-items-center gap-2">
            <!-- Dark mode -->
            <button id="darkModeToggle" class="btn btn-icon btn-light" title="Toggle Dark Mode">
                <i class="bi bi-moon"></i>
            </button>

            <!-- Overdue alert -->
            @php $overdueCount = \App\Models\Borrowing::where('status','borrowed')->where('due_date','<',today())->count(); @endphp
            @if($overdueCount > 0)
            <a href="{{ route('admin.borrowings.index', ['status' => 'overdue']) }}" class="btn btn-icon position-relative" style="color:#ef4444">
                <i class="bi bi-bell-fill"></i>
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:0.6rem">{{ $overdueCount }}</span>
            </a>
            @endif

            <!-- User dropdown -->
            <div class="dropdown">
                <button class="btn btn-light d-flex align-items-center gap-2 px-2" data-bs-toggle="dropdown">
                    <div class="avatar-placeholder" style="width:32px;height:32px;font-size:0.7rem">
                        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                    </div>
                    <span class="d-none d-md-block" style="font-size:0.85rem;font-weight:500">{{ auth()->user()->name }}</span>
                    <i class="bi bi-chevron-down" style="font-size:0.7rem"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><h6 class="dropdown-header">{{ auth()->user()->getRoleNames()->first() }}</h6></li>
                    <li><a class="dropdown-item" href="{{ route('admin.profile.edit') }}"><i class="bi bi-person me-2"></i>Profil Saya</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="bi bi-box-arrow-right me-2"></i>Keluar
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Page Content -->
    <main>
        <!-- Flash Messages -->
        <div class="px-3 pt-3">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible alert-auto-dismiss fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible alert-auto-dismiss fade show" role="alert">
                    <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    <strong>Terdapat kesalahan:</strong>
                    <ul class="mb-0 mt-1 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
        </div>

        @yield('content')
    </main>

    <footer class="text-center py-3" style="font-size:0.78rem;color:#94a3b8;border-top:1px solid #e2e8f0;margin-top:2rem">
        &copy; {{ date('Y') }} {{ \App\Models\Setting::get('library_name', 'Perpustakaan') }} — {{ \App\Models\Setting::get('school_name', 'Sekolah') }}
    </footer>
</div>

@stack('scripts')
</body>
</html>
