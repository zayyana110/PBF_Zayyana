@extends('layouts.app')

@section('content')
<main class="home-container">
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Selamat Datang di Situs Pribadi Saya</h1>
            <p>Saya adalah seorang pengembang web yang passionate dengan teknologi dan desain kreatif. Mari jelajahi perjalanan saya!</p>
            <a href="{{ route('datadiri') }}" class="btn-explore">Pelajari Lebih Lanjut</a>
        </div>
    </section>

    <!-- About Section -->
    <section class="about">
        <div class="container">
            <h2>Tentang Saya</h2>
            <div class="about-content">
                <p>Saya memiliki pengalaman dalam membangun aplikasi web modern menggunakan Laravel, React, dan tools lainnya. Fokus saya adalah menciptakan solusi yang user-friendly dan efisien.</p>
                <ul class="skills-list">
                    <li>Web Development</li>
                    <li>UI/UX Design</li>
                    <li>Backend Engineering</li>
                    <li>Project Management</li>
                </ul>
            </div>
        </div>
    </section>

    <!-- Highlights Section -->
    <section class="highlights">
        <div class="container">
            <h2>Aktivitas Terbaru</h2>
            <div class="highlights-grid">
                <div class="highlight-card">
                    <h3>Proyek Portofolio</h3>
                    <p>Membangun situs e-commerce dengan fitur lengkap.</p>
                    <a href="{{ route('aktivitas.index') }}">Lihat Detail</a>
                </div>
                <div class="highlight-card">
                    <h3>Workshop Coding</h3>
                    <p>Berbagi pengetahuan di komunitas developer lokal.</p>
                    <a href="{{ route('aktivitas.index') }}">Lihat Detail</a>
                </div>
                <div class="highlight-card">
                    <h3>Sertifikasi</h3>
                    <p>Mendapatkan sertifikat AWS Developer Associate.</p>
                    <a href="{{ route('datadiri') }}">Lihat Detail</a>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection

@push('styles')
<style>
    /* General Styles untuk Beranda */
body {
    margin: 0;
    padding: 0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    line-height: 1.6;
    color: #2C3E50;
    background: linear-gradient(to bottom, #F8FBFF 0%, #E8F4FD 100%); /* Latar baby blue lembut */
}

.home-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

/* Hero Section */
.hero {
    background: linear-gradient(135deg, #A7C7E7 0%, #B3D9FF 50%, #89CFF0 100%);
    color: #ffffff ;
    padding: 100px;
    text-align: center;
    position: relative;
    overflow: hidden;
}

.hero::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="white" opacity="0.1"/><circle cx="75" cy="75" r="1" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>') repeat;
    opacity: 0.5;
}

.hero-content h1 {
    font-size: 48px;
    margin-bottom: 20px;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    animation: fadeInUp 1s ease;
}

.hero-content p {
    font-size: 20px;
    margin-bottom: 30px;
    max-width: 600px;
    margin-left: auto;
    margin-right: auto;
    animation: fadeInUp 1s ease 0.2s both;
}

.btn-explore {
    display: inline-block;
    padding: 12px 30px;
    background: rgba(19, 149, 214, 0.2);
    color: #ffffff;
    text-decoration: none;
    border-radius: 30px;
    font-weight: 600;
    transition: all 0.3s ease;
    border: 2px solid rgba(78, 193, 255, 0.47);
    animation: fadeInUp 1s ease 0.4s both;
}

.btn-explore:hover {
    background: rgba(122, 204, 223, 0.3);
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(223, 239, 255, 0.4);
    border-color: rgba(255, 255, 255, 0.5);
}

/* About Section */
.about {
    padding: 80px 0;
    background: white;
}

.container {
    max-width: 800px;
    margin: 0 auto;
    text-align: center;
}

.about h2 {
    font-size: 36px;
    margin-bottom: 40px;
    color: #34495E;
}

.about-content p {
    font-size: 18px;
    margin-bottom: 30px;
    color: #5A6C7D;
}

.skills-list {
    list-style: none;
    padding: 0;
    display: flex;
    justify-content: center;
    gap: 20px;
    flex-wrap: wrap;
}

.skills-list li {
    background: linear-gradient(135deg, #A7C7E7, #89CFF0);
    color: white;
    padding: 10px 20px;
    border-radius: 25px;
    font-weight: 500;
    transition: all 0.3s ease;
    box-shadow: 0 2px 8px rgba(167, 199, 231, 0.3);
}

.skills-list li:hover {
    transform: scale(1.05);
    box-shadow: 0 4px 15px rgba(137, 207, 240, 0.4);
}

/* Highlights Section */
.highlights {
    padding: 80px 0;
    background: #F8FBFF;
}

.highlights h2 {
    font-size: 36px;
    text-align: center;
    margin-bottom: 50px;
    color: #34495E;
}

.highlights-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 30px;
}

.highlight-card {
    background: white;
    padding: 30px;
    border-radius: 15px;
    text-align: center;
    box-shadow: 0 4px 15px rgba(167, 199, 231, 0.2);
    transition: all 0.3s ease;
    border: 1px solid rgba(137, 207, 240, 0.3);
}

.highlight-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(167, 199, 231, 0.3);
}

.highlight-card h3 {
    font-size: 24px;
    margin-bottom: 15px;
    color: #2C3E50;
}

.highlight-card p {
    color: #5A6C7D;
    margin-bottom: 20px;
}

.highlight-card a {
    color: #89CFF0;
    text-decoration: none;
    font-weight: 600;
    transition: color 0.3s ease;
}

.highlight-card a:hover {
    color: #A7C7E7;
}

/* Animations */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Responsif */
@media (max-width: 768px) {
    .hero {
        padding: 60px 0;
    }

    .hero-content h1 {
        font-size: 32px;
    }

    .hero-content p {
        font-size: 16px;
    }

    .about, .highlights {
        padding: 50px 0;
    }

    .about h2, .highlights h2 {
        font-size: 28px;
    }

    .skills-list {
        gap: 15px;
    }

    .skills-list li {
        padding: 8px 16px;
        font-size: 14px;
    }

    .highlights-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }

    .highlight-card {
        padding: 20px;
    }
}
</style>
@endpush