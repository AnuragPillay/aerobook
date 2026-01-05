@extends('layouts.app')

@section('content')

<!--Hero Section-->
<div class="container-fluid" style="
  margin-top: 90px;
  background-image: url('{{ asset('images/bg2.jpg') }}');
  background-size: cover;
  background-repeat: no-repeat;
  background-position: center;
  padding: 6rem 1rem;">

    <div class="container me-0" 
            style=" max-width: 890px;
                background: linear-gradient(to right, #091540, #1E2A78);
                padding: 2rem; 
                border-radius: 1rem; 
                color: white;">
        <div class="mb-4">
            <h4><i class="fas fa-plane-departure me-2"></i>FLIGHTS</h4>
        </div>

        <form id="searchForm" action="{{ route('flights.search') }}"> 
            <!-- Trip Type -->
            <div class="mb-3 d-flex gap-4">
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="trip_type" id="oneWay" value="oneway" >
                    <label class="form-check-label" for="oneWay">One Way</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="trip_type" id="roundTrip" value="round" checked>
                    <label class="form-check-label" for="roundTrip">Round Trip</label>
                </div>
            </div>

            <!-- From and To -->
            <div class="row mb-3 position-relative">
                <div class="col-md-6 position-relative">
                    <label for="from" class="form-label">From</label>
                    <input type="text" class="form-control" id="from" name="from" placeholder="Enter Departure City" autocomplete="off">
                    <div id="from-suggestions" class="list-group suggestions-box"></div>
                </div>
                <div class="col-md-6 position-relative">
                    <label for="to" class="form-label">To</label>
                    <input type="text" class="form-control" id="to" name="to" placeholder="Enter Destination City" autocomplete="off">
                    <div id="to-suggestions" class="list-group suggestions-box"></div>
                </div>
            </div>


            <!-- Dates, Passengers, Class -->
            <div class="row mb-3">
                <div class="col-md-3">
                    <label for="departure" class="form-label">Departure</label>
                    <input type="date" class="form-control" name="departure_date" id="departure">
                </div>
                <div class="col-md-3">
                    <label for="return" class="form-label">Return</label>
                    <input type="date" class="form-control" name="return_date"  id="return">
                </div>
                <div class="col-md-2">
                    <label for="adults" class="form-label">Adults (16+)</label>
                    <input type="number" class="form-control" id="adults" name="adults" min="0" max="100" value="1">
                </div>
                <div class="col-md-2">
                    <label for="children" class="form-label">Children</label>
                    <input type="number" class="form-control" id="children" name="children" min="0" max="100" value="0">
                </div>
                <div class="col-md-2 mb-2">
                    <label for="class" class="form-label">Cabin Class</label>
                    <select class="form-select" id="class" name="class">
                        <option value="Economy" selected>Economy</option>
                        <option value="Business">Business</option>
                    </select>
                </div>
            </div>

            <!-- Search Button -->
            <div class="text-end">
                <button type="submit" class="btn btn-magenta text-white px-4 py-2 " style="background-color: #d61a7f; border: none;"
                        @guest onclick="event.preventDefault(); openLoginModal();" @endguest>
                    
                    SEARCH FLIGHT
                </button>
            </div>
        </form>
    </div>
</div>

<!--Airline Carousel -->
<div class="airline-carousel-container">    
  <div class="airline-carousel d-flex align-items-center justify-content-between px-3">
    <button class="carousel-arrow left-arrow">&#8592;</button>

    <div class="carousel-track d-flex overflow-hidden">
      <img src="{{ asset('images/airlines/Air India.png') }}" alt="Air France" class="airline-logo">
      <img src="{{ asset('images/airlines/Fly Emirates.png') }}" alt="British Airways" class="airline-logo">
      <img src="{{ asset('images/airlines/Lufthansa.png') }}" alt="Qatar Airways" class="airline-logo">
      <img src="{{ asset('images/airlines/Singapore Airlines.png') }}" alt="Singapore Airlines" class="airline-logo">
      <img src="{{ asset('images/airlines/Qatar Airways.png') }}" alt="Turkish Airlines" class="airline-logo">
      <img src="{{ asset('images/airlines/British Airways.png') }}" alt="Emirates" class="airline-logo">
      <img src="{{ asset('images/airlines/Delta Airline.png') }}" alt="Emirates" class="airline-logo">
      <img src="{{ asset('images/airlines/United Airlines.png') }}" alt="Emirates" class="airline-logo">
      <img src="{{ asset('images/airlines/Turkish Airlines.png') }}" alt="Emirates" class="airline-logo">
      <img src="{{ asset('images/airlines/Qantas.png') }}" alt="Emirates" class="airline-logo">
      <img src="{{ asset('images/airlines/Indigo.png') }}" alt="Emirates" class="airline-logo">
      <!-- Add more airline logos as needed -->
    </div>

    <button class="carousel-arrow right-arrow">&#8594;</button>
  </div>
</div>

<!--Popular Domestic Flight Routes-->
<div class="container my-5">
    <h4 class="fw-bold mb-4 text-center">Popular Domestic Flight Routes</h4>
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border rounded-4 overflow-hidden">
                <div class="d-flex align-items-center">
                    <img src="{{ asset('images/routes/mumbai.webp') }}" 
                         alt="Mumbai" 
                         class="img-fluid" 
                         style="width: 80px; height: 80px; object-fit: cover;">
                    <div class="p-3">
                        <h6 class="fw-bold mb-1">Mumbai Flights</h6>
                        <small>To: 
                            <a  class="text-primary text-decoration-none">Goa</a> • 
                            <a  class="text-primary text-decoration-none">Delhi</a> • 
                            <a  class="text-primary text-decoration-none">Bangalore</a> • 
                            <a  class="text-primary text-decoration-none">Ahmedabad</a>
                        </small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border rounded-4 overflow-hidden">
                <div class="d-flex align-items-center">
                    <img src="{{ asset('images/routes/dehli.jpeg') }}" 
                         alt="Delhi" 
                         class="img-fluid" 
                         style="width: 80px; height: 80px; object-fit: cover;">
                    <div class="p-3">
                        <h6 class="fw-bold mb-1">Delhi Flights</h6>
                        <small>To: 
                            <a  class="text-primary text-decoration-none">Mumbai</a> • 
                            <a  class="text-primary text-decoration-none">Goa</a> • 
                            <a  class="text-primary text-decoration-none">Bangalore</a> • 
                            <a  class="text-primary text-decoration-none">Pune</a>
                        </small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border rounded-4 overflow-hidden">
                <div class="d-flex align-items-center">
                    <img src="{{ asset('images/routes/Kolkata.webp') }}" 
                         alt="Delhi" 
                         class="img-fluid" 
                         style="width: 80px; height: 80px; object-fit: cover;">
                    <div class="p-3">
                        <h6 class="fw-bold mb-1">Kolkata Flights</h6>
                        <small>To: 
                            <a  class="text-primary text-decoration-none">Mumbai</a> • 
                            <a  class="text-primary text-decoration-none">Delhi</a> • 
                            <a  class="text-primary text-decoration-none">Bangalore</a> • 
                            <a  class="text-primary text-decoration-none">Badogra</a>
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border rounded-4 overflow-hidden">
                <div class="d-flex align-items-center">
                    <img src="{{ asset('images/routes/Chennai.webp') }}" 
                         alt="Mumbai" 
                         class="img-fluid" 
                         style="width: 80px; height: 80px; object-fit: cover;">
                    <div class="p-3">
                        <h6 class="fw-bold mb-1">Chennai Flights</h6>
                        <small>To: 
                            <a  class="text-primary text-decoration-none">Mumbai</a> • 
                            <a  class="text-primary text-decoration-none">Delhi</a> • 
                            <a  class="text-primary text-decoration-none">Madurai</a> • 
                            <a  class="text-primary text-decoration-none">Coimbatore</a>
                        </small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border rounded-4 overflow-hidden">
                <div class="d-flex align-items-center">
                    <img src="{{ asset('images/routes/Hyderabad.webp') }}" 
                         alt="Delhi" 
                         class="img-fluid" 
                         style="width: 80px; height: 80px; object-fit: cover;">
                    <div class="p-3">
                        <h6 class="fw-bold mb-1">Hyderabad Flights</h6>
                        <small>To: 
                            <a  class="text-primary text-decoration-none">Mumbai</a> • 
                            <a  class="text-primary text-decoration-none">Goa</a> • 
                            <a  class="text-primary text-decoration-none">Bangalore</a> • 
                            <a  class="text-primary text-decoration-none">Pune</a>
                        </small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border rounded-4 overflow-hidden">
                <div class="d-flex align-items-center">
                    <img src="{{ asset('images/routes/Ahemdabad.jpeg') }}" 
                         alt="Delhi" 
                         class="img-fluid" 
                         style="width: 80px; height: 80px; object-fit: cover;">
                    <div class="p-3">
                        <h6 class="fw-bold mb-1">Ahemdabad Flights</h6>
                        <small>To: 
                            <a  class="text-primary text-decoration-none">Mumbai</a> • 
                            <a  class="text-primary text-decoration-none">Delhi</a> • 
                            <a  class="text-primary text-decoration-none">Bangalore</a> • 
                            <a  class="text-primary text-decoration-none">Goa</a>
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="extra-rows collapsed" id="extra-rows">
        <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border rounded-4 overflow-hidden">
                <div class="d-flex align-items-center">
                    <img src="{{ asset('images/routes/Banglore.jpg') }}" 
                         alt="Mumbai" 
                         class="img-fluid" 
                         style="width: 80px; height: 80px; object-fit: cover;">
                    <div class="p-3">
                        <h6 class="fw-bold mb-1">Banglore Flights</h6>
                        <small>To: 
                            <a  class="text-primary text-decoration-none">Mumbai</a> • 
                            <a  class="text-primary text-decoration-none">Delhi</a> • 
                            <a  class="text-primary text-decoration-none">Goa</a> • 
                            <a  class="text-primary text-decoration-none">Hyderabad</a>
                        </small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border rounded-4 overflow-hidden">
                <div class="d-flex align-items-center">
                    <img src="{{ asset('images/routes/Pune.jpg') }}" 
                         alt="Delhi" 
                         class="img-fluid" 
                         style="width: 80px; height: 80px; object-fit: cover;">
                    <div class="p-3">
                        <h6 class="fw-bold mb-1">Pune Flights</h6>
                        <small>To: 
                            <a class="text-primary text-decoration-none">Goa</a> • 
                            <a  class="text-primary text-decoration-none">Delhi</a> • 
                            <a  class="text-primary text-decoration-none">Bangalore</a> • 
                            <a  class="text-primary text-decoration-none">Nagpur</a>
                        </small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border rounded-4 overflow-hidden">
                <div class="d-flex align-items-center">
                    <img src="{{ asset('images/routes/Patna.jpeg') }}" 
                         alt="Delhi" 
                         class="img-fluid" 
                         style="width: 80px; height: 80px; object-fit: cover;">
                    <div class="p-3">
                        <h6 class="fw-bold mb-1">Patna Flights</h6>
                        <small>To: 
                            <a  class="text-primary text-decoration-none">Delhi</a> • 
                            <a  class="text-primary text-decoration-none">Banglore</a> • 
                            <a  class="text-primary text-decoration-none">Mumbai</a> • 
                            <a  class="text-primary text-decoration-none">Kolkata</a>
                        </small>
                    </div>
                </div>
            </div>
        </div>
        </div>
        <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border rounded-4 overflow-hidden">
                <div class="d-flex align-items-center">
                    <img src="{{ asset('images/routes/Coimbatore.jpeg') }}" 
                         alt="Mumbai" 
                         class="img-fluid" 
                         style="width: 80px; height: 80px; object-fit: cover;">
                    <div class="p-3">
                        <h6 class="fw-bold mb-1">Coimbatore Flights</h6>
                        <small>To: 
                            <a class="text-primary text-decoration-none">Chennai</a> • 
                            <a  class="text-primary text-decoration-none">Banglore</a> • 
                            <a  class="text-primary text-decoration-none">Delhi</a> • 
                            <a  class="text-primary text-decoration-none">Hyderabad</a>
                        </small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border rounded-4 overflow-hidden">
                <div class="d-flex align-items-center">
                    <img src="{{ asset('images/routes/Kochi.jpg') }}" 
                         alt="Delhi" 
                         class="img-fluid" 
                         style="width: 80px; height: 80px; object-fit: cover;">
                    <div class="p-3">
                        <h6 class="fw-bold mb-1">Kochi Flights</h6>
                        <small>To: 
                            <a  class="text-primary text-decoration-none">Delhi</a> • 
                            <a  class="text-primary text-decoration-none">Banglore</a> • 
                            <a  class="text-primary text-decoration-none">Mumbai</a> • 
                            <a  class="text-primary text-decoration-none">Guwahati</a>
                        </small>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border rounded-4 overflow-hidden">
                <div class="d-flex align-items-center">
                    <img src="{{ asset('images/routes/Goa.jpeg') }}" 
                         alt="Delhi" 
                         class="img-fluid" 
                         style="width: 80px; height: 80px; object-fit: cover;">
                    <div class="p-3">
                        <h6 class="fw-bold mb-1">Goa Flights</h6>
                        <small>To: 
                            <a  class="text-primary text-decoration-none">Mumbai</a> • 
                            <a  class="text-primary text-decoration-none">Delhi</a> • 
                            <a  class="text-primary text-decoration-none">Bangalore</a> • 
                            <a  class="text-primary text-decoration-none">Pune</a>
                        </small>
                    </div>
                </div>
            </div>
        </div>
        </div>
    </div>
    <div class="text-center mt-3">
        <button id="toggle-btn" class="view-more-btn">
            <span class="btn-text">View More</span>
            <span class="arrow">▼</span>
        </button>
    </div>
</div>

<!--Popular Internation Flight Routes-->
<div class="container my-5">
    <h4 class="fw-bold mb-4 text-center">Popular International Flight Routes</h4>
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border rounded-4 overflow-hidden">
                <div class="d-flex align-items-center">
                    <img src="{{ asset('images/routes/London.jpg') }}" alt="London" class="img-fluid" style="width: 100px; height: 100px; object-fit: cover;">
                    <div class="p-3">
                        <h6 class="fw-bold mb-1">Delhi → London</h6>
                        <p class="text-muted small mb-0">Daily Flights</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border rounded-4 overflow-hidden">
                <div class="d-flex align-items-center">
                    <img src="{{ asset('images/routes/New York.jpg') }}" alt="New York" class="img-fluid" style="width: 100px; height: 100px; object-fit: cover;">
                    <div class="p-3">
                        <h6 class="fw-bold mb-1">Mumbai → New York</h6>
                        <p class="text-muted small mb-0">4x Weekly</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border rounded-4 overflow-hidden">
                <div class="d-flex align-items-center">
                    <img src="{{ asset('images/routes/Dubai.webp') }}" alt="New York" class="img-fluid" style="width: 100px; height: 100px; object-fit: cover;">
                    <div class="p-3">
                        <h6 class="fw-bold mb-1">Pune → Dubai</h6>
                        <p class="text-muted small mb-0">2x Weekly</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border rounded-4 overflow-hidden">
                <div class="d-flex align-items-center">
                    <img src="{{ asset('images/routes/Thailand.jpg') }}" alt="Dubai" class="img-fluid" style="width: 100px; height: 100px; object-fit: cover;">
                    <div class="p-3">
                        <h6 class="fw-bold mb-1">Chennai → Thailand</h6>
                        <p class="text-muted small mb-0">Daily Flights</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border rounded-4 overflow-hidden">
                <div class="d-flex align-items-center">
                    <img src="{{ asset('images/routes/Singapore.jpeg') }}" alt="Singapore" class="img-fluid" style="width: 100px; height: 100px; object-fit: cover;">
                    <div class="p-3">
                        <h6 class="fw-bold mb-1">Kolkata → Singapore</h6>
                        <p class="text-muted small mb-0">3x Weekly</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border rounded-4 overflow-hidden">
                <div class="d-flex align-items-center">
                    <img src="{{ asset('images/routes/Paris.jpg') }}" alt="Paris" class="img-fluid" style="width: 100px; height: 100px; object-fit: cover;">
                    <div class="p-3">
                        <h6 class="fw-bold mb-1">Bengaluru → Paris</h6>
                        <p class="text-muted small mb-0">2x Weekly</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Hidden extra routes -->
    <div id="extra-international-rows" class="overflow-hidden" style="max-height: 0; transition: max-height 0.5s ease;">
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border rounded-4 overflow-hidden">
                <div class="d-flex align-items-center">
                    <img src="{{ asset('images/routes/Los Angeles.jpg') }}" alt="London" class="img-fluid" style="width: 100px; height: 100px; object-fit: cover;">
                    <div class="p-3">
                        <h6 class="fw-bold mb-1">London → Los Angeles</h6>
                        <p class="text-muted small mb-0">Daily Flights</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border rounded-4 overflow-hidden">
                <div class="d-flex align-items-center">
                    <img src="{{ asset('images/routes/Sydney.avif') }}" alt="New York" class="img-fluid" style="width: 100px; height: 100px; object-fit: cover;">
                    <div class="p-3">
                        <h6 class="fw-bold mb-1">New York → Sydney</h6>
                        <p class="text-muted small mb-0">4x Weekly</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border rounded-4 overflow-hidden">
                <div class="d-flex align-items-center">
                    <img src="{{ asset('images/routes/Beijing.jpeg') }}" alt="New York" class="img-fluid" style="width: 100px; height: 100px; object-fit: cover;">
                    <div class="p-3">
                        <h6 class="fw-bold mb-1">Beijing → Tokyo</h6>
                        <p class="text-muted small mb-0">4x Weekly</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border rounded-4 overflow-hidden">
                <div class="d-flex align-items-center">
                    <img src="{{ asset('images/routes/Moscow.jpeg') }}" alt="Dubai" class="img-fluid" style="width: 100px; height: 100px; object-fit: cover;">
                    <div class="p-3">
                        <h6 class="fw-bold mb-1">Mumbai → Moscow</h6>
                        <p class="text-muted small mb-0">Daily Flights</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border rounded-4 overflow-hidden">
                <div class="d-flex align-items-center">
                    <img src="{{ asset('images/routes/Madrid.avif') }}" alt="Singapore" class="img-fluid" style="width: 100px; height: 100px; object-fit: cover;">
                    <div class="p-3">
                        <h6 class="fw-bold mb-1">Kolkata → Madrid</h6>
                        <p class="text-muted small mb-0">3x Weekly</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border rounded-4 overflow-hidden">
                <div class="d-flex align-items-center">
                    <img src="{{ asset('images/routes/Ottawa.jpg') }}" alt="Paris" class="img-fluid" style="width: 100px; height: 100px; object-fit: cover;">
                    <div class="p-3">
                        <h6 class="fw-bold mb-1">Amritsar → Ottawa</h6>
                        <p class="text-muted small mb-0">2x Weekly</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    <!-- View More Toggle button -->
    <div class="text-center mt-3">
        <button id="toggle-international-btn" class="btn btn-outline-primary mt-3">
            View More <span class="arrow">▼</span>
        </button>
    </div>
</div>

<!--Footer-->
<footer class="bg-dark text-light pt-5 pb-4 mt-5">
    <div class="container">
        <div class="row">
            <!-- Brand & About -->
            <div class="col-md-3 col-sm-6 mb-4">
                <h5 class="fw-bold">AeroBook</h5>
                <p class="small">
                    Your trusted flight booking partner for domestic and international travel. 
                    Compare prices, book flights, and explore the world with ease.
                </p>
            </div>

            <!-- Add Col 1 -->
            <div class="col-md-3 col-sm-6 mb-4">
                
            </div>

            <!-- Add Col 2 -->
            <div class="col-md-3 col-sm-6 mb-4">
                
            </div>

            <!-- Contact & Social -->
            <div class="col-md-3 col-sm-6 mb-4">
                <h6 class="fw-bold mb-3">Contact Us</h6>
                <p class="small mb-1">📍 123 Aero Street, New Delhi, India</p>
                <p class="small mb-1">📞 +91 98765 43210</p>
                <p class="small">✉️ support@aerobook.com</p>
                <div class="mt-2">
                    <a href="#" class="text-light me-3"><i class="fab fa-facebook"></i></a>
                    <a href="#" class="text-light me-3"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="text-light me-3"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="text-light"><i class="fab fa-linkedin"></i></a>
                </div>
            </div>
        </div>

        <hr class="bg-light">

        <div class="text-center small">
            &copy; {{ date('Y') }} AeroBook. All rights reserved.
        </div>
    </div>
</footer>


@endsection
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const oneWay = document.getElementById('oneWay');
        const roundTrip = document.getElementById('roundTrip');
        const returnDate = document.getElementById('return');

        function toggleReturnDate() {
            returnDate.disabled = oneWay.checked;
        }

        // Initialize on load
        toggleReturnDate();

        oneWay.addEventListener('change', toggleReturnDate);
        roundTrip.addEventListener('change', toggleReturnDate);
    });
