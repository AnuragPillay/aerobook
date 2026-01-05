<div class="flight-card mb-3 p-3 rounded-3 shadow-sm d-flex align-items-center justify-content-between">
    {{-- Left side: Airline + details --}}
    <div class="d-flex align-items-center gap-3">
        {{-- Airline Logo --}}
        <img src="{{ asset('images/airlines/' . $flight->airline->airline_name . '.png') }}" 
            alt="{{ $flight->airline->airline_name }}" 
            class="list-airline-logo">
        <div>
            <h5 class="mb-0 fw-bold">{{ $flight->origin }}</h5>
            <small class="text-muted"> FL-{{$flight->flight_id }}</small>
        </div>            
    </div>
    {{-- Middle: Departure & Arrival --}}
        <div class="d-flex align-items-center gap-5">
            <div class="text-center">
                <h5 class="fw-bold mb-0">
                    {{ \Carbon\Carbon::parse($flight->departure_time)->format('H:i') }}
                </h5>
            <div class="d-flex flex-column">
                <small class="text-muted">{{ $flight->originAirport->airport_name ?? 'N/A'}}</small>
                <small class="text-muted">{{ $flight->originAirport->airport_location ?? 'N/A'}}</small>
            </div>            
        </div>
        <div class="text-center">
            <small class="fw-bold text-muted">
                {{ \Carbon\Carbon::parse($flight->departure_time)->diff(\Carbon\Carbon::parse($flight->arrival_time))->format('%h h %i m') }}
            </small>
            <div class="line-arrow"></div>
                <small class="text-muted">
                    {{\Carbon\Carbon::parse($flight->departure_time)->format('d M Y')}}
                </small>
            </div>
            <div class="text-center">
                <h5 class="fw-bold mb-0">
                    {{ \Carbon\Carbon::parse($flight->arrival_time)->format('H:i') }}
                </h5>
                <div class="d-flex flex-column">
                    <small class="text-muted">{{ $flight->destinationAirport->airport_name ?? 'N/A'}}</small>
                    <small class="text-muted">{{ $flight->destinationAirport->airport_location ?? 'N/A'}}</small>
                </div>
            </div>
        </div>
        <h5 class="mb-0 fw-bold position-relative" style="top: -0.6rem;" >{{ $flight->destination }}</h5>
        
        {{-- Right: Price + CTA --}}
        <div class="text-end">
            <div class="text-end">
                <!-- Class Buttons -->
                <div class="mb-2">
                    <button type="button" 
                        class="btn btn-sm btn-primary active me-1" 
                        onclick="updatePriceButton(this, '{{ $flight->price_economy }}', '{{ $flight->price_business }}')">
                        Economy
                    </button>
                    <button type="button" 
                        class="btn btn-sm btn-outline-primary" 
                        onclick="updatePriceButton(this, '{{ $flight->price_economy }}', '{{ $flight->price_business }}')">
                        Business
                    </button>
                </div>
                <!-- Price Display -->
                <h5 class="fw-bold text-primary mb-3" id="price-{{ $flight->flight_id }}">
                    ₹{{ number_format($flight->price_economy) }}
                </h5>
                <button class="btn btn-warning fw-bold px-4 py-2 rounded-pill mb-1
                    {{ $flight->has_departed ? 'btn-secondary' : 'btn-warning' }}"
                    data-bs-toggle="modal" data-bs-target="#bookingModal-{{ $flight->flight_id }}"
                    @disabled($flight->has_departed)>
                    {{ $flight->has_departed ? 'Departed' : 'Book' }}
                </button>   
            </div>
            @if(!empty($flight->delay_minutes) && $flight->delay_minutes > 0)
                <div class="card-footer bg-light border-top">
                    <div class="text-warning small fw-semibold">
                        Delayed by {{ $flight->delay_minutes }} minutes — may be delayed again
                    </div>
                </div>
            @endif
        </div>
    </div>

<!-- Booking Modal -->
<div class="modal fade" id="bookingModal-{{ $flight->flight_id }}" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content rounded-4 shadow-lg">
      <div class="modal-header">
        <h5 class="modal-title fw-bold">Book Flight : 
            {{ explode(',', $flight->originAirport->airport_location)[0] }} <small class="text-muted">({{ $flight->origin }})</small> 
            → {{ explode(',', $flight->destinationAirport->airport_location)[0] }} <small class="text-muted">({{ $flight->destination }})</small>
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <form method="POST" action="{{route('bookings.store')}}">
        @csrf
        <input type="hidden" name="flight_id" value="{{ $flight->flight_id }}">
         <input type="hidden" name="total_amount" id="total_amount_input_{{ $flight->flight_id }}" value="0">
        <div class="modal-body">
            <div class="mb-3">
                <label class="form-label fw-semibold">Booking By -</label> <label class="form-label">{{$user->name}}({{$user->id}})</label>  
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">Economy Seats(Adults)  (₹{{ number_format($flight->price_economy) }} each)</label>
                <input type="number"
                     name="seats_economy_adults"
                    id="seats_economy_adults{{ $flight->flight_id }}"
                    class="form-control"
                    min="0" value="0"
                    oninput="updateTotal('{{ $flight->flight_id }}', {{ $flight->price_economy }}, {{ $flight->price_business }})">

                <label class="form-label fw-semibold">Economy Seats(children - below 12 yrs)  (₹{{ number_format($flight->price_economy) }} each)</label>
                <input type="number"
                     name="seats_economy_children"
                    id="seats_economy_children{{ $flight->flight_id }}"
                    class="form-control"
                    min="0" value="0"
                    oninput="updateTotal('{{ $flight->flight_id }}', {{ $flight->price_economy }}, {{ $flight->price_business }})">
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Business Seats (Adults) (₹{{ number_format($flight->price_business) }} each)</label>
                <input type="number"
                    name="seats_business_adults"
                    id="seats_business_adults{{ $flight->flight_id }}"
                    class="form-control"
                    min="0" value="0"
                    oninput="updateTotal('{{ $flight->flight_id }}', {{ $flight->price_economy }}, {{ $flight->price_business }})">

                <label class="form-label fw-semibold">Business Seats (children - below 12 yrs) (₹{{ number_format($flight->price_business) }} each)</label>
                <input type="number"
                    name="seats_business_children"
                    id="seats_business_children{{ $flight->flight_id }}"
                    class="form-control"
                    min="0" value="0"
                    oninput="updateTotal('{{ $flight->flight_id }}', {{ $flight->price_economy }}, {{ $flight->price_business }})">
            </div>

            <h5  class="fw-bold">Total: ₹<span id="totalAmount_{{ $flight->flight_id }}">0</span></h5>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-success px-4 py-2 rounded-pill">Proceed to Payment</button>
        </div>
      </form>
    </div>
  </div>
</div>

