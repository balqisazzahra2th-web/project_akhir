<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('dashboard') }}">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-parking"></i>
        </div>
        <div class="sidebar-brand-text mx-3">Aplikasi Parkir</div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    @if(auth()->check())
        @if(auth()->user()->role == 'admin')
            <li class="nav-item">
                <a class="nav-link" href="{{ route('dashboard') }}">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('user.index') }}">
                    <i class="fas fa-fw fa-users"></i>
                    <span>User</span></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('kendaraan.index') }}">
                    <i class="fas fa-fw fa-car"></i>
                    <span>Kendaraan</span></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('tarif.index') }}">
                    <i class="fas fa-fw fa-money-bill"></i>
                    <span>Tarif</span></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('area_parkir.index') }}">
                    <i class="fas fa-fw fa-map-marker-alt"></i>
                    <span>Area Parkir</span></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('laporan.index') }}">
                    <i class="fas fa-fw fa-file-alt"></i>
                    <span>Laporan</span></a>
            </li>

        @elseif(auth()->user()->role == 'petugas')
            <li class="nav-item">
                <a class="nav-link" href="{{ route('dashboard') }}">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('transaksi.index') }}">
                    <i class="fas fa-fw fa-exchange-alt"></i>
                    <span>Transaksi</span></a>
            </li>

        @elseif(auth()->user()->role == 'owner')
            <li class="nav-item">
                <a class="nav-link" href="{{ route('dashboard') }}">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span></a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('laporan.index') }}">
                    <i class="fas fa-fw fa-file-alt"></i>
                    <span>Laporan</span></a>
            </li>
        @endif
    @endif

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
