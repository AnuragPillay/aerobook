@extends('layouts.app')

@section('content')
<style>
/* Darker Borders Only For Booking Table */
.custom-table,
.custom-table th,
.custom-table td {
    border: 2px solid #222 !important;
}

/* Header Styling */
.custom-table thead {
    background: linear-gradient(to right, #091540, #1E2A78);
    color: white;
}

/* Improve Padding */
.custom-table th,
.custom-table td {
    padding: 12px;
    vertical-align: middle;
}

/* Hover Effect */
.custom-table tbody tr:hover {
    background-color: #f5f7fb;
}

/* Center Ticket Button */
.custom-table td:last-child {
    text-align: center;
}
</style>


<section class="py-5">
<div class="container">

<h3 class="fw-bold mb-4">My Profile</h3>

{{-- Success Messages --}}
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show **d-flex justify-content-between**" role="alert">
    <div class="me-3">
        {{ session('success') }}
    </div>

    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif



@if(session('error'))
<div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="row">

<!-- LEFT SIDE -->
<div class="col-md-4">

    <!-- Profile Card -->
    <div class="card profile-card shadow-lg mb-4 border-0">
        <div class="card-body text-center">

            <div class="profile-icon mb-3">
                <i class="bi bi-person-circle"></i>
            </div>

            <h5 class="fw-bold">{{ $user->name }}</h5>
            <p class="text-muted">{{ $user->email }}</p>

        </div>
    </div>

    <!-- Statistics Card -->
    <div class="card stats-card shadow-sm border-0">
        <div class="card-body text-center">
            <h6 class="fw-bold mb-2">Your Statistics</h6>
            <p class="fs-4 fw-bold text-primary mb-0">{{ $bookings->count() }}</p>
            <small class="text-muted">Flights Booked</small>
        </div>
    </div>

</div>


<!-- RIGHT SIDE -->
<div class="col-md-8">

<ul class="nav nav-tabs">
  <li class="nav-item">
    <a data-bs-toggle="tab" href="#bookings" class="nav-link active">My Bookings</a>
  </li>
  <li class="nav-item">
    <a data-bs-toggle="tab" href="#profile" class="nav-link">Edit Profile</a>
  </li>
  <li class="nav-item">
    <a data-bs-toggle="tab" href="#password" class="nav-link">Change Password</a>
  </li>
</ul>

<div class="tab-content mt-3">

<!-- BOOKINGS -->
<div class="tab-pane fade show active" id="bookings">
    <div class="table-responsive">
        <table class="table table-bordered custom-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Flight</th>
                    <th>From</th>
                    <th>To</th>
                    <th>Journey Date</th>
                    <th>Status</th>
                    <th>Ticket</th>
                    </tr>
            </thead>
            <tbody>
                @forelse($bookings as $b)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>FL-{{ $b->flight_id }}</td>
                    <td>{{ $b->flight->originAirport->airport_location }}</td>
                    <td>{{ $b->flight->destinationAirport->airport_location }}</td>
                    <td>{{ $b->flight->departure_time->toDateString() }}</td>
                    <td><span class="badge bg-success">PAID</span></td>
                    <td>
                        <a href="{{ route('ticket.download', $b->booking_id) }}"
                            class="btn btn-sm btn-primary">
                                Download
                        </a>
                    </td>
                </tr>
                @empty
                    <tr><td colspan="5">No bookings yet</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- PROFILE EDIT -->
<div class="tab-pane fade" id="profile">

<form method="POST" action="{{ route('profile.update') }}">
@csrf

<div class="mb-3">
<label>Name</label>
<input type="text" name="name" class="form-control" value="{{ $user->name }}">
</div>

<div class="mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control" value="{{ $user->email }}">
</div>

<div class="mb-3">
<label>Phone</label>
<input type="number" name="phone" class="form-control" value="{{ $user->phone }}">
</div>

<button class="btn btn-success">Update Profile</button>
</form>

</div>

<!-- PASSWORD -->
<div class="tab-pane fade" id="password">

<form method="POST" action="{{ route('profile.password') }}">
@csrf

<div class="mb-3">
<label>Current Password</label>
<input type="password" name="current_password" class="form-control">
</div>

<div class="mb-3">
<label>New Password</label>
<input type="password" name="new_password" class="form-control">
</div>

<div class="mb-3">
<label>Confirm New Password</label>
<input type="password" name="new_password_confirmation" class="form-control">
</div>

<button class="btn btn-warning">Change Password</button>
</form>

</div>

</div>

</div>

</div>

</div>
</section>

@endsection
