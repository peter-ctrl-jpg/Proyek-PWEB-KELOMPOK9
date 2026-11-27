<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\TicketTier;
use App\Models\FestivalDay;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // KPI Summary Cards
        $totalRevenue = Order::where('status', 'verified')->sum('total_amount');
        $waitingVerificationCount = Order::where('status', 'waiting_verification')->count();
        $totalTicketsSold = TicketTier::sum('sold_count');
        $totalQuota = TicketTier::sum('quota');
        $remainingQuota = max(0, $totalQuota - $totalTicketsSold);

        // Chart 1: Daily Sales Revenue & Ticket Volume (Day 1, Day 2, Day 3)
        $days = FestivalDay::orderBy('day_number')->get();
        $dailyLabels = [];
        $dailyRevenue = [];
        $dailyVolume = [];

        foreach ($days as $day) {
            $dailyLabels[] = 'Day ' . $day->day_number . ($day->title ? ' - ' . $day->title : '');
            $verifiedOrders = Order::where('status', 'verified')
                ->whereHas('ticketTier', fn($q) => $q->where('festival_day_id', $day->id));

            $dailyRevenue[] = (float) (clone $verifiedOrders)->sum('total_amount');
            $dailyVolume[] = (int) (clone $verifiedOrders)->sum('quantity');
        }

        // Chart 2: Ticket Distribution by Zone
        $zones = ['Regular', 'Premium', 'Platinum'];
        $zoneData = [];
        foreach ($zones as $zone) {
            $zoneData[] = (int) TicketTier::where('zone_name', $zone)->sum('sold_count');
        }

        return view('admin.dashboard', compact(
            'totalRevenue',
            'waitingVerificationCount',
            'totalTicketsSold',
            'remainingQuota',
            'dailyLabels',
            'dailyRevenue',
            'dailyVolume',
            'zones',
            'zoneData'
        ));
    }
}