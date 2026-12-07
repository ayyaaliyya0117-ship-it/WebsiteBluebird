<aside class="sidebar">
    <div class="sidebar-brand">
        <img src="{{ asset('assets/img/logobluebird.png') }}" alt="Logo Bluebird" class="sidebar-logo">
        <p>ADMINISTRATOR PANEL</p>
    </div>

    <a href="{{ route('admin.dashboard') }}"
        class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>

    <a href="{{ route('admin.applicants.index') }}"
        class="{{ request()->routeIs('admin.applicants.*') ? 'active' : '' }}">Data Pelamar</a>

    <a href="{{ route('admin.drivers.index') }}"
        class="{{ request()->routeIs('admin.drivers.*') ? 'active' : '' }}">NIP Pengemudi</a>

    <a href="{{ route('admin.faqs.index') }}"
        class="{{ request()->routeIs('admin.faqs.*') ? 'active' : '' }}">Kelola FAQ</a>

    <a href="{{ route('admin.testimonials.index') }}"
        class="{{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}">Kelola Testimoni</a>

    <a href="{{ route('home') }}">Lihat Website</a>

    <form action="{{ route('logout') }}" method="POST" class="sidebar-logout">
        @csrf
        <button type="submit">Logout</button>
    </form>
</aside>
