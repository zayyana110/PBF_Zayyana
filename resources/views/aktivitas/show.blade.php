@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <h2 class="mb-4">Detail Aktivitas</h2>
            
            <div class="card shadow-sm">
                <div class="card-body">
                    <h4 class="card-title mb-3">{{ $aktivitas->nama_aktivitas }}</h4>
                    
                    <div class="mb-3">
                        <strong>Deskripsi:</strong>
                        <p class="mt-2">{{ $aktivitas->deskripsi }}</p>
                    </div>
                    
                    <div class="mb-3">
                        <strong>Tanggal:</strong>
                        <p class="mt-2">{{ $aktivitas->tanggal->format('d-m-Y') }}</p>
                    </div>
                    
                    <div class="mb-3">
                        <strong>Status:</strong>
                        <span class="badge {{ $aktivitas->status ? 'bg-success' : 'bg-warning' }}">
                            {{ $aktivitas->status ? 'Selesai' : 'Belum Selesai' }}
                        </span>
                    </div>
                </div>
            </div>
            
            <div class="mt-4">
                <a href="{{ route('aktivitas') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
                <a href="{{ route('aktivitas.edit', $aktivitas->id) }}" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Edit
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
