<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="/dashboard">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class=""></i>
        </div>
        <div class="sidebar-brand-text mx-3">SIKEBOT</div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item {{ request()->is('dashboard') ? 'active' : '' }}">
        <a class="nav-link" href="/dashboard">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Data Kependudukan
    </div>

    <!-- Dropdown Data Kependudukan -->
    <li class="nav-item">
        <a class="nav-link {{ request()->is('datakk*') || request()->is('penduduk*') || request()->is('rw*') || request()->is('rt*') ? '' : 'collapsed' }}"
            href="#" data-toggle="collapse" data-target="#collapseKependudukan"
            aria-expanded="{{ request()->is('datakk*') || request()->is('penduduk*') || request()->is('rw*') || request()->is('rt*') ? 'true' : 'false' }}"
            aria-controls="collapseKependudukan">
            <i class="fas fa-fw fa-users"></i>
            <span>Data Kependudukan</span>
        </a>
        <div id="collapseKependudukan"
            class="collapse {{ request()->is('datakk*') || request()->is('penduduk*') || request()->is('rw*') || request()->is('rt*') ? 'show' : '' }}"
            aria-labelledby="headingKependudukan" data-parent="#accordionSidebar">
            <!-- ubah bg-white jadi bg-gradient-primary sidebar-dark -->
            <div class="bg-gradient-primary sidebar-dark py-2 collapse-inner rounded">
                <a class="collapse-item text-white {{ request()->is('penduduk*') ? 'active' : '' }}"
                    href="/penduduk">Penduduk</a>
                <a class="collapse-item text-white {{ request()->is('datakk*') ? 'active' : '' }}" href="/datakk">Data
                    KK</a>                
                <a class="collapse-item text-white {{ request()->is('rw*') ? 'active' : '' }}" href="/rw">Data
                    RW</a>
                <a class="collapse-item text-white {{ request()->is('rt*') ? 'active' : '' }}" href="/rt">Data
                    RT</a>
            </div>
        </div>
    </li>


    <!-- Heading -->
    <div class="sidebar-heading">
        Master Data
    </div>

    <!-- Dropdown Master Data -->
    <li class="nav-item">
        <a class="nav-link {{ request()->is('gdr*') || request()->is('pekerjaan*') || request()->is('pendidikan*') || request()->is('perkawinan*') || request()->is('shdk*') ? '' : 'collapsed' }}"
            href="#" data-toggle="collapse" data-target="#collapseMaster"
            aria-expanded="{{ request()->is('gdr*') || request()->is('pekerjaan*') || request()->is('pendidikan*') || request()->is('perkawinan*') || request()->is('shdk*') ? 'true' : 'false' }}"
            aria-controls="collapseMaster">
            <i class="fas fa-fw fa-database"></i>
            <span>Master Data</span>
        </a>
        <div id="collapseMaster"
            class="collapse {{ request()->is('gdr*') || request()->is('pekerjaan*') || request()->is('pendidikan*') || request()->is('perkawinan*') || request()->is('shdk*') ? 'show' : '' }}"
            aria-labelledby="headingMaster" data-parent="#accordionSidebar">
            <div class="bg-gradient-primary sidebar-dark py-2 collapse-inner rounded">
                <a class="collapse-item text-white {{ request()->is('gdr*') ? 'active' : '' }}" href="/gdr">Gula
                    Darah</a>
                <a class="collapse-item text-white {{ request()->is('pekerjaan*') ? 'active' : '' }}"
                    href="/pekerjaan">Pekerjaan</a>
                <a class="collapse-item text-white {{ request()->is('pendidikan*') ? 'active' : '' }}"
                    href="/pendidikan">Pendidikan</a>
                <a class="collapse-item text-white {{ request()->is('perkawinan*') ? 'active' : '' }}"
                    href="/perkawinan">Perkawinan</a>
                <a class="collapse-item text-white {{ request()->is('shdk*') ? 'active' : '' }}" href="/shdk">Susunan
                    Keluarga</a>
            </div>

        </div>
    </li>


    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