</script>
@push('scripts')
<script>
document.querySelector('.left-arrow').addEventListener('click', function () {
    document.querySelector('.carousel-track').scrollBy({ left: -200, behavior: 'smooth' });
  });

document.querySelector('.right-arrow').addEventListener('click', function () {
    document.querySelector('.carousel-track').scrollBy({ left: 200, behavior: 'smooth' });
});

document.getElementById('toggle-btn').addEventListener('click', function () {
    const extraRows = document.getElementById('extra-rows');
    const btnText = this.querySelector('.btn-text');
    const isCollapsed = extraRows.classList.contains('collapsed');

    if (isCollapsed) {
        // Expand
        extraRows.style.maxHeight = extraRows.scrollHeight + 'px';
        extraRows.classList.remove('collapsed');
        btnText.textContent = 'View Less';
        this.classList.add('expanded');
    } else {
        // Collapse
        extraRows.style.maxHeight = extraRows.scrollHeight + 'px';
        setTimeout(() => {
            extraRows.style.maxHeight = '0';
        }, 10);
        extraRows.classList.add('collapsed');
        btnText.textContent = 'View More';
        this.classList.remove('expanded');
    }
});

document.getElementById('toggle-international-btn').addEventListener('click', function () {
    const extraRows = document.getElementById('extra-international-rows');
    const isCollapsed = extraRows.style.maxHeight === '' || extraRows.style.maxHeight === '0px';

    if (isCollapsed) {
        // Expand
        extraRows.style.maxHeight = extraRows.scrollHeight + 'px';
        this.querySelector('span.arrow').style.transform = 'rotate(180deg)';
        this.firstChild.textContent = 'View Less ';
        this.classList.add('active');

        setTimeout(() => {
            extraRows.style.maxHeight = 'none';
        }, 500);
    } else {
        // Collapse
        extraRows.style.maxHeight = extraRows.scrollHeight + 'px';
        setTimeout(() => {
            extraRows.style.maxHeight = '0';
        }, 10);

        this.querySelector('span.arrow').style.transform = 'rotate(0deg)';
        this.firstChild.textContent = 'View More ';
        this.classList.remove('active');
    }
});

//Airport Search Sugesstion AutoComplete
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


//Searching Flights without Login handle
function openLoginModal() {
    Swal.fire({
        title: "Authentication Required",
        text: "Please login or register to search for flights.",
        icon: "info",
        iconColor: "#d33",
        showCancelButton: true, // enables second button
        confirmButtonText: "Login Now",
        cancelButtonText: "Register Now",
        confirmButtonColor: "#3085d6", // blue
        cancelButtonColor: "#28a745"   // green
    }).then((result) => {
        if (result.isConfirmed) {
            // Open the login modal
            let loginModal = new bootstrap.Modal(document.getElementById('loginModal'));
            loginModal.show();
        } else if (result.dismiss === Swal.DismissReason.cancel) {
            // Open the register modal
            let registerModal = new bootstrap.Modal(document.getElementById('registrationModal'));
            registerModal.show();
        }
    });
}


</script>
@endpush