<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>AeroBook e-Ticket</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background: #f5f7fb;
        }
        .ticket-container {
            width: 100%;
            max-width: 900px;
            margin: 0 auto;
            background: #fff;
            border-radius: 16px;
            overflow: hidden;
            border: 2px solid #1e3a8a;
        }
        .ticket-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #1e3a8a;
            color: #fff;
            padding: 15px 30px;
        }
        .ticket-header img {
            width: 120px;
        }
        .ticket-body {
            padding: 25px 35px;
        }
        .row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 16px;
        }
        .label {
            font-weight: 700;
            color: #1e3a8a;
            width: 250px;
        }
        .value {
            font-weight: 600;
        }
        .divider {
            height: 2px;
            background: #1e3a8a;
            margin: 18px 0;
        }
        .footer {
            text-align: center;
            padding: 15px;
            font-size: 14px;
            background: #f1f1f1;
            margin-top: 8px;
        }
    </style>
</head>
<body>

<div class="ticket-container">
    
    <!-- Header -->
    <div class="ticket-header">
        <div>
            <img src="{{ public_path('images/animations/logo-removebg.png') }}" alt="AeroBook Logo">
        </div>
        <div style="text-align:right;">
            <h2 style="margin: 0;">AeroBook Boarding Pass</h2>
            <p style="margin: 0;">Booking ID: {{ $booking->booking_id }}</p>
        </div>
    </div>

    <!-- Body -->
    <div class="ticket-body">

        <div class="row"><span class="label">Passenger Name:</span><span class="value">{{ $booking->user->name }}</span></div>
        <div class="row"><span class="label">Airline:</span><span class="value">{{ $booking->flight->airline->airline_name }}</span></div>
        <div class="row"><span class="label">Flight Number:</span><span class="value">FL-{{ $booking->flight->flight_id ?? '-' }}</span></div>

        <div class="divider"></div>

        <div class="row"><span class="label">From:</span>
            <span class="value">{{ $booking->flight->origin }} ({{ explode(',', $booking->flight->originAirport->airport_location)[0] }})</span>
        </div>

        <div class="row"><span class="label">To:</span>
            <span class="value">{{ $booking->flight->destination }} ({{ explode(',', $booking->flight->destinationAirport->airport_location)[0] }})</span>
        </div>

        <div class="row"><span class="label">Departure:</span><span class="value">{{ $booking->flight->departure_time->format('d M Y, h:i A') }}</span></div>
        <div class="row"><span class="label">Arrival:</span><span class="value">{{ $booking->flight->arrival_time->format('d M Y, h:i A') }}</span></div>

        <div class="divider"></div>

        <div class="row">
            <span class="label">Seat Class:</span>
            <span class="value">
                @php
                    $classes = [];
                    if ($booking->seats_economy_adults + $booking->seats_economy_children > 0) $classes[] = 'Economy';
                    if ($booking->seats_business_adults + $booking->seats_business_children > 0) $classes[] = 'Business';
                @endphp
                {{ implode(' + ', $classes) }}
            </span>
        </div>

        <div class="row"><span class="label">Total Seats:</span><span class="value">{{ $booking->total_seats_economy + $booking->total_seats_business }}</span></div>
        <div class="row"><span class="label">Amount Paid:</span><span class="value">Rs.{{ number_format($booking->total_amount) }}</span></div>
        <div class="row"><span class="label">Status:</span><span class="value">{{ ucfirst($booking->status) }}</span></div>

    </div>

    <div class="footer">
        Thank you for choosing AeroBook — We wish you a pleasant journey! ✈
    </div>

</div>

</body>
</html>
