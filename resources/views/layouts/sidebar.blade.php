<!-- Sidebar -->
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('dashboard') }}">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-parking"></i>
        </div>
        <div class="sidebar-brand-text mx-3">E-Parkir</div>
    </a>

    <hr class="sidebar-divider my-0">

    @if(auth()->user()->role != 'owner')
    <!-- Nav Item - Dashboard -->
    <li class="nav-item">
        <a class="nav-link" href="{{ route('dashboard') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span></a>
    </li>

    <hr class="sidebar-divider">
    @endif

    @if(auth()->user()->role == 'admin')
        <div class="sidebar-heading">Admin</div>
        <li class="nav-item"><a class="nav-link" href="{{ route('admin.user.index') }}"><i class="fas fa-fw fa-users"></i><span>User</span></a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('admin.kendaraan.index') }}"><i class="fas fa-fw fa-car"></i><span>Kendaraan</span></a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('admin.tarif.index') }}"><i class="fas fa-fw fa-money-bill"></i><span>Tarif</span></a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('admin.area_parkir.index') }}"><i class="fas fa-fw fa-map-marker-alt"></i><span>Area Parkir</span></a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('laporan') }}"><i class="fas fa-fw fa-file-alt"></i><span>Laporan</span></a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('admin.log') }}"><i class="fas fa-fw fa-history"></i><span>Log Aktivitas</span></a></li>
    @elseif(auth()->user()->role == 'petugas')
        <div class="sidebar-heading">Petugas</div>
        <li class="nav-item"><a class="nav-link" href="{{ route('petugas.transaksi') }}"><i class="fas fa-fw fa-exchange-alt"></i><span>Transaksi</span></a></li>
    @elseif(auth()->user()->role == 'owner')
        <div class="sidebar-heading">Owner</div>
        <li class="nav-item"><a class="nav-link" href="{{ route('laporan') }}"><i class="fas fa-fw fa-file-alt"></i><span>Laporan</span></a></li>
    @endif

</ul>
<!-- End of Sidebar -->
