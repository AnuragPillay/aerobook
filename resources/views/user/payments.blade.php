<form action="{{ route('stripe.session', $booking->booking_id) }}" method="POST">
    @csrf
    <button type="submit" class="btn btn-primary">Pay Now</button>
</form>


