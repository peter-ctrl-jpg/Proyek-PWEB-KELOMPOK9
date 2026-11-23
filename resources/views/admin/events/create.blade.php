
@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Tambah Event</h1>

    <form action="{{ route('admin.events.store') }}" method="POST">
        @csrf

        <label>Nama Event</label>
        <input type="text" name="name" value="{{ old('name') }}" required>

        <label>Deskripsi</label>
        <textarea name="description">{{ old('description') }}</textarea>

        <label>Lokasi</label>
        <input type="text" name="location" value="{{ old('location') }}" required>

        <label>Tanggal Mulai</label>
        <input type="date" name="start_date" value="{{ old('start_date') }}" required>

        <label>Tanggal Selesai</label>
        <input type="date" name="end_date" value="{{ old('end_date') }}" required>

        <label>Status</label>
        <select name="status" required>
            <option value="draft">Draft</option>
            <option value="published">Published</option>
            <option value="completed">Completed</option>
        </select>

        <button type="submit">Simpan Event</button>
        <a href="{{ route('admin.events.index') }}">Kembali</a>
    </form>
</div>
@endsection
