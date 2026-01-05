<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Airport;
use App\Models\Flight;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    
    public function flightsPage(Request $request)
    {
         $now = Carbon::now();

        $tripType = $request->input('trip_type', 'oneway');
        $user = $request->user();

        $fromFlights = collect();
        $returnFlights = collect();
        $title = '';

        if ($request->filled(['from', 'to', 'departure_date'])) {

            $fromCode = trim(explode('-', $request->from)[0]);
            $toCode   = trim(explode('-', $request->to)[0]);

            // --- Outbound flights ---
            $fromFlights = Flight::with(['originAirport', 'airline', 'destinationAirport'])
                ->where('origin', $fromCode)
                ->where('destination', $toCode)
                ->where('arrival_time', '>', $now)
                ->whereDate('departure_time', Carbon::parse($request->departure_date))
                ->orderBy('departure_time')
                ->get()
                ->each(function ($f) {
                    $f->has_departed = $f->departure_time->lte(now());
                });

            // --- Return flights (only if round trip) ---
            if ($tripType === 'round' && $request->filled('return_date')) {
                $returnFlights = Flight::with(['originAirport', 'airline', 'destinationAirport'])
                    ->where('origin', $toCode) // swapped origin/destination
                    ->where('destination', $fromCode)
                    ->where('arrival_time', '>', $now)
                    ->whereDate('departure_time', Carbon::parse($request->return_date))
                    ->orderBy('departure_time')
                    ->get()
                    ->each(function ($f) {
                        $f->has_departed = $f->departure_time->lte(now());
                    });
            }

            $title = $tripType === 'round' ? 'Available Round Trip Flights' : 'Available Flights';

        } else {
            // Default: show today's flights
            $fromFlights = Flight::with(['originAirport', 'airline', 'destinationAirport'])
                ->where('arrival_time', '>', $now)
                ->whereDate('departure_time', Carbon::today())
                ->orderBy('departure_time')
                ->get()
                ->each(function ($f) {
                    $f->has_departed = $f->departure_time->lte(now());
                });

            $title = "Today's Flights";
        }

        return view('user.flights', compact('fromFlights', 'returnFlights', 'title', 'tripType','user'));
    }


     public function searchAirports(Request $request)
    {
        $query = $request->input('query');

        $airports = Airport::where('airport_name', 'LIKE', "%{$query}%")
            ->orWhere('airport_location', 'LIKE', "%{$query}%")
            ->orWhere('airport_id', 'LIKE', "%{$query}%")
            ->limit(10) // limit suggestions
            ->get(['id', 'airport_id', 'airport_name', 'airport_location', 'address']);

        return response()->json($airports);
    }

    public function booking_store(Request $request){

       


        $request->validate([
            'flight_id' => 'required|exists:flights,flight_id',
            'seats_economy_adults' => 'integer|min:0',
            'seats_economy_children' => 'integer|min:0',
            'seats_business_adults' => 'integer|min:0',
            'seats_business_children' => 'integer|min:0',
            'total_amount' => 'required|numeric|min:1',
        ]);

        $seatsEconomy = $request->seats_economy_adults + $request->seats_economy_children;
        $seatsBusiness = $request->seats_business_adults + $request->seats_business_children;


        $booking = Booking::create([
            'user_id' => auth()->id(),
            'flight_id' => $request->flight_id,

            // Breakdown
            'seats_economy_adults' => $request->seats_economy_adults,
            'seats_economy_children' => $request->seats_economy_children,
            'seats_business_adults' => $request->seats_business_adults,
            'seats_business_children' => $request->seats_business_children,

            // Totals
            'total_seats_economy' => $seatsEconomy,
            'total_seats_business' => $seatsBusiness,

            'total_amount' => $request->total_amount,
            'status' => 'pending',  // since payment not done yet
            'payment_status' => 'pending',
            'booking_date' => now(),
        ]);

        return redirect()->route('payments.show', $booking->booking_id)
                    ->with('success', 'Booking created! Pay here to secure your seat.');

    }

   public function paymentsPage($booking_id)
    {
        $booking = Booking::findOrFail($booking_id);

        return view('user.payments', compact('booking'));
    }



   
}





    


    



    

   




    


