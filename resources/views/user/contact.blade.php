@extends('layouts.app')

@section('content')

<!-- Contact Info Section -->
<section class="py-5 mt-5">
    <div class="container">
        <div class="row text-center mt-3">
            <div class="col-md-4 mb-1">
                <div class="border p-4 rounded shadow-sm">
                    <h5 class="fw-bold">📍 Address</h5>
                    <p>
                        123 Aero Street,<br>
                        New Delhi, India
                    </p>
                </div>
            </div>
            <div class="col-md-4 mb-1">
                <div class="border p-4 rounded shadow-sm">
                    <h5 class="fw-bold">📞 Phone</h5>
                    <p>
                        +91 98765 43210<br>
                        Mon–Sat (9am–8pm)
                    </p>
                </div>
            </div>
            <div class="col-md-4 mb-1">
                <div class="border p-4 rounded shadow-sm">
                    <h5 class="fw-bold">✉️ Email</h5>
                    <p>
                        support@aerobook.com<br>
                        help@aerobook.com
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Form -->
<section class="bg-light py-5">
    <div class="container">
        <div class="row">
            <div class="col-md-6 mb-4">
                <h4 class="fw-bold">Send Us a Message</h4>
                <p>
                    Have questions? Fill out the form and our team will get back to you shortly.
                </p>

                <form method="POST" action="#">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Subject</label>
                        <input type="text" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Message</label>
                        <textarea class="form-control" rows="4" required></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Send Message
                    </button>
                </form>
            </div>

            <!-- Google Map -->
            <div class="col-md-6">
                <h4 class="fw-bold">Our Location</h4>
                <div class="ratio ratio-16x9">
                    <iframe
                        src="https://maps.google.com/maps?q=New%20Delhi&t=&z=12&ie=UTF8&iwloc=&output=embed"
                        allowfullscreen
                        loading="lazy">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</section>

<!--Footer-->
<footer class="bg-dark text-light pt-5 pb-4 ">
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
