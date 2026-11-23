
@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Manajemen Event</h1>

    <a href="{{ route('admin.events.create') }}">
        Tambah Event
    </a>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <table>
        <thead>
            <tr>
                <th>Nama Event</th>
                <th>Lokasi</th>
                <th>Tanggal Mulai</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($events as $event)
                <tr>
                    <td>{{ $event->name }}</td>
                    <td>{{ $event->location }}</td>
                    <td>{{ $event->start_date->format('d-m-Y') }}</td>
                    <td>{{ ucfirst($event->status) }}</td>
                    <td>
                        <a href="{{ route('admin.events.show', $event) }}">
                            Detail
                        </a>

                        <a href="{{ route('admin.events.edit', $event) }}">
                            Edit
                        </a>

                        <form action="{{ route('admin.events.destroy', $event) }}"
                              method="POST">
                            @csrf
                            @method('DELETE')

                            <button type="submit">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Belum ada event.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $events->links() }}
</div>
@endsection
