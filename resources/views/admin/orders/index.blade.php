@extends('layouts.admin')

@section('title', 'Verifikasi Pembayaran')
@section('header', 'Manajemen & Verifikasi Pesanan')

@section('content')
<div x-data="{ proofModal: false, proofUrl: '', rejectModal: false, rejectAction: '', rejectCode: '' }">
    <!-- Filter Bar & Export Button -->
    <div class="bg-white p-4 rounded-xl shadow-sm border border-slate-200 mb-6 flex flex-wrap items-center justify-between gap-4">
        <form method="GET" action="{{ route('admin.orders.index') }}" class="flex flex-wrap items-center gap-3">
            <select name="status" onchange="this.form.submit()" class="border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-indigo-500 focus:border-indigo-500">
                <option value="all" {{ $status === 'all' ? 'selected' : '' }}>Semua Status</option>
                <option value="waiting_verification" {{ $status === 'waiting_verification' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                <option value="verified" {{ $status === 'verified' ? 'selected' : '' }}>Verified</option>
                <option value="pending_payment" {{ $status === 'pending_payment' ? 'selected' : '' }}>Pending Payment</option>
                <option value="rejected" {{ $status === 'rejected' ? 'selected' : '' }}>Rejected</option>
            </select>

            <input type="text" name="search" value="{{ $search }}" placeholder="Cari kode order / nama..."
                   class="border border-slate-300 rounded-lg px-3 py-2 text-sm w-60 focus:ring-indigo-500 focus:border-indigo-500">

            <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white px-4 py-2 rounded-lg text-sm font-medium">
                Cari
            </button>
        </form>

        <a href="{{ route('admin.orders.export', ['status' => $status]) }}"
           class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition">
            Export Excel ({{ strtoupper($status) }})
        </a>
    </div>

    <!-- Orders Table -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-x-auto">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 uppercase text-xs">
                    <th class="py-3.5 px-4">Kode Order</th>
                    <th class="py-3.5 px-4">Pembeli</th>
                    <th class="py-3.5 px-4">Tiket</th>
                    <th class="py-3.5 px-4">Total Transfer</th>
                    <th class="py-3.5 px-4">Bukti Bayar</th>
                    <th class="py-3.5 px-4">Status</th>
                    <th class="py-3.5 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($orders as $order)
                <tr class="hover:bg-slate-50">
                    <td class="py-3.5 px-4 font-mono font-semibold text-slate-900">{{ $order->order_code }}</td>
                    <td class="py-3.5 px-4">
                        <div class="font-medium text-slate-900">{{ $order->user->name ?? '-' }}</div>
                        <div class="text-xs text-slate-500">{{ $order->user->email ?? '-' }}</div>
                    </td>
                    <td class="py-3.5 px-4">
                        <div class="font-medium">{{ $order->ticketTier->festivalDay->title ?? ('Day ' . ($order->ticketTier->day_number ?? '-')) }}</div>
                        <div class="text-xs text-slate-500">{{ $order->ticketTier->zone_name ?? '-' }} &times; {{ $order->quantity }}</div>
                    </td>
                    <td class="py-3.5 px-4 font-semibold">
                        Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                        <span class="block text-xs font-normal text-slate-400">Kode unik: {{ $order->unique_code }}</span>
                    </td>
                    <td class="py-3.5 px-4">
                        @if($order->payment_proof)
                            <button type="button"
                                    @click="proofUrl = '{{ asset('storage/' . $order->payment_proof) }}'; proofModal = true"
                                    class="text-indigo-600 hover:underline font-medium text-xs">
                                Lihat Bukti
                            </button>
                        @else
                            <span class="text-slate-400 text-xs">Belum upload</span>
                        @endif
                    </td>
                    <td class="py-3.5 px-4">
                        @php
                            $badge = match($order->status) {
                                'verified' => 'bg-emerald-100 text-emerald-800',
                                'waiting_verification' => 'bg-amber-100 text-amber-800',
                                'rejected' => 'bg-rose-100 text-rose-800',
                                default => 'bg-slate-100 text-slate-700',
                            };
                        @endphp
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $badge }}">
                            {{ str_replace('_', ' ', strtoupper($order->status)) }}
                        </span>
                        @if($order->admin_note)
                            <p class="text-xs text-rose-600 mt-1">Catatan: {{ $order->admin_note }}</p>
                        @endif
                    </td>
                    <td class="py-3.5 px-4 text-right space-x-2 whitespace-nowrap">
                        @if($order->status !== 'verified')
                            <form action="{{ route('admin.orders.approve', $order) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Verifikasi pembayaran untuk {{ $order->order_code }}?')">
                                @csrf
                                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-3 py-1.5 rounded-lg text-xs font-medium">
                                    Approve
                                </button>
                            </form>
                        @endif

                        @if($order->status !== 'rejected')
                            <button type="button"
                                    @click="rejectAction = '{{ route('admin.orders.reject', $order) }}'; rejectCode = '{{ $order->order_code }}'; rejectModal = true"
                                    class="bg-rose-600 hover:bg-rose-700 text-white px-3 py-1.5 rounded-lg text-xs font-medium">
                                Reject
                            </button>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="py-8 text-center text-slate-400">Belum ada data pesanan.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $orders->links() }}
    </div>

    <!-- Modal Preview Bukti Transfer -->
    <div x-show="proofModal" style="display: none;" class="fixed inset-0 bg-black/60 flex items-center justify-center z-50 p-4">
        <div @click.away="proofModal = false" class="bg-white rounded-xl max-w-lg w-full p-4 shadow-xl">
            <div class="flex justify-between items-center mb-3">
                <h4 class="font-semibold text-slate-800">Bukti Transfer Pembeli</h4>
                <button @click="proofModal = false" class="text-slate-400 hover:text-slate-700 text-lg">&times;</button>
            </div>
            <img :src="proofUrl" alt="Bukti Transfer" class="w-full max-h-[70vh] object-contain rounded-lg border">
        </div>
    </div>

    <!-- Modal Tolak Pesanan -->
    <div x-show="rejectModal" style="display: none;" class="fixed inset-0 bg-black/60 flex items-center justify-center z-50 p-4">
        <div @click.away="rejectModal = false" class="bg-white rounded-xl max-w-md w-full p-6 shadow-xl">
            <h4 class="font-semibold text-slate-800 mb-1">Tolak Pesanan <span x-text="rejectCode" class="font-mono text-rose-600"></span></h4>
            <p class="text-xs text-slate-500 mb-4">Masukkan alasan penolakan agar pembeli dapat memperbaikinya.</p>
            <form :action="rejectAction" method="POST">
                @csrf
                <textarea name="admin_note" rows="3" required placeholder="Contoh: Nominal transfer tidak sesuai kode unik / bukti buram"
                          class="w-full border border-slate-300 rounded-lg p-3 text-sm mb-4 focus:ring-rose-500 focus:border-rose-500"></textarea>
                <div class="flex justify-end gap-2">
                    <button type="button" @click="rejectModal = false" class="px-4 py-2 text-sm text-slate-600 hover:bg-slate-100 rounded-lg">Batal</button>
                    <button type="submit" class="px-4 py-2 text-sm bg-rose-600 hover:bg-rose-700 text-white rounded-lg font-medium">Tolak Pesanan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection