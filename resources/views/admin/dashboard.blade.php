@extends('layouts.admin')

@section('content')
    <div id="table-container" class="mt-4">
        <!-- All tables will be loaded here via AJAX -->
    </div>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        loadTodayFlights();
    });

    function loadTodayFlights() {
        $.ajax({
            url: "{{ route('admin.todayFlights') }}",
            type: "GET",
            success: function (data) {
                $('#table-container').html(data);
            },
            error: function () {
                $('#table-container').html('<div class="alert alert-danger">Failed to load today\'s flights.</div>');
            }
        });
    }
</script>
@endpush


    