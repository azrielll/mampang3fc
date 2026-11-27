<div class="sidebar">
    <div class="sidebar-logo">
        <div class="logo-text">MAMPANG 3 FC</div>
    </div>
    
    <nav class="sidebar-menu">
        <div class="menu-item">
            <a href="{{ route('orangtua.dashboard') }}" class="{{ request()->routeIs('orangtua.dashboard') ? 'active' : '' }}">
                <i class="fas fa-dashboard"></i> Dashboard
            </a>
        </div>
        <div class="menu-item">
            <a href="{{ route('orangtua.anak.index') }}" class="{{ request()->routeIs('orangtua.anak.*') ? 'active' : '' }}">
                <i class="fas fa-child"></i> Data Anak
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