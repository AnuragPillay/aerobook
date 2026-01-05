<div class="d-flex justify-content-end align-items-center mt-4 mb-2 me-3">
    <button type="button" class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#addFlightModal">
        <i class="bi bi-plus-lg"></i>
        <span>Add Flight</span>
        <i class="bi bi-send-check-fill fs-5"></i>  
    </button>
</div>


<div class="card shadow-sm border-0 rounded-4">
    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
        <h4 class="mb-0">List of Flights</h4>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered mb-0">
                <thead class="table-primary text-center">
                    <tr>
                        <th>Flight ID</th>
                        <th>Airline</th>
                        <th>Origin</th>
                        <th>Destination</th>
                        <th>Departure Time</th>
                        <th>Arrival Time</th>
                        <th>Seats Economy</th>
                        <th>Seats Business</th>
                        <th>Available Economy</th>
                        <th>Available Business</th>
                        <th>Price Economy</th>
                        <th>Price Business</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <div class=" justify-content-start  px-2 py-3" style="background: rgb(222, 221, 221);">
                    <div class="d-flex align-items-center py-2 px-2" style="border:2px solid black;width:fit-content;background: rgb(167, 166, 166);">
                        <label  class="pe-2">Date Filter : </label>
                        <input type="date" id="flightDateFilter" class="form-control w-auto" />
                    </div> 
                </div>
                <tbody id="flightTableBody">
                    @forelse($flights as $flight)
                        <tr class="text-center">
                            <td>{{ $flight->flight_id }}</td>

                            {{-- Airline Name --}}
                            <td class="text-start">{{ $flight->airline->airline_id ?? $flight->airline_id}}</td>

                            {{-- Origin Airport Name --}}
                            <td class="text-start">{{ $flight->originAirport->airport_id ?? $flight->origin }}</td>

                            {{-- Destination Airport Name --}}
                            <td class="text-start">{{ $flight->destinationAirport->airport_id ?? $flight->destination }}</td>

                            {{-- Formatted Dates --}}
                            <td class="text-start">{{ $flight->departure_time->format('d M Y, H:i') }}</td>
                            <td class="text-start">{{ $flight->arrival_time->format('d M Y, H:i') }}</td>

                            <td class="text-start">{{ $flight->seats_economy }}</td>
                            <td class="text-start">{{ $flight->seats_business }}</td>
                            <td class="text-start">{{ $flight->available_economy }}</td>
                            <td class="text-start">{{ $flight->available_business }}</td>

                            <td class="text-start">₹{{ number_format($flight->price_economy, 2) }}</td>
                            <td class="text-start">₹{{ number_format($flight->price_business, 2) }}</td>
                            {{-- Dynamic Status Badge --}}
                            <td>
                                @php
                                    $status = $flight->current_status;
                                    $badgeClass = match($status) {
                                        'Pending' => 'bg-secondary',
                                        'Running' => 'bg-primary',
                                        'Landed' => 'bg-success',
                                        'Cancelled' => 'bg-danger',
                                        'Delayed' => 'bg-warning text-dark',
                                        default => 'bg-dark'
                                    };
                                @endphp
                                <span class="badge {{ $badgeClass }}">{{ $status }}</span>
                            </td>

                            {{-- Action Buttons --}}
                            <td>
                                {{-- Delay Button --}}
                                @if($flight->current_status === 'Cancelled' || $flight->current_status === 'Landed' )
                                    <button class="btn btn-sm btn-warning" disabled>
                                        <i class="fas fa-clock"></i> Delay
                                    </button>
                                @else
                                   <button class="btn btn-warning btn-sm delay-btn mb-1" data-id="{{ $flight->flight_id }}">Delay</button> 
                                @endif
                                {{-- Cancel Button --}}
                                @if($flight->current_status === 'Cancelled')
                                    <button class="btn btn-sm btn-danger" disabled>
                                        <i class="fas fa-ban"></i> Cancel
                                    </button>
                                @elseif(now()->lt($flight->departure_time))
                                    <button class="btn btn-danger btn-sm cancel-btn" data-id="{{ $flight->flight_id }}">Cancel</button>
                                @else
                                    <button class="btn btn-sm btn-danger" disabled>
                                        <i class="fas fa-ban"></i> Cancel 
                                    </button>
                                @endif 
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="14" class="text-center text-muted py-4">No flights found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div  class="mt-3 pe-3 ps-3">
        {{ $flights->links() }}
    </div>
</div>


<!-- Add Flight Modal -->
<div class="modal fade" id="addFlightModal" tabindex="-1" aria-labelledby="addFlightModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      
      <div class="modal-header bg-dark text-white">
        <h5 class="modal-title" id="addFlightModalLabel">Add New Flight</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <form id="addFlightForm">
        <div class="modal-body">
          @csrf
          <div class="col-md-6 mb-2">
            <label class="form-label">Airline</label>
            <select name="airline_id" id="airlineSelect" class="form-select" required>
                <option value="">Select Airline</option>
                @foreach($airlines as $airline)
                    <option value="{{ $airline->id }}">{{ $airline->airline_name }}</option>
                @endforeach
            </select>
          </div>
          <div class="row g-3">
            <!-- Origin -->
            <div class="col-md-6">
                <label class="form-label">Origin Airport</label>
                <select name="origin" id="originAirportSelect" class="form-select" required>
                    <option value="">Select Origin</option>
                    @foreach($airports as $airport)
                    <option value="{{ $airport->airport_id }}">{{ $airport->airport_location }} - {{ $airport->airport_name }}</option>
                    @endforeach
                </select>
            </div>
            <!-- Destination -->
            <div class="col-md-6">
                <label class="form-label">Destination Airport</label>
                <select name="destination" id="destinationAirportSelect" class="form-select" required>
                    <option value="">Select Destination</option>
                    @foreach($airports as $airport)
                    <option value="{{ $airport->airport_id }}">{{ $airport->airport_location }} - {{ $airport->airport_name }}</option>
                    @endforeach
                </select>
            </div>
            <!-- Departure Time -->
            <div class="col-md-6">
                <label class="form-label">Departure Time</label>
                <input type="datetime-local" name="departure_time" class="form-control" required>
            </div>
            <!-- Arrival Time -->
            <div class="col-md-6">
                <label class="form-label">Arrival Time</label>
                <input type="datetime-local" name="arrival_time" class="form-control" required>
            </div>
            <!-- Economy Seats -->
            <div class="col-md-6">
                <label class="form-label">Total Economy Seats</label>
                <input type="number" name="seats_economy" class="form-control" required>
            </div>
            <!-- Business Seats -->
            <div class="col-md-6">
                <label class="form-label">Total Business Seats</label>
                <input type="number" name="seats_business" class="form-control" required>
            </div>
            <!-- Economy Price -->
            <div class="col-md-6">
                <label class="form-label">Economy Price</label>
                <div class="input-group">
                    <span class="input-group-text">₹</span>
                    <input type="number" name="price_economy" class="form-control" step="0.01" value="0.00" required>
                </div>
            </div>
            <!-- Business Price -->
            <div class="col-md-6 mb-2">
                <label class="form-label">Business Price</label>
                <div class="input-group">
                    <span class="input-group-text">₹</span>
                    <input type="number" name="price_business" class="form-control" step="0.01" value="0.00" required>
                </div>
            </div>
        </div>
        </div>
        <div class="modal-footer bg-dark">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-success">Save Flight</button>
        </div>
    </form>
    </div>
</div>
</div>


