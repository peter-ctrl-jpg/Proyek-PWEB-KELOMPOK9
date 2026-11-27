<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SupportTicket;
use Illuminate\Http\Request;

class AdminSupportController extends Controller
{
    public function index()
    {
        $tickets = SupportTicket::latest()->paginate(15);
        return view('admin.support.index', compact('tickets'));
    }

    public function reply(Request $request, SupportTicket $ticket)
    {
        $request->validate([
            'admin_reply' => 'required|string|max:2000',
        ]);

        $ticket->update([
            'admin_reply' => $request->admin_reply,
            'status' => 'resolved',
        ]);

        return back()->with('success', 'Balasan berhasil dikirim dan tiket ditandai selesai.');
    }
}