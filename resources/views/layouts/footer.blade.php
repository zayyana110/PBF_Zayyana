<footer class="footer">
    <div class="container">
        <div class="footer-content">
            <!-- Logo dan Deskripsi Singkat -->
            <div class="footer-logo">
                <h3>My Personal Website</h3>
                <p>Situs pribadi untuk berbagi pengalaman dan portofolio saya. Terima kasih telah berkunjung!</p>
            </div>

            <!-- Navigasi Footer -->
            <nav class="footer-nav">
                <h4>Navigasi</h4>
                <ul>
                    <li><a href="{{ route('beranda') }}">Beranda</a></li>
                    <li><a href="{{ route('datadiri') }}">Data Diri</a></li>
                    <li><a href="{{ route('aktivitas.index') }}">Aktivitas</a></li>
                    <li><a href="{{ route('kontak') }}">Kontak</a></li>
                </ul>
            </nav>

            <!-- Social Media -->
            <div class="footer-social">
                <h4>Hubungi Saya</h4>
                <ul>
                    <li><a href="https://github.com/yourusername" target="_blank">GitHub</a></li>
                    <li><a href="https://linkedin.com/in/yourusername" target="_blank">LinkedIn</a></li>
                    <li><a href="mailto:your.email@example.com">Email</a></li>
                </ul>
            </div>
        </div>

        <!-- Copyright -->
        <div class="footer-bottom">
            <p>&copy; 2024 My Personal Website. Dibuat dengan ❤️ menggunakan Laravel.</p>
        </div>
    </div>
</footer>
<style>
    /* Footer Styles */
.footer {
    background: linear-gradient(135deg, #89CFF0 0%, #A7C7E7 50%, #B3D9FF 100%);
    color: #2C3E50;
    padding: 50px 0 20px;
    margin-top: 80px; /* Jarak dari konten utama */
    position: relative;
}

.footer::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 1px;
    background: rgba(255, 255, 255, 0.3);
}

.footer-content {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 40px;
    margin-bottom: 40px;
    flex-wrap: wrap;
}

.footer-logo h3 {
    font-size: 24px;
    margin-bottom: 10px;
    color: #FFFFFF; /* Putih untuk kontras dengan gradient */
    text-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}

.footer-logo p {
    color: rgba(255, 255, 255, 0.9);
    font-size: 14px;
    line-height: 1.5;
    max-width: 250px;
}

.footer-nav, .footer-social {
    flex: 1;
    min-width: 200px;
}

.footer-nav h4, .footer-social h4 {
    font-size: 18px;
    margin-bottom: 15px;
    color: #FFFFFF;
    font-weight: 600;
}

.footer-nav ul, .footer-social ul {
    list-style: none;
    padding: 0;
    margin: 0;
}

.footer-nav ul li, .footer-social ul li {
    margin-bottom: 8px;
}

.footer-nav ul li a, .footer-social ul li a {
    color: rgba(255, 255, 255, 0.9);
    text-decoration: none;
    font-size: 14px;
    transition: all 0.3s ease;
    display: inline-block;
    padding: 4px 0;
}

.footer-nav ul li a:hover, .footer-social ul li a:hover {
    color: #FFFFFF;
    transform: translateX(5px);
    text-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
}

.footer-bottom {
    text-align: center;
    padding-top: 20px;
    border-top: 1px solid rgba(255, 255, 255, 0.2);
    color: rgba(255, 255, 255, 0.8);
    font-size: 14px;
}

/* Responsif untuk Layar Kecil */
@media (max-width: 768px) {
    .footer {
        padding: 40px 0 15px;
        margin-top: 60px;
    }

    .footer-content {
        flex-direction: column;
        align-items: center;
        text-align: center;
        gap: 30px;
    }

    .footer-logo {
        max-width: 100%;
    }

    .footer-logo p {
        max-width: none;
    }

    .footer-nav, .footer-social {
        min-width: auto;
    }

    .footer-nav ul, .footer-social ul {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 15px;
    }

    .footer-nav ul li, .footer-social ul li {
        margin-bottom: 0;
    }
}

@media (max-width: 480px) {
    .footer-nav ul, .footer-social ul {
        flex-direction: column;
        gap: 5px;
    }
}

</style>