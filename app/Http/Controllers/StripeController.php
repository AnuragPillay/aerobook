<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use App\Models\Booking;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Mail\TicketMail;
use Illuminate\Support\Facades\Mail;


class StripeController extends Controller
{
    public function createSession($booking_id)
    {
        $booking = Booking::findOrFail($booking_id);

        Stripe::setApiKey(config('services.stripe.secret'));

        $session = Session::create([
            'payment_method_types' => ['card'],

            'line_items' => [[
                'price_data' => [
                    'currency' => 'inr',
                    'product_data' => [
                        'name' => 'AeroBook Flight Booking',
                    ],
                    'unit_amount' => $booking->total_amount * 100, // in paise
                ],
                'quantity' => 1,
            ]],

            'mode' => 'payment',

            'success_url' => route('payment.success', $booking->booking_id),
            'cancel_url' => route('payment.cancel', $booking->booking_id),
]       );

        return redirect($session->url);
    }

    public function success($booking_id)
    {
        $booking = Booking::findOrFail($booking_id);

        // Deduct seats
        $flight = $booking->flight;
        $flight->available_economy -= $booking->total_seats_economy;
        $flight->available_business -= $booking->total_seats_business;
        $flight->save();

        // Update booking status
        $booking->update([
            'payment_status' => 'paid',
            'status' => 'confirmed'
        ]);

        // Generate PDF Ticket
        $pdf = Pdf::loadView('pdf.ticket', compact('booking'));
        $pdfPath = storage_path('app/tickets/TICKET-'.$booking->booking_id.'.pdf');
        $pdf->save($pdfPath);

        // Send Email with PDF attached
        Mail::to($booking->user->email)->send(new TicketMail($booking));

        return redirect()->route('user.home')
            ->with('success', 'Payment successful! Ticket sent to your email.');
    }


    public function cancel($booking_id)
    {
        $booking = Booking::findOrFail($booking_id);

        $booking->update([
            'payment_status' => 'failed'
        ]);

        return redirect()->route('payments.show', $booking_id)
            ->with('error', 'Payment Cancelled!');
    }

}
