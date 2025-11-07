<header>
    <div class="logo">My Personal Website</div>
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
  background: linear-gradient(135deg, #A7C7E7 0%, #B3D9FF 50%, #89CFF0 100%);
  color: #ffffff ;
  padding: 15px 50px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  box-shadow: 0 4px 20px rgba(167, 199, 231, 0.3); /* Shadow baby blue halus */
  position: sticky;
  top: 0;
  z-index: 1000;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  border-bottom: 1px solid rgba(255, 255, 255, 0.2);
}

/* Logo */
.logo {
  font-size: 28px;
  font-weight: 700;
  letter-spacing: 1.5px;
  cursor: pointer;
  transition: all 0.3s ease;
  text-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
  color: #2C3E50;
}

.logo:hover {
  transform: scale(1.05) translateY(-2px);
  color: #34495E; /* Sedikit lebih gelap untuk efek hover */
  text-shadow: 0 2px 6px rgba(167, 199, 231, 0.4);
}

/* Navigation */
nav ul {
  list-style: none;
  margin: 0;
  padding: 0;
  display: flex;
  gap: 35px;
}

nav ul li {
  position: relative;
}

nav ul li a {
  color: #2C3E50;
  text-decoration: none;
  font-weight: 500;
  font-size: 16px;
  padding: 8px 16px;
  transition: all 0.3s ease;
  border-radius: 20px; /* Sudut bulat untuk nuansa lembut */
  background: rgba(255, 255, 255, 0.2); /* Latar semi-transparan untuk elegan */
}

/* Hover efek */
nav ul li a:hover {
  color: #FFFFFF;
  background: rgba(255, 255, 255, 0.3);
  transform: translateY(-3px);
  box-shadow: 0 4px 12px rgba(167, 199, 231, 0.4);
}

/* Active menu */
nav ul li.active a {
  color: #FFFFFF;
  background: linear-gradient(135deg, #89CFF0, #A7C7E7);
  font-weight: 600;
  box-shadow: 0 2px 8px rgba(137, 207, 240, 0.5);
}

nav ul li.active a::after {
  content: "";
  position: absolute;
  left: 50%;
  bottom: -10px;
  transform: translateX(-50%);
  width: 60%;
  height: 3px;
  background: rgba(255, 255, 255, 0.8);
  border-radius: 2px;
  opacity: 0;
  transition: opacity 0.3s ease;
}

nav ul li.active a:hover::after {
  opacity: 1;
}

/* Responsif untuk layar kecil */
@media (max-width: 768px) {
  header {
    padding: 12px 20px;
    flex-direction: column;
    gap: 15px;
  }

  nav ul {
    gap: 20px;
    flex-wrap: wrap;
    justify-content: center;
  }

  .logo {
    font-size: 24px;
    text-align: center;
  }

  nav ul li a {
    padding: 6px 12px;
    font-size: 14px;
  }
}

</style>
