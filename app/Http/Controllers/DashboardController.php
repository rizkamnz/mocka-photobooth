<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Photo;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Show the user dashboard page.
     */
    public function index()
    {
        $userId = Auth::id();
        
        $bookings = Booking::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();
            
        $photos = Photo::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('dashboard', compact('bookings', 'photos'));
    }
}
