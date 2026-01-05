@extends('layouts.app')

@section('content')
<div class="container-fluid" style="margin-top: 130px;">
    <div class="card shadow-lg border-0 rounded-4 overflow-hidden " style="background: linear-gradient(to right, #091540, #1E2A78);color:white;">
        <!-- Card Body with Form -->
        <div class="card-body p-3"> {{-- reduced padding from p-4 to p-3 --}}
            <form id="searchForm" action="{{ route('flights.search') }}" method="GET" class="small-form">
                
                <!-- Trip Type -->
                <div class="mb-2 d-flex gap-3"> {{-- reduced mb-3 to mb-2 --}}
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="trip_type" id="oneWay" value="oneway"
                            {{ old('trip_type', request('trip_type')) === 'oneway' ? 'checked' : '' }}>
                        <label class="form-check-label" for="oneWay">One Way</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="trip_type" id="roundTrip" value="round"
                            {{ old('trip_type', request('trip_type', 'round')) === 'round' ? 'checked' : '' }}>
                        <label class="form-check-label" for="roundTrip">Round Trip</label>
                    </div>
                </div>

                <!-- From and To -->
                <div class="row mb-2"> {{-- reduced mb-3 to mb-2 --}}
                    <div class="col-md-6 position-relative">
                        <label for="from" class="form-label mb-1">From</label>
                        <input type="text" class="form-control form-control-sm rounded-3" name="from" id="from" 
                               placeholder="Enter Departure City" autocomplete="off"
                               value="{{ old('from', request('from')) }}">
                        <div id="from-suggestions" class="list-group suggestions-box"></div>
                    </div>
                    <div class="col-md-6 position-relative">
                        <label for="to" class="form-label mb-1">To</label>
                        <input type="text" class="form-control form-control-sm rounded-3" name="to" id="to" 
                               placeholder="Enter Destination City" autocomplete="off"
                               value="{{ old('to', request('to')) }}">
                        <div id="to-suggestions" class="list-group suggestions-box"></div>
                    </div>
                </div>

                <!-- Dates, Passengers, Class -->
                <div class="row mb-2">
                    <div class="col-md-3">
                        <label for="departure" class="form-label mb-1">Departure</label>
                        <input type="date" class="form-control form-control-sm rounded-3" name="departure_date" id="departure"
                            value="{{ old('departure_date', request('departure_date')) }}">
                    </div>
                    <div class="col-md-3">
                        <label for="return" class="form-label mb-1">Return</label>
                        <input type="date" class="form-control form-control-sm rounded-3" name="return_date" id="return"
                            value="{{ old('return_date', request('return_date')) }}">
                    </div>
                    <div class="col-md-2">
                        <label for="adults" class="form-label mb-1">Adults</label>
                        <input type="number" class="form-control form-control-sm rounded-3" id="adults" name="adults" min="0" max="100" 
                            value="{{ old('adults', request('adults', 1)) }}">
                    </div>
                    <div class="col-md-2">
                        <label for="children" class="form-label mb-1">Children</label>
                        <input type="number" class="form-control form-control-sm rounded-3" id="children" name="children" min="0" max="100" 
                            value="{{ old('children', request('children', 0)) }}">
                    </div>
                    <div class="col-md-2">
                        <label for="class" class="form-label mb-1">Class</label>
                        <select class="form-select form-select-sm rounded-3" id="class" name="class">
                            <option value="Economy" {{ request('class') === 'Economy' ? 'selected' : '' }}>Economy</option>
                            <option value="Business" {{ request('class') === 'Business' ? 'selected' : '' }}>Business</option>
                        </select>
                    </div>
                </div>

                <!-- Search Button -->
                <div class="text-end mt-2">
                    <button type="submit" class="btn btn-sm px-4 py-2 rounded-3 shadow-sm text-white"
                            style="background-color: #d61a7f; border: none;">
                        SEARCH FLIGHT
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="mt-5 container">
    <h5 class="mb-3 text-center">{{$title}}</h5>

     @if($fromFlights->isEmpty())
        <div class="alert alert-info">
            No outbound flights available.
        </div>
    @else
        <h6 class="fw-bold mb-3 text-primary">Outbound Flights</h6>
        @foreach($fromFlights as $flight)
            @include('user.partials.flight_card', ['flight' => $flight])
        @endforeach
    @endif

    {{-- Return Flights (only for round trips) --}}
    @if($tripType === 'round')
        <hr class="my-4">
        @if($returnFlights->isEmpty())
            <div class="alert alert-info">
                No return flights available.
            </div>
        @else
            <h6 class="fw-bold mb-3 text-primary">Return Flights</h6>
            @foreach($returnFlights as $flight)
                @include('user.partials.flight_card', ['flight' => $flight])
            @endforeach
        @endif
    @endif
