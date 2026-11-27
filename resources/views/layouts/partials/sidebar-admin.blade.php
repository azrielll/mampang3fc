<div class="sidebar">
    <div class="sidebar-logo">
        <div class="logo-text">MAMPANG 3 FC</div>
    </div>
    
    <nav class="sidebar-menu">
        <div class="menu-item">
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-dashboard"></i> Dashboard
            </a>
        </div>
        <div class="menu-item">
            <a href="{{ route('admin.siswa.index') }}" class="{{ request()->routeIs('admin.siswa.*') ? 'active' : '' }}">
                <i class="fas fa-users"></i> Data Siswa
            </a>
        </div>
        <div class="menu-item">
            <a href="{{ route('admin.pelatih.index') }}" class="{{ request()->routeIs('admin.pelatih.*') ? 'active' : '' }}">
                <i class="fas fa-user-tie"></i> Data Pelatih
            </a>
        </div>
        <div class="menu-item">
            <a href="{{ route('admin.jadwal.index') }}" class="{{ request()->routeIs('admin.jadwal.*') ? 'active' : '' }}">
                <i class="fas fa-calendar"></i> Jadwal Latihan
            </a>
        </div>
        <div class="menu-item">
            <a href="{{ route('admin.presensi.index') }}" class="{{ request()->routeIs('admin.presensi.*') ? 'active' : '' }}">
                <i class="fas fa-clipboard-check"></i> Presensi
            </a>
        </div>
        <div class="menu-item">
            <a href="{{ route('admin.prestasi.index') }}" class="{{ request()->routeIs('admin.prestasi.*') ? 'active' : '' }}">
                <i class="fas fa-trophy"></i> Prestasi
            </a>
        </div>
        <div class="menu-item">
            <a href="{{ route('admin.informasi.index') }}" class="{{ request()->routeIs('admin.informasi.*') ? 'active' : '' }}">
                <i class="fas fa-newspaper"></i> Informasi
            </a>
        </div>
        <div class="menu-item">
            <a href="{{ route('admin.pertandingan.index') }}" class="{{ request()->routeIs('admin.pertandingan.*') ? 'active' : '' }}">
                <i class="fas fa-futbol"></i> Pertandingan
            </a>
        </div>
        <div class="menu-item">
            <a href="{{ route('admin.riwayat-gol.index') }}" class="{{ request()->routeIs('admin.riwayat-gol.*') ? 'active' : '' }}">
                <i class="fas fa-bullseye"></i> Riwayat Gol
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