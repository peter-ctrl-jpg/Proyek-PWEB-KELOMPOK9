
@extends('layouts.app')

@section('content')
<div class="container">
    <h1>{{ $event->name }}</h1>

    <p><strong>Slug:</strong> {{ $event->slug }}</p>
    <p><strong>Deskripsi:</strong> {{ $event->description }}</p>
    <p><strong>Lokasi:</strong> {{ $event->location }}</p>
    <p><strong>Mulai:</strong> {{ $event->start_date->format('d F Y') }}</p>
    <p><strong>Selesai:</strong> {{ $event->end_date->format('d F Y') }}</p>
    <p><strong>Status:</strong> {{ ucfirst($event->status) }}</p>

    <a href="{{ route('admin.events.edit', $event) }}">Edit Event</a>
    <a href="{{ route('admin.events.index') }}">Kembali</a>
</div>
@endsection
