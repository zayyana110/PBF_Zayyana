@extends('layouts.app')

@section('content')
<main class="profile-container">
    <!-- Hero Profil -->
    <section class="profile-hero">
        <div class="container">
            <div class="profile-header">
                <div class="profile-image">
                    <img src="https://i.pinimg.com/736x/b5/6b/68/b56b68f2953963add060227180453bb2.jpg" alt="Foto Profil" class="profile-img">
                </div>
                <div class="profile-info">
                    <h1>Zayyana Maulida</h1>
                    <p class="subtitle">Pengembang Web | Freelancer | Enthusiast Teknologi</p>
                    <p class="bio">Halo! Saya adalah seorang profesional muda yang passionate dalam dunia pengembangan software. Dengan latar belakang di IT, saya suka menciptakan solusi digital yang inovatif dan user-centric. Berbasis di Indonesia, saya siap berkolaborasi untuk proyek menarik.</p>
                    <div class="profile-stats">
                        <span>Usia: 20 Tahun</span>
                        <span>Lokasi: Mojotengah, Wonosobo, Jawa Tengah</span>
                        <span>Email: zayyana1@gmail.com</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pendidikan -->
    <section class="education">
        <div class="container">
            <h2>Pendidikan</h2>
            <div class="timeline">
                <div class="timeline-item">
                    <div class="timeline-date">2020 - 2024</div>
                    <div class="timeline-content">
                        <h3>Sarjana Teknik Informatika</h3>
                        <p>Universitas Indonesia, Depok</p>
                        <p>IPK: 3.8/4.0 | Fokus: Pengembangan Web dan Data Science</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-date">2017 - 2020</div>
                    <div class="timeline-content">
                        <h3>SMA Negeri 1</h3>
                        <p>Jakarta</p>
                        <p>Jurusan IPA | Lulus dengan predikat Cum Laude</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pengalaman Kerja -->
    <section class="experience">
        <div class="container">
            <h2>Pengalaman Kerja</h2>
            <div class="experience-grid">
                <div class="experience-card">
                    <h3>Full-Stack Developer</h3>
                    <p>PT. Tech Startup Indonesia</p>
                    <span class="experience-date">2023 - Sekarang</span>
                    <ul>
                        <li>Mengembangkan aplikasi web menggunakan Laravel dan React.</li>
                        <li>Optimasi performa backend hingga 40% lebih cepat.</li>
                        <li>Kolaborasi dengan tim desain untuk UI/UX yang intuitif.</li>
                    </ul>
                </div>
                <div class="experience-card">
                    <h3>Junior Web Developer</h3>
                    <p>Freelance Projects</p>
                    <span class="experience-date">2021 - 2023</span>
                    <ul>
                        <li>Membuat 10+ situs portofolio untuk klien kecil-menengah.</li>
                        <li>Integrasi API eksternal seperti Payment Gateway.</li>
                        <li>Mengajar workshop dasar coding untuk pemula.</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Skills -->
    <section class="skills">
        <div class="container">
            <h2>Skills & Keahlian</h2>
            <div class="skills-grid">
                <div class="skill-category">
                    <h3>Frontend</h3>
                    <ul>
                        <li>HTML5, CSS3, JavaScript</li>
                        <li>React.js, Vue.js</li>
                        <li>Bootstrap, Tailwind CSS</li>
                    </ul>
                </div>
                <div class="skill-category">
                    <h3>Backend</h3>
                    <ul>
                        <li>PHP (Laravel), Node.js</li>
                        <li>MySQL, MongoDB</li>
                        <li>API Development (RESTful)</li>
                    </ul>
                </div>
                <div class="skill-category">
                    <h3>Lainnya</h3>
                    <ul>
                        <li>Git & Version Control</li>
                        <li>Docker, AWS Basics</li>
                        <li>UI/UX Design (Figma)</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Info Pribadi -->
    <section class="personal">
        <div class="container">
            <h2>Info Pribadi</h2>
            <div class="personal-content">
                <p>Selain coding, saya hobi membaca buku sci-fi, traveling ke tempat-tempat alam, dan bermain gitar. Saya percaya bahwa work-life balance adalah kunci sukses. Jika Anda punya ide kolaborasi, jangan ragu hubungi saya!</p>
                <a href="{{ route('kontak') }}" class="btn-contact-profile">Hubungi Saya</a>
            </div>
        </div>
    </section>
