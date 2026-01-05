@component('mail::message')
# Flight Ticket Confirmation ✈️

Hello {{ $booking->user->name }},

Your booking has been confirmed successfully.

**Flight:** {{ $booking->flight->origin }} → {{ $booking->flight->destination }}  
**Travel Date:** {{ $booking->flight->departure_time->format('d M Y, h:i A') }}  
**Total Paid:** ₹{{ number_format($booking->total_amount) }}

Your ticket PDF is attached with this email.

Thanks,  
**AeroBook Team**
@endcomponent

