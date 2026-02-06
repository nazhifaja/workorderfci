@props(['active' => 'dashboard'])

<style>
    .navbar-produksi {
        background: linear-gradient(135deg, #1e3a5f 0%, #2d5a87 100%);
        padding: 1rem 2rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        position: sticky;
        top: 0;
        z-index: 100;
    }

    .navbar-produksi .navbar-brand {
        color: white;
        font-size: 1.5rem;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 0.8rem;
        text-decoration: none;
    }

    .navbar-produksi .navbar-brand svg {
        width: 32px;
        height: 32px;
        fill: white;
    }

    .navbar-produksi .navbar-menu {
        display: flex;
        gap: 0.5rem;
    }

    .navbar-produksi .navbar-link {
        color: white;
        text-decoration: none;
        padding: 0.5rem 1rem;
        border-radius: 8px;
        transition: all 0.3s;
        font-weight: 500;
    }

    .navbar-produksi .navbar-link:hover {
        background: rgba(255, 255, 255, 0.15);
    }

    .navbar-produksi .navbar-link.active {
        background: rgba(255, 255, 255, 0.2);
    }

    .navbar-produksi .navbar-user {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .navbar-produksi .user-info {
        color: white;
        text-align: right;
    }

    .navbar-produksi .user-info .name {
        font-weight: 600;
        font-size: 1rem;
    }

    .navbar-produksi .user-info .role {
        font-size: 0.8rem;
        opacity: 0.8;
        text-transform: uppercase;
    }

    .navbar-produksi .btn-logout {
        background: rgba(255, 255, 255, 0.2);
        color: white;
        border: 1px solid rgba(255, 255, 255, 0.3);
        padding: 0.6rem 1.2rem;
        border-radius: 8px;
        cursor: pointer;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        text-decoration: none;
    }

    .navbar-produksi .btn-logout:hover {
        background: rgba(255, 255, 255, 0.3);
    }
</style>

<nav class="navbar-produksi">
    <a href="{{ route('produksi.dashboard') }}" class="navbar-brand">
        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
        </svg>
        FirstFCI
    </a>
    <div class="navbar-menu">
        <a href="{{ route('produksi.dashboard') }}" class="navbar-link {{ $active === 'dashboard' ? 'active' : '' }}">Dashboard</a>
        <a href="{{ route('produksi.formulation.index') }}" class="navbar-link {{ $active === 'formulation' ? 'active' : '' }}">Formulasi</a>
    </div>
    <div class="navbar-user">
        <div class="user-info">
            <div class="name">{{ Auth::user()->username }}</div>
            <div class="role">Produksi</div>
        </div>
        <a href="{{ url('/logout') }}" class="btn-logout"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            Logout
        </a>
        <form id="logout-form" action="{{ url('/logout') }}" method="POST" style="display: none;">
            @csrf
        </form>
    </div>
</nav>
