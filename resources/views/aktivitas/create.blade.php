@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2>Tambah Aktivitas</h2>
    <form action="{{ route('aktivitas.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Nama Aktivitas</label>
            <input type="text" name="nama_aktivitas" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control" required></textarea>
        </div>
        <div class="mb-3">
            <label>Tanggal</label>
            <input type="date" name="tanggal" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="0">Belum Selesai</option>
                <option value="1">Selesai</option>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('aktivitas.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
