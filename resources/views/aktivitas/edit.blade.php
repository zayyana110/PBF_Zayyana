@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2>Edit Aktivitas</h2>
    <form action="{{ route('aktivitas.update', $aktivitas->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Nama Aktivitas</label>
            <input type="text" name="nama_aktivitas" value="{{ $aktivitas->nama_aktivitas }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control" required>{{ $aktivitas->deskripsi }}</textarea>
        </div>
        <div class="mb-3">
            <label>Tanggal</label>
            <input type="date" name="tanggal" value="{{ $aktivitas->tanggal->format('Y-m-d') }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="0" {{ !$aktivitas->status ? 'selected' : '' }}>Belum Selesai</option>
                <option value="1" {{ $aktivitas->status ? 'selected' : '' }}>Selesai</option>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('aktivitas') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
