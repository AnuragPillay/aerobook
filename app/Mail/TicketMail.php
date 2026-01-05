<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Booking;

class TicketMail extends Mailable
{
    use Queueable, SerializesModels;

    public $booking;

    public function __construct(Booking $booking)
    {
        $this->booking = $booking;
    }

    public function build()
    {
        return $this->subject('Your AeroBook Flight Ticket')
                    ->markdown('emails.ticket')
                    ->attach(storage_path('app/tickets/TICKET-'.$this->booking->booking_id.'.pdf'));
    }
}
