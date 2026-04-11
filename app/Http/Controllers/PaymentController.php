<?php

namespace App\Http\Controllers;

use App\Models\Payment;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with('booking.customer')->latest()->get();

        $totalCollected = $payments->where('status', 'paid')->sum('amount');
        $totalPending   = $payments->where('status', 'pending')->sum('amount');
        $totalRefunded  = $payments->where('status', 'refunded')->sum('amount');

        return view('payments', compact('payments', 'totalCollected', 'totalPending', 'totalRefunded'));
    }
}