<div class="card shadow-sm border-0 rounded-4">
    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
        <h4 class="mb-0">Total Bookings</h4>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered mb-0">
                <thead class="table-primary text-center">
                    <tr>
                      <th style="width: 10%; height: fit-content;">Booking ID</th>
                      <th style="width: 30%; height: fit-content;">User Name</th>
                      <th style="width: 5%; height: fit-content;">Flight ID</th>
                      <th style="width: 18%; height: fit-content;">From</th> 
                      <th style="width: 18%; height: fit-content;">To</th>
                      <th style="width: 10%; height: fit-content;">total_amount</th>
                        <th style="width: 22%; height: fit-content;">status</th>
                        <th style="width: 22%; height: fit-content;">payment_status</th>
                    </tr>
                </thead>
                <tbody id="bookingsTableBody">
                    @forelse($bookings as $booking)
                        <tr class="text-center">
                            <td>{{ $booking->booking_id }}</td>
                            <td class="text-start">{{ $booking->user->name }}</td>
                            <td class="text-start">FL-{{ $booking->flight_id }}</td>
                            <td class="text-start">{{ $booking->flight->originAirport->airport_location }}</td>
                            <td class="text-start">{{ $booking->flight->destinationAirport->airport_location }}</td>
                            <td class="text-start">{{ $booking->total_amount }}</td>
                            <td class="text-start">{{ $booking->status }}</td>
                            <td class="text-start">{{ $booking->payment_status }}</td>
                        </tr>
                    @empty  
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">No bookings found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class=" mt-3 pe-3 ps-3">
        {{ $bookings->links()}} 
    </div>
</div>