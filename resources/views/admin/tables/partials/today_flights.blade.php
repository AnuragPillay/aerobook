<div class="card shadow-sm rounded-4">
    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Today's Flights ({{ \Carbon\Carbon::today()->format('d M Y') }})</h5>
        <span class="badge bg-light text-dark">{{ $flights->count() }} Flights</span>
    </div>

    <div class="card-body p-0">
        @if ($flights->isEmpty())
            <div class="p-4 text-center text-muted">
                <i class="bi bi-airplane fs-3 d-block mb-2"></i>
                No flights scheduled for today.
            </div>
        @else
            <div class="table-responsive">
                <table class="table  mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Sr.No.</th>
                            <th>Airline</th>
                            <th>Flight</th>
                            <th>Origin</th>
                            <th>Destination</th>
                            <th>Departure</th>
                            <th>Arrival</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($flights as $index => $flight)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $flight->airline->airline_name ?? 'N/A' }}</td> 
                                <td>FL-{{ $flight->flight_id }}</td>
                                <td>({{ $flight->originAirport->airport_id }} ) {{$flight->originAirport->airport_location}}</td>
                                <td>({{ $flight->destinationAirport->airport_id }} ) {{$flight->destinationAirport->airport_location}}</td>
                                <td>
                                     {{ \Carbon\Carbon::parse($flight->departure_time)->format('d M Y') }}<br>
                                    <small class="text-muted">{{ \Carbon\Carbon::parse($flight->departure_time)->format('H:i') }}</small>
                                </td>
                                <td>
                                     {{ \Carbon\Carbon::parse($flight->arrival_time)->format('d M Y') }}<br>
                                    <small class="text-muted">{{ \Carbon\Carbon::parse($flight->arrival_time)->format('H:i') }}</small>
                                </td>
                                <td>
                                    @php
                                        $status = $flight->current_status; // uses accessor you wrote
                                    @endphp

                                    <span class="badge 
                                        @if($status === 'Pending') bg-secondary
                                        @elseif($status === 'Running') bg-info
                                        @elseif($status === 'Landed') bg-success
                                        @elseif($status === 'Cancelled') bg-danger
                                        @elseif($status === 'Delayed') bg-warning text-dark
                                        @else bg-light text-dark
                                        @endif">
                                        {{ $status }}
                                    </span>
                                </td>
                                
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
