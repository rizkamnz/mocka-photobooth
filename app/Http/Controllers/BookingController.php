<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller
{
    /**
     * Show the booking form for renting a physical photobooth.
     */
    public function create()
    {
        return view('booking.create');
    }

    /**
     * Store a new booking in the database.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'event_date' => 'required|date|after_or_equal:today',
            'event_type' => 'required|string',
            'package_name' => 'required|string',
            'notes' => 'nullable|string|max:1000',
        ]);

        Booking::create([
            'user_id' => Auth::id(), // Nullable if booking as a guest
            'customer_name' => $data['customer_name'],
            'customer_email' => $data['customer_email'],
            'event_date' => $data['event_date'],
            'event_type' => $data['event_type'],
            'package_name' => $data['package_name'],
            'notes' => $data['notes'],
            'status' => 'pending', // Default status
        ]);

        if (Auth::check()) {
            return redirect()->route('dashboard')->with('success', 'Reservasi Anda berhasil diajukan! Silakan pantau status pemesanan di bawah.');
        }

        return redirect()->route('booking.create')->with('success', 'Reservasi Anda berhasil diajukan! Kami akan segera menghubungi Anda melalui email.');
    }
}
