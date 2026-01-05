@extends('layouts.app')

@section('content')



<!-- About Company Section -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 mb-4">
                <h3 class="fw-bold">Who Are We?</h3>
                <p>
                    AeroBook is a modern flight booking platform designed to simplify travel planning.
                    We bring multiple airlines, destinations, and price options together
                    to give you the best flying experience in one place.
                </p>
                <p>
                    Whether you're booking a business trip, family vacation, or last-minute travel,
                    AeroBook helps you compare prices, select flights, and book tickets easily.
                    
                </p>
                
                        
                
            </div>
            <div class="col-md-6">
                <img src="https://cdn-icons-png.flaticon.com/512/684/684908.png" class="img-fluid mt-5" alt="About AeroBook">
            </div>
        </div>
    </div>
</section>

<!-- Mission Vision -->
<section class="bg-light py-5">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-6 mb-4">
                <h4 class="fw-bold">Our Mission</h4>
                <p>
                    To provide a fast, reliable and affordable flight booking experience for travelers
                    worldwide using modern technology.
                </p>
            </div>
            <div class="col-md-6">
                <h4 class="fw-bold">Our Vision</h4>
                <p>
                    To become a leading flight booking platform known for trust, transparency,
                    and customer satisfaction.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="py-5">
    <div class="container">
        <h3 class="fw-bold text-center mb-4">Why Choose AeroBook?</h3>
        <div class="row text-center">
            <div class="col-md-3 mb-3">
                <div class="border p-3 rounded shadow-sm">
                    ✈️ <h6 class="fw-bold mt-2">Multiple Airlines</h6>
                    <p class="small">Compare flights from different airlines.</p>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="border p-3 rounded shadow-sm">
                    💰 <h6 class="fw-bold mt-2">Best Prices</h6>
                    <p class="small">Get the best deals and discounts.</p>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="border p-3 rounded shadow-sm">
                    🔒 <h6 class="fw-bold mt-2">Secure Payments</h6>
                    <p class="small">Safe and encrypted transactions.</p>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="border p-3 rounded shadow-sm">
                    📞 <h6 class="fw-bold mt-2">24/7 Support</h6>
                    <p class="small">Always here when you need help.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Our Values -->
<section class="bg-light py-5">
    <div class="container">
        <h3 class="fw-bold text-center mb-4">Our Core Values</h3>
        <div class="row">
            <div class="col-md-3 mb-3">✅ Customer First</div>
            <div class="col-md-3 mb-3">✅ Transparency</div>
            <div class="col-md-3 mb-3">✅ Innovation</div>
            <div class="col-md-3 mb-3">✅ Reliability</div>
            <div class="col-md-3 mb-3">✅ Integrity</div>
            <div class="col-md-3 mb-3">✅ Excellence</div>
            <div class="col-md-3 mb-3">✅ Safety & Trust</div>
            <div class="col-md-3 mb-3">✅ Customer Satisfaction</div>
        </div>
    </div>
</section>

<!-- Call To Action -->
<section class="bg-primary text-white text-center py-4">
    <div class="container">
        <h4 class="fw-bold">Ready to Book Your Next Trip?</h4>
        <p>
            Start exploring the world with AeroBook today.
        </p>
        <a href="{{ url('/user/flights') }}" class="btn btn-light fw-bold">Book Now</a>
    </div>
</section>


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



