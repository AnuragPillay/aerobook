<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Airline;
use App\Models\Airport;
use App\Models\Flight;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{

    public function todayFlights()
    {
        $today = Carbon::today();
        $tomorrow = Carbon::tomorrow();

        $flights = Flight::where(function ($query) use ($today, $tomorrow) {
            
            $query->whereBetween('departure_time', [$today, $tomorrow]);
        })
        ->orWhere(function ($query) use ($today, $tomorrow) {
            
            $query->whereBetween('arrival_time', [$today, $tomorrow]);
        })
        ->with('airline') // eager load airline
        ->get();

        return view('admin.tables.partials.today_flights', compact('flights'));
    }

    public function usersPage()
    {
        $users = User::where('role', 'user')->paginate(7);
        $userCount = User::where('role', 'user')->count();

        if(request()->ajax()){
            return view('admin.tables.users', compact('users', 'userCount'));
        }
    }

public function User_store(Request $request)
{
    $request->validate([
        'name'     => 'required|string|max:255',
        'email'    => 'required|email|unique:users,email',
        'phone'    => 'required|string|max:20',
        'password' => 'required|string|min:6',
    ]);

    User::create([
        'name'     => $request->name,
        'email'    => $request->email,
        'phone'    => $request->phone,
        'password' => Hash::make($request->password),
        'role'     => 'user',
    ]);

    $userCount = User::where('role', 'user')->count();

    return response()->json([
        'success'    => true,
        'user_count' => $userCount,
    ]);
}

public function User_update(Request $request)
{
    $user = User::findOrFail($request->id);
    $user->update([
        'name'  => $request->name,
        'email' => $request->email,
        'phone' => $request->phone,
    ]);

    return response()->json(['success' => true]);
}

public function User_delete($id)
{
    $user = User::findOrFail($id);
    $user->delete();

    $userCount = User::where('role', 'user')->count();

    return response()->json([
        'success' => true,
        'user_count' => $userCount
    ]);
}

    //Airlines Related Functions
    public function airlinesPage()
    {
        $airlines = Airline::paginate(7);
        $airlineCount = Airline::count();

        if(request()->ajax()){
        return view('admin.tables.airlines', compact('airlines', 'airlineCount'));
    
        }


    }

    public function Airline_store(Request $request)
    {
        $request->validate([
            'airline_name'   => 'required|string|max:255',
            'logo'           => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'support_email'  => 'required|email|max:255',
            'support_phone'  => 'required|string|max:20',
        ]);

        // ✅ Handle file upload
        $logoName = time() . '.' . $request->file('logo')->getClientOriginalExtension();
        $request->file('logo')->move(public_path('images/airlines'), $logoName);

        // ✅ Save to database
        Airline::create([
            'airline_name'   => $request->airline_name,
            'logo'           => $logoName,
            'support_email'  => $request->support_email,
            'support_phone'  => $request->support_phone,
        ]);

        $airlineCount = Airline::count();

        // ✅ AJAX response
        return response()->json([
            'success' => true,
            'message' => 'Airline added successfully!',
            'airline_count' => $airlineCount,
        ]);
    }

    public function Airline_update(Request $request, $id)
    {
        $airline = Airline::findOrFail($id);

        $request->validate([
            'airline_name'   => 'required|string|max:255',
            'support_email'  => 'required|email|max:255',
            'support_phone'  => 'required|string|max:20',
            'logo'           => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $airline->airline_name = $request->airline_name;
        $airline->support_email = $request->support_email;
        $airline->support_phone = $request->support_phone;

        // ✅ If new logo uploaded, delete old and store new
        if ($request->hasFile('logo')) {
            $logoFile = $request->file('logo');
            $logoName = time() . '_' . $logoFile->getClientOriginalName();
            $logoFile->move(public_path('images/airlines'), $logoName);

        // Delete old logo if it exists
        if ($airline->logo && file_exists(public_path('images/airlines/' . $airline->logo))) {
            unlink(public_path('images/airlines/' . $airline->logo));
        }

        $airline->logo = $logoName;
        }

        $airline->save();

        return response()->json([
            'message' => 'Airline updated successfully'
        ]);


    }

    public function Airline_delete($id)
    {
        $airline = Airline::findOrFail($id);
        $airline->delete();

        $airlineCount = Airline::count();

        return response()->json([
            'success' => true,
            'airline_count' => $airlineCount
        ]);
    }



    //Airport related functions
    public function airportsPage()
    {
        $airports = Airport::paginate(7);

        if(request()->ajax()){
            return view('admin.tables.airports', compact('airports'));
        }
    }

    public function Airport_store(Request $request)
    {
        $request->validate([
            'airport_id'        => 'required|string|max:10|unique:airports,airport_id',
            'airport_name'      => 'required|string|max:255',
            'airport_location'  => 'required|string|max:255',
            'address'           => 'required|string|max:255',
        ]);

        Airport::create([
            'airport_id'        => $request->airport_id,
            'airport_name'      => $request->airport_name,
            'airport_location'  => $request->airport_location,
            'address'           => $request->address,
        ]);

        return response()->json([
            'success' => true,
        ]);
    }

 public function Airport_update(Request $request, $airport_id)
{
    $request->validate([
        'airport_id' => 'required|string|max:10|unique:airports,airport_id,' . $airport_id . ',airport_id',
        'airport_name' => 'required|string|max:255',
        'airport_location' => 'required|string|max:255',
        'address' => 'required|string|max:255',
    ]);

    // Fetch using airport_id instead of numeric id
    $airport = Airport::where('airport_id', $airport_id)->firstOrFail();

    $airport->update([
        'airport_id' => $request->airport_id,
        'airport_name' => $request->airport_name,
        'airport_location' => $request->airport_location,
        'address' => $request->address,
    ]);

    return response()->json([
        'success' => true,
    ]);
}

public function Airport_delete($airport_id)
{
    $airport = Airport::where('airport_id', $airport_id)->firstOrFail();
    $airport->delete();

    return response()->json(['success' => true]);
}

//Flight related functions
public function flightsPage()
{
    try{
    $flights = Flight::with(['airline', 'originAirport', 'destinationAirport'])
        ->paginate(7);

    $airlines = Airline::all();
    $airports = Airport::all();
         
    
    return view('admin.tables.flights', compact('flights','airlines','airports'));
    }catch (\Throwable $e) {
        return response()->json(['error' => $e->getMessage()], 500);
}
}

public function Flightdelay(Request $request, $flightId)
{
    $flight = Flight::where('flight_id', $flightId)->firstOrFail(); // ✅ fetch using your column

    \Log::info('Delay request', [
        'delayType'       => $request->delayType,
        'minutes'         => $request->minutes,
        'departure_time'  => $flight->departure_time,
        'arrival_time'    => $flight->arrival_time,
    ]);

    $minutes = (int) $request->minutes;
    $delayType = $request->delayType;

    if ($minutes <= 0) {
        return response()->json(['success' => false, 'message' => 'Invalid delay minutes'], 400);
    }

    if ($delayType === 'departure') {
        if (!$flight->departure_time) {
            return response()->json(['success' => false, 'message' => 'Departure time not set'], 400);
        }
        $flight->departure_time = \Carbon\Carbon::parse($flight->departure_time)->addMinutes($minutes);
    } elseif ($delayType === 'arrival') {
        if (!$flight->arrival_time) {
            return response()->json(['success' => false, 'message' => 'Arrival time not set'], 400);
        }
        $flight->arrival_time = \Carbon\Carbon::parse($flight->arrival_time)->addMinutes($minutes);
    } else {
        return response()->json(['success' => false, 'message' => 'Invalid delay type'], 400);
    }

    $flight->status = 'delayed';
    $flight->save();

    return response()->json([
        'success' => true,
        'status' => ucfirst($flight->status),
        'departure_time' => optional($flight->departure_time)->format('H:i'),
        'arrival_time' => optional($flight->arrival_time)->format('H:i'),
    ]);
}

 public function Flightcancel(Flight $flight)
    {
        $flight->status = 'cancelled';
        $flight->save();

        return response()->json([
            'success' => true,
            'status' => ucfirst($flight->status)
        ]);
    }

    public function Flightstore(Request $request)
    {
        // Validation
        $request->validate([
            'airline_id'      => 'required|exists:airlines,id',
            'origin'          => 'required|exists:airports,airport_id',
            'destination'     => 'required|exists:airports,airport_id|different:origin',
            'departure_time'  => 'required|date',
            'arrival_time'    => 'required|date|after:departure_time',
            'seats_economy'   => 'required|integer|min:1',
            'seats_business'  => 'required|integer|min:1',
            'price_economy'   => 'required|numeric|min:0',
            'price_business'  => 'required|numeric|min:0',
        ]);

        $flight = new Flight();
        $flight->airline_id       = $request->airline_id;
        $flight->origin           = $request->origin;
        $flight->destination      = $request->destination;
        $flight->departure_time   = $request->departure_time;
        $flight->scheduled_departure_time = $request->departure_time;
        $flight->arrival_time     = $request->arrival_time;
        $flight->seats_economy    = $request->seats_economy;
        $flight->seats_business   = $request->seats_business;
        $flight->available_economy  = $request->seats_economy; // initially equal to total
        $flight->available_business = $request->seats_business; // initially equal to total
        $flight->price_economy    = $request->price_economy;
        $flight->price_business   = $request->price_business;
        $flight->status           = 'pending';
        $flight->save();

        $flightCount = Flight::count();

        return response()->json([
            'success' => true,
            'message' => 'Flight added successfully!',
            'flight'  => $flight,
            'flight_count' => $flightCount
        ]);
    }

    public function filterByDate(Request $request)
    {
        $date = $request->input('date');

        $flights = Flight::with(['airline', 'originAirport', 'destinationAirport'])
            ->when($date, function ($query) use ($date) {
                // Try to parse the date whether it's in "YYYY-MM-DD" or "21 Aug 2025" format
                try {
                    $parsedDate = \Carbon\Carbon::parse($date)->format('Y-m-d');
                    $query->whereDate('departure_time', $parsedDate);
                } catch (\Exception $e) {
                    // Ignore if parsing fails (no filter applied)
                }
            })
            ->orderBy('departure_time', 'asc')
            ->get();


        // If it's an AJAX request, only return the <tbody> HTML
        if ($request->ajax()) {
            return view('admin.tables.partials.flight_rows', compact('flights'))->render();
        }

        // Normal page load → show the full flights table page
        return view('admin.tables.flights', compact('flights'));
    }

    public function bookingsPage()
    {
        $bookings = Booking::paginate(7);

        if(request()->ajax()){
            return view('admin.tables.bookings', compact('bookings'));
        }
    }



}  

    


    



    

   




    


