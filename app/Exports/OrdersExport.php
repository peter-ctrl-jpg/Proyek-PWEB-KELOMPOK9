<?php

namespace App\Exports;

use App\Models\Order;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class OrdersExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    protected $status;

    public function __construct($status = 'verified')
    {
        $this->status = $status;
    }

    public function collection()
    {
        $query = Order::with(['user', 'ticketTier.festivalDay']);

        if ($this->status && $this->status !== 'all') {
            $query->where('status', $this->status);
        }

        return $query->latest()->get();
    }

    public function headings(): array
    {
        return [
            'Order Code',
            'Buyer Name',
            'Email',
            'Festival Day',
            'Zone',
            'Quantity',
            'Unique Code',
            'Total Amount',
            'Status',
            'Verified At',
        ];
    }

    public function map($order): array
    {
        return [
            $order->order_code,
            $order->user->name ?? '-',
            $order->user->email ?? '-',
            $order->ticketTier->festivalDay->title ?? ('Day ' . ($order->ticketTier->day_number ?? '-')),
            $order->ticketTier->zone_name ?? '-',
            $order->quantity,
            $order->unique_code,
            $order->total_amount,
            strtoupper($order->status),
            $order->verified_at ? $order->verified_at->format('Y-m-d H:i:s') : '-',
        ];
    }
}