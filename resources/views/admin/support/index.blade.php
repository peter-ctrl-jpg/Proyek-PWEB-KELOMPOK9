@extends('layouts.admin')

@section('title', 'Bantuan & Kontak')
@section('header', 'Kotak Masuk Bantuan & Pertanyaan Pengunjung')

@section('content')
<div class="space-y-4">
    @forelse($tickets as $ticket)
        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
            <div class="flex flex-wrap items-start justify-between gap-2 mb-3">
                <div>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $ticket->status === 'resolved' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                        {{ strtoupper($ticket->status) }}
                    </span>
                    <h3 class="text-base font-bold text-slate-900 mt-1.5">{{ $ticket->subject }}</h3>
                    <p class="text-xs text-slate-500">Dari: <span class="font-medium text-slate-700">{{ $ticket->name }}</span> ({{ $ticket->email }}) &bull; {{ $ticket->created_at->diffForHumans() }}</p>
                </div>
            </div>

            <div class="bg-slate-50 p-4 rounded-lg text-sm text-slate-700 border border-slate-100 mb-4">
                {{ $ticket->message }}
            </div>

            @if($ticket->admin_reply)
                <div class="bg-indigo-50 p-4 rounded-lg text-sm text-indigo-900 border border-indigo-100">
                    <p class="text-xs font-bold uppercase text-indigo-500 mb-1">Balasan Admin:</p>
                    {{ $ticket->admin_reply }}
                </div>
            @else
                <form action="{{ route('admin.support.reply', $ticket) }}" method="POST" class="flex flex-col sm:flex-row gap-3">
                    @csrf
                    <input type="text" name="admin_reply" required placeholder="Tulis balasan untuk pengunjung..."
                           class="flex-1 border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-indigo-500 focus:border-indigo-500">
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
                        Kirim Balasan & Selesaikan
                    </button>
                </form>
            @endif
        </div>
    @empty
        <div class="bg-white p-8 rounded-xl shadow-sm border border-slate-200 text-center text-slate-400 text-sm">
            Belum ada pesan bantuan yang masuk.
        </div>
    @endforelse

    <div class="mt-4">
        {{ $tickets->links() }}
    </div>
</div>
@endsection