<div class="sidebar-brand d-flex align-items-center gap-3">
    <div class="brand-icon"><i class="bi bi-shield-lock-fill"></i></div>
    <div>
        <h3>Dinas Pertanian &amp;<br>Ketahanan Pangan<br>Kota Palu</h3>
        <p>Panel Superadmin</p>
    </div>
</div>

<div class="sidebar-label">Superadmin</div>

<nav class="sidebar-nav">
    <a href="{{ route('superadmin.dashboard') }}" class="{{ request()->routeIs('superadmin.dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i><span>Dashboard</span>
    </a>
    <a href="{{ route('superadmin.activity-logs.index') }}" class="{{ request()->routeIs('superadmin.activity-logs.*') ? 'active' : '' }}">
        <i class="bi bi-clock-history"></i><span>Log Aktivitas</span>
    </a>
    <a href="{{ route('superadmin.users.index') }}" class="{{ request()->routeIs('superadmin.users.*') ? 'active' : '' }}">
        <i class="bi bi-person-lock"></i><span>Akun Terblokir</span>
    </a>
</nav>

<div class="sidebar-label">Menu Admin (Lihat Saja)</div>
<nav class="sidebar-nav">
    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <i class="bi bi-grid-1x2-fill"></i><span>Dashboard</span>
    </a>
    <a href="{{ route('admin.complaints.index') }}" class="{{ request()->routeIs('admin.complaints.index') ? 'active' : '' }}">
        <i class="bi bi-inbox-fill"></i><span>Daftar Pengaduan</span>
    </a>
    <a href="{{ route('admin.complaints.completed') }}" class="{{ request()->routeIs('admin.complaints.completed') ? 'active' : '' }}">
        <i class="bi bi-check-circle-fill"></i><span>Pengaduan Selesai</span>
    </a>
    <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
        <i class="bi bi-tags-fill"></i><span>Kategori Pengaduan</span>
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
