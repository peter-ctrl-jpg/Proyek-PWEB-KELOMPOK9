@extends('layouts.festival')
@section('title', 'Dasbor Saya · AFTERGLOW')
@section('content')
<style>
.ag-tiers{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:.5rem}
.ag-tier{position:relative;display:block;cursor:pointer}
.ag-tier input{position:absolute;inset:0;width:100%;height:100%;margin:0;opacity:0;cursor:pointer}
.ag-tier-body{display:block;height:100%;border:2px solid rgba(255,255,255,.15);background:rgba(255,255,255,.05);border-radius:.85rem;padding:.75rem .5rem;text-align:center;transition:all .15s}
.ag-tier:hover .ag-tier-body{border-color:rgba(255,255,255,.45)}
.ag-tier input:checked + .ag-tier-body{background:#dcff69;border-color:#dcff69;color:#20211e;box-shadow:0 0 0 4px rgba(220,255,105,.3);transform:translateY(-2px)}
.ag-tier input:focus-visible + .ag-tier-body{outline:2px solid #fff;outline-offset:2px}
.ag-tier input:disabled + .ag-tier-body{opacity:.35;cursor:not-allowed}
.ag-tier input:disabled{cursor:not-allowed}
.ag-zone{display:block;font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em}
.ag-price{display:block;margin-top:.3rem;font-size:.85rem;font-weight:700}
.ag-stock{display:block;margin-top:.3rem;font-size:.65rem;opacity:.7}
.ag-check{display:none;margin-top:.35rem;font-size:.65rem;font-weight:800}
.ag-tier input:checked + .ag-tier-body .ag-check{display:block}
.ag-summary{border:1px dashed rgba(220,255,105,.6);background:rgba(220,255,105,.08);border-radius:1rem;padding:1rem}
.ag-sum-label{font-size:.65rem;font-weight:700;text-transform:uppercase;letter-spacing:.14em;color:#dcff69}
.ag-sum-total{margin-top:.35rem;font-size:1.6rem;font-weight:700;line-height:1.1}
.ag-sum-detail{margin-top:.35rem;font-size:.78rem;color:rgba(255,255,255,.8)}
.ag-sum-note{margin-top:.5rem;font-size:.68rem;line-height:1.5;color:rgba(255,255,255,.55)}
.ag-file{position:relative;display:flex;align-items:center;gap:.75rem;border:2px dashed #e65b43;background:#fff4f1;border-radius:1rem;padding:.8rem 1rem;cursor:pointer;transition:all .15s}
.ag-file:hover,.ag-file:focus-within{background:#ffe7e1}
.ag-file input{position:absolute;inset:0;width:100%;height:100%;opacity:0;cursor:pointer}
.ag-file-btn{flex:none;background:#20211e;color:#fff;border-radius:999px;padding:.5rem 1rem;font-size:.75rem;font-weight:700}
.ag-file-name{min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;font-size:.75rem;color:#77756f}
.ag-file.has-file{border-style:solid;border-color:#4d7a12;background:#eaffbb}
.ag-file.has-file .ag-file-name{color:#33520a;font-weight:700}
</style>
@php
    $tierData = [];
    $firstAvailableId = null;
    foreach ($tiers as $tierItem) {
        $tierData[] = [
            'id' => $tierItem->id,
            'zone' => $tierItem->zone_name,
            'price' => (int) $tierItem->price,
            'day' => $tierItem->festivalDay->day_number,
        ];
        if ($firstAvailableId === null && $tierItem->quota > $tierItem->sold_count) {
            $firstAvailableId = $tierItem->id;
        }
    }
    $selectedTierId = (int) old('ticket_tier_id', $firstAvailableId);
@endphp
<div class="min-h-screen">
    <header class="border-b border-black/5 bg-white"><nav class="mx-auto flex max-w-7xl items-center justify-between px-6 py-5 lg:px-10">
        <a href="{{ route('home') }}" class="display text-xl font-bold">afterglow<span class="text-[#ff5c43]">.</span></a>
        <div class="flex items-center gap-4 text-sm"><span class="hidden text-[#77756f] sm:inline">Halo, {{ auth()->user()->name }}</span><a href="{{ route('home') }}" class="text-[#77756f] hover:text-black">Info Festival</a><form method="POST" action="{{ route('logout') }}">@csrf<button class="font-semibold">Keluar</button></form></div>
    </nav></header>
    <main class="mx-auto max-w-7xl px-6 py-10 lg:px-10 lg:py-14">
        @if(session('success'))<div role="status" class="mb-6 rounded-2xl bg-[#eaffbb] p-4 text-sm">{{ session('success') }}</div>@endif
        @if($errors->any())<div role="alert" class="mb-6 rounded-2xl bg-red-50 p-4 text-sm text-red-700">{{ $errors->first() }}</div>@endif
        <div class="mb-10 flex flex-col justify-between gap-5 sm:flex-row sm:items-end"><div><p class="mb-2 text-xs font-bold uppercase tracking-[.2em] text-[#e65b43]">AFTERGLOW · 29–31 Desember 2026</p><h1 class="display text-4xl font-semibold sm:text-5xl">Tiket untuk momen istimewa.</h1><p class="mt-3 text-sm text-[#77756f]">{{ config('festival.event.venue') }}, {{ config('festival.event.city') }}</p></div><a href="{{ route('home') }}#tickets" class="rounded-full bg-[#20211e] px-5 py-3 text-center text-sm font-bold text-white">Lihat pilihan tiket ↗</a></div>
        <div class="grid gap-8 lg:grid-cols-[.85fr_1.15fr]">
            <section class="h-fit rounded-3xl bg-[#20211e] p-6 text-white sm:p-8">
                <p class="text-xs font-bold uppercase tracking-[.18em] text-[#dcff69]">Pemesanan tiket</p><h2 class="display mt-3 text-3xl font-semibold">Pilih harimu.</h2><p class="mt-2 text-sm leading-6 text-white/60">Pesanan ditahan selama 24 jam. Selesaikan pembayaran dan unggah bukti sebelum batas waktu.</p>
                <form id="order-form" method="POST" action="{{ route('orders.store') }}" class="mt-7 grid gap-4">@csrf
                    <fieldset class="grid gap-4">
                        <legend class="mb-1 text-xs font-bold text-white/75">1. Pilih hari & zona tiket</legend>
                        @foreach($tiers->groupBy('festival_day_id') as $dayTiers)
                            <div>
                                <p class="mb-2 text-sm font-bold">Day {{ $dayTiers->first()->festivalDay->day_number }} <span class="font-normal text-white/60">· {{ $dayTiers->first()->festivalDay->event_date->locale('id')->translatedFormat('l, j F Y') }}</span></p>
                                <div class="ag-tiers">
                                    @foreach($dayTiers as $tier)
                                        @php
                                            $remaining = max(0, $tier->quota - $tier->sold_count);
                                            $isSelected = $selectedTierId === $tier->id;
                                            $isSoldOut = $remaining === 0;
                                        @endphp
                                        <label class="ag-tier">
                                            <input type="radio" name="ticket_tier_id" value="{{ $tier->id }}" required @checked($isSelected) @disabled($isSoldOut)>
                                            <span class="ag-tier-body">
                                                <span class="ag-zone">{{ $tier->zone_name }}</span>
                                                <span class="ag-price">Rp{{ number_format($tier->price, 0, ',', '.') }}</span>
                                                <span class="ag-stock">{{ $isSoldOut ? 'Habis' : $remaining.' tersedia' }}</span>
                                                <span class="ag-check">✓ Dipilih</span>
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </fieldset>
                    <label class="grid gap-2 text-xs font-bold text-white/75">Jumlah<select name="quantity" required class="rounded-xl border-white/10 bg-white/10 px-4 py-3 text-sm text-white">@for($quantity = 1; $quantity <= 6; $quantity++)<option class="text-black" value="{{ $quantity }}">{{ $quantity }} tiket</option>@endfor</select></label>
                    <label class="flex items-start gap-3 rounded-xl border border-white/10 bg-white/5 p-4 text-sm"><input type="checkbox" name="day_pass" value="1" class="mt-1 rounded border-white/30 text-[#dcff69] focus:ring-[#dcff69]"><span><strong>Jadikan Pass 3 Hari</strong><span class="mt-1 block text-xs font-normal leading-5 text-white/60">Zona yang sama untuk 29, 30, dan 31 Desember. Tarif merupakan jumlah harga tiket zona tersebut untuk ketiga hari.</span></span></label>
                    <div class="ag-summary" aria-live="polite">
                        <p class="ag-sum-label">Perkiraan total pembayaran</p>
                        <p class="ag-sum-total" id="sum-total">Rp0</p>
                        <p class="ag-sum-detail" id="sum-detail">Pilih tiket terlebih dahulu.</p>
                        <p class="ag-sum-note">Belum termasuk kode unik 3 digit (100–999) yang ditambahkan saat pesanan dibuat. Nominal pasti yang harus ditransfer akan tampil di &ldquo;Pesanan Saya&rdquo;.</p>
                    </div>
                    <button class="mt-1 rounded-full bg-[#dcff69] px-5 py-3.5 text-sm font-bold text-[#20211e]">Buat Pesanan ↗</button>
                </form>
                <div class="mt-7 border-t border-white/10 pt-5">
                    <p class="text-xs font-bold uppercase tracking-wider text-white/55">Pembayaran resmi · {{ config('festival.payment.provider') }}</p><p class="mt-3 text-sm text-white/70">Kirim pembayaran ke nomor:</p>
                    <div class="mt-2 flex items-center justify-between gap-3 rounded-xl bg-white/10 p-3"><div><p class="font-mono text-lg font-bold tracking-wide" id="gopay-number">{{ config('festival.payment.number') }}</p><p class="mt-1 text-xs text-white/60">a.n. {{ config('festival.payment.account_name') }}</p></div><button type="button" class="rounded-full bg-[#dcff69] px-3 py-2 text-xs font-bold text-[#20211e]" onclick="navigator.clipboard.writeText(document.getElementById('gopay-number').textContent.trim()).then(() => { this.textContent = 'Tersalin'; setTimeout(() => this.textContent = 'Salin', 1800); })">Salin</button></div>
                    <ol class="mt-4 list-inside list-decimal space-y-2 text-xs leading-5 text-white/65"><li>Pilih tiket dan selesaikan pemesanan.</li><li>Bayar sesuai nominal, termasuk kode pembayaran unik.</li><li>Unggah bukti pembayaran melalui halaman pesanan.</li><li>Tunggu verifikasi dari tim AFTERGLOW.</li></ol>
                </div>
            </section>
            <section>
                <div class="mb-4 flex items-baseline justify-between"><h2 class="display text-2xl font-semibold">Pesanan Saya</h2><span class="text-xs text-[#77756f]">{{ $orders->count() }} pesanan</span></div>
                <div class="space-y-4">
                    @forelse($orders as $order)
                        @php($statusLabel = ['pending' => 'Menunggu Pembayaran', 'waiting_verification' => 'Menunggu Verifikasi', 'verified' => 'Terverifikasi', 'rejected' => 'Ditolak', 'cancelled' => 'Kedaluwarsa'][$order->status] ?? ucfirst($order->status))
                        <article class="rounded-3xl border border-black/5 bg-white p-5 sm:p-6">
                            <div class="flex flex-wrap items-start justify-between gap-3"><div><p class="font-bold">{{ $order->day_pass ? 'Pass 3 Hari' : $order->ticketTier->festivalDay->title }} · {{ $order->ticketTier->zone_name }}</p><p class="mt-1 text-xs text-[#77756f]">{{ $order->order_code }} · {{ $order->quantity }} tiket</p></div><span class="rounded-full px-3 py-1 text-xs font-bold {{ $order->status === 'verified' ? 'bg-[#eaffbb] text-[#33520a]' : ($order->status === 'rejected' ? 'bg-red-50 text-red-700' : 'bg-[#f3f2ed] text-[#77756f]') }}">{{ $statusLabel }}</span></div>
                            <div class="mt-5 flex flex-wrap items-end justify-between gap-4 border-t border-black/5 pt-4">
                                <div><p class="text-[10px] font-bold uppercase tracking-wider text-[#99968d]">Total pembayaran</p><p class="display mt-1 text-2xl font-semibold">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</p><p class="mt-1 text-xs text-[#77756f]">Termasuk kode unik Rp{{ number_format($order->unique_code, 0, ',', '.') }} @if($order->status === 'pending')· <span data-countdown="{{ $order->expires_at?->timestamp }}">{{ $order->expires_at?->diffForHumans() }}</span>@endif</p></div>
                                @if($order->status === 'verified')
                                    <a href="{{ route('orders.download', $order) }}" class="rounded-full bg-[#20211e] px-4 py-2.5 text-xs font-bold text-white">Unduh e-tiket PDF ↓</a>
                                @elseif(in_array($order->status, ['pending', 'rejected'], true))
                                    <form method="POST" action="{{ route('orders.proof', $order) }}" enctype="multipart/form-data" class="grid w-full gap-2 sm:max-w-xs">@csrf
                                        <p class="text-[10px] font-bold uppercase tracking-wider text-[#77756f]">Unggah bukti pembayaran</p>
                                        <label class="ag-file">
                                            <input id="payment-proof-{{ $order->id }}" required type="file" name="payment_proof" accept=".jpg,.jpeg,.png,.pdf" onchange="agFilePicked(this)">
                                            <span class="ag-file-btn">📎 Pilih File</span>
                                            <span class="ag-file-name" data-filename>Belum ada file dipilih</span>
                                        </label>
                                        <p class="text-[10px] text-[#99968d]">Format JPG, PNG, atau PDF · maks. 2 MB</p>
                                        <button class="rounded-full bg-[#dcff69] px-4 py-2.5 text-xs font-bold">Unggah Bukti ↑</button>
                                    </form>
                                @else
                                    <p class="text-xs text-[#77756f]">Bukti diterima. Tim kami akan segera memeriksanya.</p>
                                @endif
                            </div>
                            @if($order->admin_note)<p class="mt-4 rounded-xl bg-red-50 p-3 text-sm text-red-700">Catatan tim AFTERGLOW: {{ $order->admin_note }}</p>@endif
                        </article>
                    @empty<div class="rounded-3xl border border-dashed border-black/15 bg-white p-10 text-center"><p class="font-semibold">Perjalanan AFTERGLOW-mu dimulai di sini.</p><p class="mt-2 text-sm text-[#77756f]">Pilih hari dan zona untuk memesan tiket pertamamu.</p></div>@endforelse
                </div>
                @if($tickets->isNotEmpty())
                    <div class="mt-10"><h2 class="display mb-4 text-2xl font-semibold">Tiket Saya</h2><div class="grid gap-3 sm:grid-cols-2">
                        @foreach($tickets as $ticket)
                            <article class="flex items-center gap-4 rounded-2xl border border-black/5 bg-white p-4"><div class="rounded-lg bg-white p-1 text-black">{!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(76)->generate($ticket->qr_payload) !!}</div><div><p class="font-bold">DAY {{ str_pad($ticket->ticketTier->festivalDay->day_number, 2, '0', STR_PAD_LEFT) }}</p><p class="text-xs text-[#77756f]">{{ $ticket->ticketTier->festivalDay->event_date->locale('id')->translatedFormat('j F Y') }} · {{ $ticket->ticketTier->zone_name }}</p><p class="mt-2 text-[10px] font-bold uppercase {{ $ticket->is_checked_in ? 'text-[#e65b43]' : 'text-green-700' }}">{{ $ticket->is_checked_in ? 'Sudah check-in' : 'Siap dipindai' }}</p></div></article>
                        @endforeach
                    </div></div>
                @endif
            </section>
        </div>
        <p class="mt-10 text-center text-xs text-[#99968d]">Butuh bantuan? <a href="{{ route('home') }}#contact" class="underline">Hubungi AFTERGLOW melalui WhatsApp atau email</a></p>
    </main>
</div>
@endsection
@push('scripts')
<script>
document.querySelectorAll('[data-countdown]').forEach((element) => {
    const expiresAt = Number(element.dataset.countdown) * 1000;
    const updateCountdown = () => {
        const secondsLeft = Math.max(0, Math.floor((expiresAt - Date.now()) / 1000));
        const hours = Math.floor(secondsLeft / 3600);
        const minutes = Math.floor((secondsLeft % 3600) / 60);
        const seconds = secondsLeft % 60;
        element.textContent = secondsLeft ? 'Sisa ' + hours + 'j ' + minutes + 'm ' + seconds + 'd' : 'Batas pembayaran berakhir';
    };
    updateCountdown();
    window.setInterval(updateCountdown, 1000);
});
</script>
@endpush
@push('scripts')
<script>
function agFilePicked(input) {
    var box = input.closest('.ag-file');
    var label = box.querySelector('[data-filename]');
    var file = input.files[0];
    if (file && file.size > 2 * 1024 * 1024) {
        alert('Ukuran file maksimal 2 MB. Silakan pilih file yang lebih kecil.');
        input.value = '';
        label.textContent = 'Belum ada file dipilih';
        box.classList.remove('has-file');
        return;
    }
    label.textContent = file ? file.name : 'Belum ada file dipilih';
    box.classList.toggle('has-file', Boolean(file));
}
(function () {
    var tiers = {!! json_encode($tierData) !!};
    var form = document.getElementById('order-form');
    if (!form) { return; }
    var totalEl = document.getElementById('sum-total');
    var detailEl = document.getElementById('sum-detail');
    function rupiah(n) { return 'Rp' + n.toLocaleString('id-ID'); }
    function updateSummary() {
        var picked = form.querySelector('input[name="ticket_tier_id"]:checked');
        var qty = Number(form.querySelector('select[name="quantity"]').value) || 1;
        var dayPass = form.querySelector('input[name="day_pass"]').checked;
        if (!picked) {
            totalEl.textContent = 'Rp0';
            detailEl.textContent = 'Pilih tiket terlebih dahulu.';
            return;
        }
        var tier = tiers.find(function (t) { return t.id === Number(picked.value); });
        var unit = tier.price;
        var title = 'Day ' + tier.day + ' · ' + tier.zone;
        if (dayPass) {
            unit = tiers.filter(function (t) { return t.zone === tier.zone; })
                        .reduce(function (sum, t) { return sum + t.price; }, 0);
            title = 'Pass 3 Hari · ' + tier.zone;
        }
        totalEl.textContent = rupiah(unit * qty);
        detailEl.textContent = title + ' · ' + rupiah(unit) + ' × ' + qty + ' tiket';
    }
    form.addEventListener('change', updateSummary);
    updateSummary();
})();
</script>
@endpush
