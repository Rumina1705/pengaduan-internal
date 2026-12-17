<div class="sidebar-brand d-flex align-items-center gap-3">
    <div class="brand-icon"><i class="bi bi-megaphone-fill"></i></div>
    <div>
        <h3>Dinas Pertanian &amp;<br>Ketahanan Pangan<br>Kota Palu</h3>
        <p>Panel Pegawai</p>
    </div>
</div>

<div class="sidebar-label">Menu Utama</div>

<nav class="sidebar-nav">
    <a href="{{ route('pegawai.dashboard') }}" class="{{ request()->routeIs('pegawai.dashboard') ? 'active' : '' }}">
        <i class="bi bi-grid-1x2-fill"></i><span>Dashboard</span>
    </a>
    <a href="{{ route('pegawai.complaints.create') }}" class="{{ request()->routeIs('pegawai.complaints.create') ? 'active' : '' }}">
        <i class="bi bi-plus-circle-fill"></i><span>Buat Pengaduan</span>
    </a>
    <a href="{{ route('pegawai.complaints.index') }}" class="{{ request()->routeIs('pegawai.complaints.index') ? 'active' : '' }}">
        <i class="bi bi-clock-history"></i><span>Riwayat Pengaduan</span>
    </a>
    <a href="{{ route('pegawai.profile.edit') }}" class="{{ request()->routeIs('pegawai.profile.*') ? 'active' : '' }}">
        <i class="bi bi-person-circle"></i><span>Profil Saya</span>
    </a>
    <a href="{{ route('security.2fa.settings') }}" class="{{ request()->routeIs('security.2fa.*') ? 'active' : '' }}">
        <i class="bi bi-shield-lock-fill"></i><span>Keamanan 2FA</span>
    </a>
</nav>

<div class="sidebar-footer">
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn-logout"><i class="bi bi-box-arrow-right"></i><span>Keluar</span></button>
    </form>
</div>
