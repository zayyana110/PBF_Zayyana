@extends('layouts.app')

@section('content')
<main class="activities-container">
    <section class="activities-hero">
        <div class="container">
            <h1>Aktivitas & Proyek Saya</h1>
            <p>Di sini saya berbagi pengalaman, proyek, dan pencapaian terbaru saya dalam dunia teknologi. Setiap aktivitas adalah bagian dari perjalanan saya untuk terus belajar dan berkontribusi.</p>
        </div>
    </section>

    <div class="container mt-5 mb-5">
        <h2>Daftar Aktivitas</h2>
        <a href="{{ route('aktivitas.create') }}" class="btn btn-primary mb-3">Tambah Aktivitas</a>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <table class="table table-bordered table-hover">
            <thead class="table-light">
                <tr>
                    <th>Nama Aktivitas</th>
                    <th>Deskripsi</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($aktivitas as $item)
                    <tr>
                        <td>{{ $item->nama_aktivitas }}</td>
                        <td>{{ $item->deskripsi }}</td>
                        <td>{{ $item->tanggal->format('d-m-Y') }}</td>
                        <td>
                            <span class="badge {{ $item->status ? 'bg-success' : 'bg-warning' }}">
                                {{ $item->status ? 'Selesai' : 'Belum Selesai' }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('aktivitas.show', $item->id) }}" class="btn btn-info btn-sm">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('aktivitas.edit', $item->id) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('aktivitas.destroy', $item->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">Tidak ada aktivitas</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</main>
@endsection

@push('styles')
<style>
.activities-container {
    background: linear-gradient(to bottom, #F8FBFF 0%, #E8F4FD 100%);
    min-height: calc(100vh - 200px); /* Sesuaikan dengan header/footer */
}

/* Hero Aktivitas */
.activities-hero {
    background: linear-gradient(135deg, #A7C7E7 0%, #B3D9FF 50%, #89CFF0 100%);
    color: #ffffff ;
    padding: 80px 0;
    text-align: center;
    position: relative;
    overflow: hidden;
}

.activities-hero::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="white" opacity="0.05"/><circle cx="75" cy="75" r="1" fill="white" opacity="0.05"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>') repeat;
    opacity: 0.3;
}

.activities-hero h1 {
    font-size: 42px;
    margin-bottom: 15px;
    text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

.activities-hero p {
    font-size: 18px;
    max-width: 600px;
    margin: 0 auto;
    opacity: 0.95;
    line-height: 1.6;
}

/* Sections Umum */
.projects, .certifications {
    padding: 80px 0;
}

.projects {
    background: white;
}

.certifications {
    background: #F8FBFF;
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

/* Proyek Grid */
.projects-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 30px;
    max-width: 1100px;
    margin: 0 auto;
}

.project-card {
    background: white;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(167, 199, 231, 0.2);
    transition: all 0.3s ease;
    border: 1px solid rgba(137, 207, 240, 0.3);
}

.project-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 35px rgba(167, 199, 231, 0.3);
}

.project-img {
    width: 100%;
    height: 200px;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.project-card:hover .project-img {
    transform: scale(1.05);
}

.project-content {
    padding: 25px;
}

.project-content h3 {
    font-size: 24px;
    margin-bottom: 10px;
    color: #2C3E50;
}

.project-date {
    color: #89CFF0;
    font-weight: 600;
    margin-bottom: 15px;
    font-size: 14px;
}

.project-content p {
    color: #5A6C7D;
    margin-bottom: 20px;
    line-height: 1.5;
}

.project-tags {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-bottom: 20px;
}

.project-tags span {
    background: linear-gradient(135deg, #A7C7E7, #89CFF0);
    color: white;
    padding: 5px 12px;
    border-radius: 15px;
    font-size: 12px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.project-tags span:hover {
    transform: scale(1.05);
    box-shadow: 0 2px 8px rgba(137, 207, 240, 0.4);
}

.project-link {
    display: inline-block;
    color: #89CFF0;
    text-decoration: none;
    font-weight: 600;
    transition: color 0.3s ease;
    border-bottom: 1px solid transparent;
}

.project-link:hover {
    color: #A7C7E7;
    border-bottom-color: #89CFF0;
}

/* Sertifikasi Grid */
.certifications-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 30px;
    max-width: 900px;
    margin: 0 auto;
}

.cert-card {
    background: white;
    padding: 30px;
    border-radius: 15px;
    text-align: center;
    box-shadow: 0 4px 15px rgba(167, 199, 231, 0.2);
    transition: all 0.3s ease;
    border: 1px solid rgba(137, 207, 240, 0.3);
}

.cert-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(167, 199, 231, 0.3);
}

.cert-card h3 {
    font-size: 22px;
    margin-bottom: 10px;
    color: #2C3E50;
}

.cert-date {
    color: #89CFF0;
    font-weight: 600;
    margin-bottom: 15px;
    font-size: 14px;
}

.cert-card p {
    color: #5A6C7D;
    margin-bottom: 20px;
    line-height: 1.5;
}

.cert-link {
    color: #89CFF0;
    text-decoration: none;
    font-weight: 600;
    transition: color 0.3s ease;
    padding: 8px 16px;
    border: 2px solid #89CFF0;
    border-radius: 20px;
    display: inline-block;
}

.cert-link:hover {
    background: #89CFF0;
    color: white;
    transform: scale(1.05);
}

/* Responsif */
@media (max-width: 768px) {
    .activities-hero {
        padding: 60px 0;
    }

    .activities-hero h1 {
        font-size: 32px;
    }

    .activities-hero p {
        font-size: 16px;
    }

    .projects, .certifications {
        padding: 50px 0;
    }

    h2 {
        font-size: 28px;
    }

    .projects-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }

    .project-content {
        padding: 20px;
    }

    .project-img {
        height: 180px;
    }

    .certifications-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }

    .cert-card {
        padding: 20px;
    }
}

@media (max-width: 480px) {
    .activities-hero h1 {
        font-size: 28px;
    }

    .project-tags {
        justify-content: center;
    }

    .project-tags span {
        font-size: 11px;
        padding: 4px 10px;
    }

    .cert-link {
        padding: 6px 12px;
        font-size: 14px;
    }
}
</style>
@endpush