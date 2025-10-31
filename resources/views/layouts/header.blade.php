<header>
    <h1>My Personal Website</h1>
    <nav>
        <ul>
            <li class="{{ request()->routeIs('beranda') ? 'active' : '' }}">
                <a href="{{ route('beranda') }}">Beranda</a>
            </li>
            <li class="{{ request()->routeIs('datadiri') ? 'active' : '' }}">
                <a href="{{ route('datadiri') }}">Data Diri</a>
            </li>
            <li class="{{ request()->routeIs('aktivitas.index') ? 'active' : '' }}">
                <a href="{{ route('aktivitas.index') }}">Aktivitas</a>
            </li>
            <li class="{{ request()->routeIs('kontak') ? 'active' : '' }}">
                <a href="{{ route('kontak') }}">Kontak</a>
            </li>
        </ul>
    </nav>
</header>

<style>
/* Header */
header {
    background: linear-gradient(90deg, #ff9a9e, #fad0c4);
    padding: 20px;
    text-align: center;
    color: white;
    border-bottom-left-radius: 30px;
    border-bottom-right-radius: 30px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

header h1 {
    margin: 0;
    font-size: 28px;
    font-weight: 700;
    letter-spacing: 1px;
}

/* Navbar */
nav ul {
    list-style-type: none;
    padding: 0;
    display: inline-flex;
    gap: 20px;
    margin-top: 15px;
}

nav ul li {
    background: white;
    border-radius: 20px;
    padding: 8px 18px;
    box-shadow: 0 3px 6px rgba(0,0,0,0.1);
    transition: all 0.3s;
}

nav ul li a {
    text-decoration: none;
    color: #ff6f91;
    font-weight: bold;
    transition: all 0.3s;
}

/* Hover dan aktif */
nav ul li:hover {
    background: #ff6f91;
    transform: scale(1.1);
}

nav ul li:hover a {
    color: white;
}

nav ul li.active {
    background: #ff6f91;
}

nav ul li.active a {
    color: white;
}
</style>
