
@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Event</h1>

    <form action="{{ route('admin.events.update', $event) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Nama Event</label>
        <input type="text" name="name" value="{{ old('name', $event->name) }}" required>

        <label>Deskripsi</label>
        <textarea name="description">{{ old('description', $event->description) }}</textarea>

        <label>Lokasi</label>
        <input type="text" name="location" value="{{ old('location', $event->location) }}" required>

        <label>Tanggal Mulai</label>
        <input type="date" name="start_date" value="{{ old('start_date', $event->start_date->format('Y-m-d')) }}" required>

        <label>Tanggal Selesai</label>
        <input type="date" name="end_date" value="{{ old('end_date', $event->end_date->format('Y-m-d')) }}" required>

        <label>Status</label>
        <select name="status" required>
            @foreach(['draft', 'published', 'completed'] as $status)
                <option value="{{ $status }}" @selected($event->status === $status)>
                    {{ ucfirst($status) }}
                </option>
            @endforeach
        </select>

        <button type="submit">Simpan Perubahan</button>
        <a href="{{ route('admin.events.index') }}">Kembali</a>
    </form>
</div>
@endsection
