<div id="sidebar" class="active">
    <div class="sidebar-wrapper active">
        <div class="sidebar-header">
            <div class="d-flex justify-content-between">
                <div class="logo">
                    <a href="{{ route('dashboard') }}">
                        <img src="{{ asset('assets/images/gambar/E-Cycle-removebg-preview.png') }}" alt="Logo"
                            style="width: 120px; height: auto;">
                    </a>
                </div>

                <div class="toggler">
                    <a href="#" class="sidebar-hide d-xl-none d-block"><i class="bi bi-x bi-middle"></i></a>
                </div>
            </div>
        </div>
        <div class="sidebar-menu">
            <ul class="menu">
                <li class="sidebar-title">Menu</li>

                <li class="sidebar-item {{ Request::routeIs('dashboard') ? 'active' : '' }}">
                    <a href="{{ route('dashboard') }}" class="sidebar-link">
                        <i class="bi bi-grid-fill"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <li class="sidebar-item  {{ Request::routeIs('kolaborasi.index') ? 'active' : '' }}">
                    <a href="{{ route('kolaborasi.index') }}" class='sidebar-link'>
                        <i class="bi bi-grid-1x2-fill"></i>
                        <span>Kolaborasi</span>
                    </a>
                </li>

                <li class="sidebar-item  {{ Request::routeIs('pendataan-sampah.index') ? 'active' : '' }}">
                    <a href="{{ route('pendataan-sampah.index') }}" class='sidebar-link'>
                        <i class="bi bi-file-earmark-medical-fill"></i>
                        <span>Pendataan</span>
                    </a>
                </li>

                <li class="sidebar-item  {{ Request::routeIs('pemilahan-sampah.index') ? 'active' : '' }}">
                    <a href="{{ route('pemilahan-sampah.index') }}" class='sidebar-link'>
                        <i class="bi bi-pen-fill"></i>
                        <span>Pemilahan</span>
                    </a>
                </li>

                <li class="sidebar-title">Master Data</li>

                <li class="sidebar-item  {{ Request::routeIs('jenis_sampah.index') ? 'active' : '' }}">
                    <a href="{{ route('jenis_sampah.index') }}" class='sidebar-link'>
                        <i class="bi bi-hexagon-fill"></i>
                        <span>Sampah</span>
                    </a>
                </li>

            </ul>
        </div>
        <button class="sidebar-toggler btn x"><i data-feather="x"></i></button>
    </div>
</div>
