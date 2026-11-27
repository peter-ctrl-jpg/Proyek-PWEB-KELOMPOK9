<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Exports\OrdersExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class AdminOrderController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->get('status', 'all');
        $search = $request->get('search');

        $orders = Order::with(['user', 'ticketTier.festivalDay'])
            ->when($status !== 'all', fn($q) => $q->where('status', $status))
            ->when($search, function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('order_code', 'like', "%{$search}%")
                        ->orWhereHas('user', fn($u) => $u->where('name', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.orders.index', compact('orders', 'status', 'search'));
    }

    public function approve(Order $order)
    {
        if ($order->status === 'verified') {
            return back()->with('error', 'Pesanan ini sudah diverifikasi sebelumnya.');
        }

        DB::transaction(function () use ($order) {
            $order->update([
                'status' => 'verified',
                'verified_by' => auth()->id(),
                'verified_at' => now(),
            ]);

            // Panggil service E-Ticket milik Lafrino (Anggota 3) jika sudah ada
            if (class_exists(\App\Services\TicketGeneratorService::class)) {
                app(\App\Services\TicketGeneratorService::class)->generateTicketsForOrder($order);
            }
        });

        return back()->with('success', "Order {$order->order_code} berhasil diverifikasi!");
    }

    public function reject(Request $request, Order $order)
    {
        $request->validate([
            'admin_note' => 'required|string|max:500',
        ]);

        DB::transaction(function () use ($request, $order) {
            // Kembalikan kuota (kurangi sold_count) saat order ditolak agar tidak menahan stok
            if ($order->status !== 'rejected' && $order->ticketTier) {
                $order->ticketTier->decrement('sold_count', $order->quantity);
            }

            $order->update([
                'status' => 'rejected',
                'admin_note' => $request->admin_note,
            ]);
        });

        return back()->with('success', "Order {$order->order_code} telah ditolak.");
    }

    public function export(Request $request)
    {
        $status = $request->get('status', 'verified');
        $filename = 'sales-report-' . $status . '-' . now()->format('Ymd-His') . '.xlsx';

        return Excel::download(new OrdersExport($status), $filename);
    }
}