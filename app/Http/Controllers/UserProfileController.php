<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Response;
use Pdf;
use App\Models\Booking;

class UserProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Fetch only PAID bookings
        $bookings = Booking::where('user_id', $user->id)
                           ->where('payment_status', 'paid')
                           ->latest()
                           ->get();

        return view('profile.index', compact('user', 'bookings'));
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required',
        ]);

        $user = Auth::user();
        $user->update($request->only('name', 'email','phone'));

        return back()->with('success', 'Profile updated successfully');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6|confirmed'
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('error', 'Current password is incorrect');
        }

        $user->update([
            'password' => Hash::make($request->new_password)
        ]);

        return back()->with('success', 'Password updated successfully');
    }



public function downloadTicket($booking_id)
{
    $booking = Booking::where('booking_id', $booking_id)
        ->where('user_id', Auth::id())
        ->where('status', 'paid')
        ->firstOrFail();

     $filePath = storage_path('app/tickets/TICKET-'.$booking->booking_id .'.pdf');

    if(!file_exists($filePath)) {
        abort(404, 'Ticket not found on server.');
    }

    return response()->download($filePath, 'AeroBook_Ticket_' .$booking->booking_id .'.pdf');
}



}