</div>




@endsection
<script>
document.addEventListener('DOMContentLoaded', function () {
    const oneWay = document.getElementById('oneWay');
    const roundTrip = document.getElementById('roundTrip');
    const returnDate = document.getElementById('return');

    function toggleReturnDate() {
        returnDate.disabled = oneWay.checked;
    }

    toggleReturnDate(); // run on load
    oneWay.addEventListener('change', toggleReturnDate);
    roundTrip.addEventListener('change', toggleReturnDate);
});
</script>
@push('scripts')
<script>
$(document).ready(function () {
    function setupAutocomplete(inputId, suggestionBoxId) {
        $(`#${inputId}`).on('keyup', function () {
            let query = $(this).val();
            let suggestionBox = $(`#${suggestionBoxId}`);

            if (query.length >= 2) {
                $.ajax({
                    url: '/search-airports',
                    type: 'GET',
                    data: { query: query },
                    success: function (data) {
                        console.log("Response:", data);

                        if (data.length > 0) {
                            let html = '';
                            data.forEach(function (airport) {
                                // ✅ Show location in the dropdown
                                html += `<a href="#"
                                           class="list-group-item list-group-item-action"
                                           data-name="${airport.airport_name}"
                                           data-id="${airport.airport_id}">
                                           ${airport.airport_id} - ${airport.airport_name} (${airport.airport_location})
                                         </a>`;
                            });
                            suggestionBox.html(html).show();
                        } else {
                            suggestionBox.hide();
                        }
                    }
                });
            } else {
                suggestionBox.hide();
            }
        });

        // Select airport on click
        $(document).on('click', `#${suggestionBoxId} .list-group-item`, function (e) {
            e.preventDefault();
            let airportName = $(this).data('name');
            let airportId = $(this).data('id');

            // ✅ Only insert "CODE - NAME" into the input
            $(`#${inputId}`).val(`${airportId} - ${airportName}`);
            $(`#${suggestionBoxId}`).hide();
        });

        // Hide dropdown if clicking outside
        $(document).click(function (e) {
            if (!$(e.target).closest(`#${inputId}, #${suggestionBoxId}`).length) {
                $(`#${suggestionBoxId}`).hide();
            }
        });
    }

    // Apply to both inputs
    setupAutocomplete('from', 'from-suggestions');
    setupAutocomplete('to', 'to-suggestions');
});

function updatePriceButton(button, economyPrice, businessPrice) {
    const btnGroup = button.parentElement;
    const priceElement = btnGroup.nextElementSibling; // h5 element
    const allButtons = btnGroup.querySelectorAll('button');

    // Toggle active classes
    allButtons.forEach(b => {
        b.classList.remove('btn-primary', 'active');
        b.classList.add('btn-outline-primary');
    });

    button.classList.add('btn-primary', 'active');
    button.classList.remove('btn-outline-primary');

    // Update price
    const price = button.textContent.trim() === 'Business' ? businessPrice : economyPrice;
    priceElement.textContent = "₹" + Number(price).toLocaleString();
}

 function updateTotal(flightId, economyPrice, businessPrice) {
    let econAdults = parseInt(document.getElementById(`seats_economy_adults${flightId}`).value) || 0;
    let econChildren = parseInt(document.getElementById(`seats_economy_children${flightId}`).value) || 0;
    let busAdults = parseInt(document.getElementById(`seats_business_adults${flightId}`).value) || 0;
    let busChildren = parseInt(document.getElementById(`seats_business_children${flightId}`).value) || 0;

    let total = (econAdults + econChildren) * economyPrice + (busAdults + busChildren) * businessPrice;

    document.getElementById(`totalAmount_${flightId}`).textContent = total.toLocaleString();
    document.getElementById(`total_amount_input_${flightId}`).value = total;
  }

setInterval(() => {
        location.reload();
    }, 60000);



 
</script>
@endpush