</main>
@endsection

@push('styles')
<style>
    /* General Styles untuk Data Diri (extend dari body sebelumnya) */
.profile-container {
    background: linear-gradient(to bottom, #F8FBFF 0%, #E8F4FD 100%);
    min-height: calc(100vh - 200px); /* Sesuaikan dengan header/footer */
}

/* Hero Profil */
.profile-hero {
    background: linear-gradient(135deg, #A7C7E7 0%, #B3D9FF 50%, #89CFF0 100%);
    color: white;
    padding: 80px 0;
    position: relative;
    overflow: hidden;
}

.profile-hero::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="white" opacity="0.05"/><circle cx="75" cy="75" r="1" fill="white" opacity="0.05"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>') repeat;
    opacity: 0.3;
}

.profile-header {
    display: flex;
    align-items: center;
    gap: 40px;
    flex-wrap: wrap;
    justify-content: center;
    text-align: center;
}

.profile-image {
    flex-shrink: 0;
}

.profile-img {
    width: 200px;
    height: 200px;
    border-radius: 50%;
    border: 5px solid rgba(255, 255, 255, 0.5);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
    transition: all 0.3s ease;
    object-fit: cover;
}

.profile-img:hover {
    transform: scale(1.05);
    box-shadow: 0 12px 35px rgba(137, 207, 240, 0.4);
}

.profile-info h1 {
    font-size: 42px;
    margin-bottom: 10px;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.subtitle {
    font-size: 20px;
    margin-bottom: 15px;
    opacity: 0.9;
}

.bio {
    font-size: 18px;
    margin-bottom: 20px;
    max-width: 600px;
    line-height: 1.6;
    opacity: 0.95;
}

.profile-stats {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
    justify-content: center;
    font-size: 16px;
    opacity: 0.9;
}

.profile-stats span {
    background: rgba(255, 255, 255, 0.2);
    padding: 8px 15px;
    border-radius: 20px;
    transition: background 0.3s ease;
}

.profile-stats span:hover {
    background: rgba(255, 255, 255, 0.3);
}

/* Sections Umum */
.education, .experience, .skills, .personal {
    padding: 80px 0;
}

.education {
    background: white;
}

.experience {
    background: #F8FBFF;
}

.skills {
    background: white;
}

.personal {
    background: #E8F4FD;
}

h2 {
    font-size: 36px;
    text-align: center;
    margin-bottom: 50px;
    color: #34495E;
    position: relative;
}

h2::after {
    content: "";
    display: block;
    width: 60px;
    height: 3px;
    background: linear-gradient(90deg, #89CFF0, #A7C7E7);
    margin: 10px auto;
    border-radius: 2px;
}

/* Timeline Pendidikan */
.timeline {
    max-width: 800px;
    margin: 0 auto;
    position: relative;
}

.timeline::before {
    content: "";
    position: absolute;
    left: 50%;
    top: 0;
    bottom: 0;
    width: 2px;
    background: linear-gradient(to bottom, #A7C7E7, #89CFF0);
    transform: translateX(-50%);
}

.timeline-item {
    display: flex;
    align-items: center;
    margin-bottom: 40px;
    position: relative;
}

.timeline-item:nth-child(even) {
    flex-direction: row-reverse;
}

.timeline-date {
    flex: 0 0 150px;
    text-align: center;
    background: #89CFF0;
    color: white;
    padding: 10px;
    border-radius: 20px;
    font-weight: 600;
    box-shadow: 0 2px 8px rgba(137, 207, 240, 0.3);
}

.timeline-content {
    flex: 1;
    background: white;
    padding: 20px;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(167, 199, 231, 0.2);
    margin: 0 20px;
    transition: all 0.3s ease;
}

.timeline-content:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(137, 207, 240, 0.3);
}

.timeline-content h3 {
    font-size: 24px;
    margin-bottom: 10px;
    color: #2C3E50;
}

.timeline-content p {
    color: #5A6C7D;
    margin-bottom: 5px;
}

/* Pengalaman Kerja */
.experience-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
    gap: 30px;
    max-width: 1000px;
    margin: 0 auto;
}

.experience-card {
    background: white;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 4px 15px rgba(167, 199, 231, 0.2);
    transition: all 0.3s ease;
    border: 1px solid rgba(137, 207, 240, 0.3);
}

.experience-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(167, 199, 231, 0.3);
}

.experience-card h3 {
    font-size: 24px;
    margin-bottom: 10px;
    color: #2C3E50;
}

.experience-card p {
    color: #5A6C7D;
    margin-bottom: 5px;
    font-weight: 500;
}

.experience-date {
    display: block;
    color: #89CFF0;
    font-weight: 600;
    margin-bottom: 15px;
}

.experience-card ul {
    list-style: none;
    padding: 0;
}

.experience-card ul li {
    color: #5A6C7D;
    margin-bottom: 8px;
    padding-left: 20px;
    position: relative;
}

.experience-card ul li::before {
    content: "•";
    color: #89CFF0;
    font-weight: bold;
    position: absolute;
    left: 0;
}

/* Skills */
.skills-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 30px;
    max-width: 900px;
    margin: 0 auto;
}

