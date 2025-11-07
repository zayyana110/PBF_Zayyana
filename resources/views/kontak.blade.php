@extends('layouts.app')

@section('content')
<div class="contact-container">
    <section class="contact-hero">
        <h1>Hubungi Saya</h1>
        <p>Jangan ragu untuk menghubungi saya melalui form di bawah ini. Pesanmu akan langsung terkirim ke WhatsApp saya 📱</p>
    </section>

    <section class="contact-form">
        <h2>Kirim Pesan</h2>
        <div class="form-container">
            <form action="{{ route('kirim') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama" placeholder="Masukkan nama Anda" required>
                </div>

                <div class="form-group">
                    <label for="email">Alamat Email</label>
                    <input type="email" id="email" name="email" placeholder="Masukkan email Anda" required>
                </div>

                <div class="form-group">
                    <label for="no_hp">Nomor HP / WhatsApp</label>
                    <input type="text" id="no_hp" name="no_hp" placeholder="Contoh: 6281234567890" required>
                </div>

                <div class="form-group">
                    <label for="pesan">Pesan</label>
                    <textarea id="pesan" name="pesan" rows="5" placeholder="Tulis pesan Anda..." required></textarea>
                </div>

                <button type="submit" class="submit-btn">Kirim ke WhatsApp</button>
            </form>
        </div>
    </section>
</div>
@endsection

@push('styles')
<style>
    /* General Styles untuk Kontak (extend dari body sebelumnya) */
    .contact-container {
        background: linear-gradient(to bottom, #F8FBFF 0%, #E8F4FD 100%);
        min-height: calc(100vh - 200px); /* Sesuaikan dengan header/footer */
    }

    /* Hero Kontak */
    .contact-hero {
        background: linear-gradient(135deg, #A7C7E7 0%, #B3D9FF 50%, #89CFF0 100%);
        color: white;
        padding: 80px 0;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .contact-hero::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="white" opacity="0.05"/><circle cx="75" cy="75" r="1" fill="white" opacity="0.05"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>') repeat;
        opacity: 0.3;
    }

    .contact-hero h1 {
        font-size: 42px;
        margin-bottom: 15px;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .contact-hero p {
        font-size: 18px;
        max-width: 600px;
        margin: 0 auto;
        opacity: 0.95;
        line-height: 1.6;
    }

    /* Info Kontak */
    .contact-info {
        padding: 80px 0;
        background: white;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 30px;
        max-width: 900px;
        margin: 0 auto;
    }

    .info-item {
        text-align: center;
        padding: 30px 20px;
        background: #F8FBFF;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(167, 199, 231, 0.2);
        transition: all 0.3s ease;
        border: 1px solid rgba(137, 207, 240, 0.3);
    }

    .info-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(167, 199, 231, 0.3);
    }

    .info-item h3 {
        font-size: 22px;
        margin-bottom: 10px;
        color: #2C3E50;
    }

    .info-item p {
        font-size: 18px;
        color: #5A6C7D;
        margin-bottom: 15px;
        font-weight: 500;
    }

    .info-link {
        display: inline-block;
        color: #89CFF0;
        text-decoration: none;
        font-weight: 600;
        padding: 8px 16px;
        border: 2px solid #89CFF0;
        border-radius: 20px;
        transition: all 0.3s ease;
    }

    .info-link:hover {
        background: #89CFF0;
        color: white;
        transform: scale(1.05);
    }

    .social-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .social-list li {
        margin-bottom: 10px;
    }

    .social-list a {
        color: #5A6C7D;
        text-decoration: none;
        font-size: 16px;
        transition: color 0.3s ease;
        display: block;
        padding: 5px 0;
    }

    .social-list a:hover {
        color: #89CFF0;
        transform: translateX(5px);
    }

    /* Form Kontak */
    .contact-form {
        padding: 80px 0;
        background: #F8FBFF;
    }

    .contact-form h2 {
        font-size: 36px;
        text-align: center;
        margin-bottom: 50px;
        color: #34495E;
        position: relative;
    }

    .contact-form h2::after {
        content: "";
        display: block;
        width: 60px;
        height: 3px;
        background: linear-gradient(90deg, #89CFF0, #A7C7E7);
        margin: 10px auto;
        border-radius: 2px;
    }

    .form-container {
        max-width: 600px;
        margin: 0 auto;
        background: white;
        padding: 40px;
        border-radius: 15px;
        box-shadow: 0 4px 20px rgba(167, 199, 231, 0.2);
        border: 1px solid rgba(137, 207, 240, 0.3);
    }

    .form-group {
        margin-bottom: 25px;
    }

    .form-group label {
        display: block;
        font-weight: 600;
        color: #2C3E50;
        margin-bottom: 8px;
        font-size: 16px;
    }

    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid #E8F4FD;
        border-radius: 10px;
        font-size: 16px;
        transition: all 0.3s ease;
        background: #F8FBFF;
        color: #2C3E50;
        box-sizing: border-box;
    }

    .form-group input:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #89CFF0;
        box-shadow: 0 0 0 3px rgba(137, 207, 240, 0.2);
        background: white;
    }

    .form-group textarea {
        resize: vertical;
        font-family: inherit;
    }

    .submit-btn {
        width: 100%;
        padding: 15px;
        background: linear-gradient(135deg, #89CFF0, #A7C7E7);
        color: white;
        border: none;
        border-radius: 10px;
        font-size: 18px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(137, 207, 240, 0.3);
    }

    .submit-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(137, 207, 240, 0.4);
    }

    .submit-btn:active {
        transform: translateY(0);
    }

    /* Responsif */
    @media (max-width: 768px) {
        .contact-hero {
            padding: 60px 0;
        }

        .contact-hero h1 {
            font-size: 32px;
        }

        .contact-hero p {
            font-size: 16px;
        }

        .contact-info, .contact-form {
            padding: 50px 0;
        }

        .info-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .info-item {
            padding: 20px;
        }

        .form-container {
            padding: 25px;
            margin: 0 10px;
        }

        .form-group input,
        .form-group textarea {
            padding: 10px 12px;
            font-size: 16px; /* Prevent zoom on iOS */
        }

        .contact-form h2 {
            font-size: 28px;
        }

        .social-list a {
            font-size: 14px;
        }
    }

    @media (max-width: 480px) {
        .contact-hero h1 {
            font-size: 28px;
        }

        .info-item h3 {
            font-size: 20px;
        }

        .info-item p {
            font-size: 16px;
        }

        .submit-btn {
            padding: 12px;
            font-size: 16px;
        }
    }
</style>
@endpush