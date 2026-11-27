<div class="sidebar">
    <div class="sidebar-logo">
        <div class="logo-text">MAMPANG 3 FC</div>
    </div>
    
    <nav class="sidebar-menu">
        <div class="menu-item">
            <a href="{{ route('pelatih.dashboard') }}" class="{{ request()->routeIs('pelatih.dashboard') ? 'active' : '' }}">
                <i class="fas fa-dashboard"></i> Dashboard
            </a>
        </div>
        <div class="menu-item">
            <a href="{{ route('pelatih.siswa.index') }}" class="{{ request()->routeIs('pelatih.siswa.*') ? 'active' : '' }}">
                <i class="fas fa-users"></i> Data Siswa
            </a>
        </div>
        <div class="menu-item">
            <a href="{{ route('pelatih.jadwal.index') }}" class="{{ request()->routeIs('pelatih.jadwal.*') ? 'active' : '' }}">
                <i class="fas fa-calendar"></i> Jadwal Latihan
            </a>
        </div>
        <div class="menu-item">
            <a href="{{ route('pelatih.presensi.index') }}" class="{{ request()->routeIs('pelatih.presensi.*') ? 'active' : '' }}">
                <i class="fas fa-clipboard-check"></i> Presensi
            </a>
        </div>
        <div class="menu-item">
            <a href="{{ route('pelatih.penilaian.index') }}" class="{{ request()->routeIs('pelatih.penilaian.*') ? 'active' : '' }}">
                <i class="fas fa-star"></i> Penilaian
            </a>
        </div>
        <div class="menu-item mt-4">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-link text-white w-100 text-start ps-3">
                    <i class="fas fa-sign-out-alt"></i> Keluar
                </button>
            </form>
        </div>
    </nav>
</div>