.skill-category {
    background: linear-gradient(135deg, #A7C7E7, #89CFF0);
    color: white;
    padding: 25px;
    border-radius: 15px;
    text-align: center;
    box-shadow: 0 4px 15px rgba(167, 199, 231, 0.3);
    transition: all 0.3s ease;
}

.skill-category:hover {
    transform: scale(1.02);
    box-shadow: 0 6px 20px rgba(137, 207, 240, 0.4);
}

.skill-category h3 {
    font-size: 22px;
    margin-bottom: 15px;
    color: white;
}

.skill-category ul {
    list-style: none;
    padding: 0;
}

.skill-category ul li {
    background: rgba(255, 255, 255, 0.2);
    margin-bottom: 10px;
    padding: 8px 12px;
    border-radius: 10px;
    transition: background 0.3s ease;
}

.skill-category ul li:hover {
    background: rgba(255, 255, 255, 0.3);
}

/* Info Pribadi */
.personal-content {
    max-width: 800px;
    margin: 0 auto;
    text-align: center;
}

.personal-content p {
    font-size: 18px;
    color: #5A6C7D;
    margin-bottom: 30px;
    line-height: 1.6;
}

.btn-contact-profile {
    display: inline-block;
    padding: 12px 30px;
    background: linear-gradient(135deg, #89CFF0, #A7C7E7);
    color: white;
    text-decoration: none;
    border-radius: 30px;
    font-weight: 600;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(137, 207, 240, 0.3);
}

.btn-contact-profile:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(137, 207, 240, 0.4);
    color: white;
}

/* Responsif */
@media (max-width: 768px) {
    .profile-hero {
        padding: 60px 0;
    }

    .profile-header {
        flex-direction: column;
        gap: 20px;
    }

    .profile-img {
        width: 150px;
        height: 150px;
    }

    .profile-info h1 {
        font-size: 32px;
    }

    .profile-stats {
        justify-content: center;
        gap: 10px;
    }

    .profile-stats span {
        font-size: 14px;
        padding: 6px 12px;
    }

    .timeline {
        padding: 0 20px;
    }

    .timeline::before {
        left: 20px;
    }

    .timeline-item {
        flex-direction: column !important;
        align-items: flex-start;
    }

    .timeline-item:nth-child(even) {
        flex-direction: column !important;
    }

    .timeline-date {
        align-self: center;
        margin-bottom: 10px;
        flex: none;
    }

    .timeline-content {
        margin: 0;
        width: 100%;
    }

    .education, .experience, .skills, .personal {
        padding: 50px 0;
    }

    h2 {
        font-size: 28px;
    }

    .experience-grid {
        grid-template-columns: 1fr;
    }

    .skills-grid {
        grid-template-columns: 1fr;
    }

    .skill-category {
        padding: 20px;
    }
}

@media (max-width: 480px) {

    .experience-card, .timeline-content {
        padding: 20px;
    }    .profile-info h1 {
}
</style>
@endpush        padding: 20px;
    }
</style>
@endpush