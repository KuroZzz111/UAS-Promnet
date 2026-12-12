<div id="layoutSidenav_nav">
    <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
        <div class="sb-sidenav-menu">
            <div class="nav">
                <div class="sb-sidenav-menu-heading">Utama</div>
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                    <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                    Dashboard
                </a>

                <div class="sb-sidenav-menu-heading">Master Data</div>
                <a class="nav-link {{ request()->routeIs('admin.tugas.*') ? 'active' : '' }}" href="{{ route('admin.tugas.index') }}">
                    <div class="sb-nav-link-icon"><i class="fas fa-tasks"></i></div>
                    Data Tugas
                </a>
            </div>
        </div>
        <div class="sb-sidenav-footer">
            <div class="small">Login sebagai:</div>
            Admin Tasklist
        </div>
    </nav>
</div>

