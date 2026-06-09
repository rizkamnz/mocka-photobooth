<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Photo;
use App\Models\User;

class AdminController extends Controller
{
    /**
     * Show the administrative dashboard with statistics and records.
     */
    public function dashboard()
    {
        $bookingsCount = Booking::count();
        $photosCount = Photo::count();
        $usersCount = User::count();

        $bookings = Booking::orderBy('event_date', 'asc')->get();
        $photos = Photo::with('user')->orderBy('created_at', 'desc')->get();
        $users = User::orderBy('created_at', 'desc')->get();

        return view('admin.dashboard', compact(
            'bookingsCount', 
            'photosCount', 
            'usersCount', 
            'bookings', 
            'photos', 
            'users'
        ));
    }

    /**
     * Update the status of a specific booking.
     */
    public function updateBookingStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,cancelled'
        ]);

        $booking = Booking::findOrFail($id);
        $booking->update([
            'status' => $request->input('status')
        ]);

        return redirect()->back()->with('success', 'Status reservasi #' . $id . ' berhasil diubah menjadi ' . strtoupper($request->input('status')));
    }
}
