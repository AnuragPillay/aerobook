<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="{{ asset('asset/css/styles.css') }}" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    
    <!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <style>
    .nav-link:hover .sb-nav-link-icon i {
        color: #ffffff; /* or the hover color */
    }
    .tooltip-inner {
        background-color: #3e3f3f ; /* Bootstrap's 'secondary' grey */
        color: white; 
        border-radius: 8px;      /* Rounded corners */
        padding: 6px 12px;       /* Optional: more readable */
        font-size: 12 px;         /* Slightly clearer text */
    }

/* Optional: make the arrow match the background perfectly */
    .tooltip.bs-tooltip-bottom .tooltip-arrow::before {
        border-bottom-color: #000; /* Default black background */
    }

    #layoutSidenav_content {
    margin-left: 14.063rem;
    }
    
    #layoutSidenav_content main {
    padding-top: 4rem; 
    }
</style>
</head>
<body class="sb-nav-fixed">
    @if(session('success'))
    <script>
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 2500,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer);
                toast.addEventListener('mouseleave', Swal.resumeTimer);
            }
        });
        Toast.fire({
            icon: 'success',
            title: '{{ session('success') }}'
        });
    </script>
    @endif
 
    @include('layouts.partials.navbar')

    <div id="layoutSidenav">

        <div id="layoutSidenav_nav">
            @include('layouts.partials.sidebar')
        </div>

        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4"> 
                    <div class="container-fluid px-4 mt-4">
                        <div class="row g-4">
                        <!-- Users Card -->
                            <div class="col-md-4">
                                <div class="card shadow-sm border-3">
                                    <div class="card-body d-flex align-items-center">
                                        <div class="me-3">
                                            <i class="bi bi-people-fill fs-1 text-success"></i>
                                        </div>
                                        <div>
                                            <div class="text-muted fw-semibold">Total Users</div>
                                            <div class="fs-4 fw-bold text-dark" id="userCount">{{ $userCount ?? '-'  }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Total Airlines -->
                            <div class="col-md-4">
                                <div class="card shadow-sm border-3">
                                    <div class="card-body d-flex align-items-center">
                                        <div class="me-3">
                                            <i class="bi bi-building-fill-gear fs-1 text-secondary"></i>
                                        </div>
                                        <div>
                                            <div class="text-muted fw-semibold">Total Airlines  </div>
                                            <div class="fs-4 fw-bold text-dark  " id="airlineCount">{{ $airlineCount ?? '-' }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Flights Card -->
                            <div class="col-md-4">
                                <div class="card shadow-sm border-3">
                                    <div class="card-body d-flex align-items-center">
                                        <div class="me-3">
                                            <i class="bi bi-check2-circle fs-1 text-primary"></i>
                                        </div>
                                        <div>
                                            <div class="text-muted fw-semibold">Total Flights</div>
                                            <div class="fs-4 fw-bold text-dark" id="flightCount">{{ $flightCount ?? '-' }}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> 
                        <div class="mainContent">
                            @yield('content')
                        </div> 
                    </div>
                </div>
            </main>
        </div>
</div>
     
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('asset/js/scripts.js') }}"></script>
    
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
    <script src="{{ asset('asset/js/datatables-simple-demo.js') }}"></script>
    
     <script>
        document.addEventListener('DOMContentLoaded', function () {
            const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
            tooltipTriggerList.forEach(function (el) {
            new bootstrap.Tooltip(el);
            });
        });
    </script>
    
<script>
$(document).ready(function () {

    function loadUserTable() {
            const url = '/admin/tables/users';
            $('#table-container').html('<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>');

            $.ajax({
                url: url,
                type: 'GET',
                success: function (data) {
                    $('#table-container').html(data);
                    handleUserEvents();
                },
                error: function () {
                    $('#table-container').html('<div class="alert alert-danger">Failed to load data.</div>');
                }
            });
    }

    function loadAirlineTable() {
            const url = '/admin/tables/airlines';
            $('#table-container').html('<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>');

            $.ajax({
                url: url,
                type: 'GET',
                success: function (data) {
                    $('#table-container').html(data);
                    handleAirlineEvents();
                },
                error: function () {
                    $('#table-container').html('<div class="alert alert-danger">Failed to load data.</div>');
                }
            });
    }

    function loadAirportTable() {
            const url = '/admin/tables/airports';
            $('#table-container').html('<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>');

            $.ajax({
                url: url,
                type: 'GET',
                success: function (data) {
                    $('#table-container').html(data);
                    handleAirportEvents();
                },
                error: function () {
                    $('#table-container').html('<div class="alert alert-danger">Failed to load data.</div>');
                }
            });
    }

    function loadFlightTable() {
            const url = '/admin/tables/flights';
            $('#table-container').html('<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>');

            $.ajax({
                url: url,
                type: 'GET',
                success: function (data) {
                    $('#table-container').html(data);
                    
                },
                error: function () {
                    $('#table-container').html('<div class="alert alert-danger">Failed to load data.</div>');
                }
            });
    }

    function loadBookingTable() {
            const url = '/admin/tables/bookings';
            $('#table-container').html('<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>');

            $.ajax({
                url: url,
                type: 'GET',
                success: function (data) {
                    $('#table-container').html(data);
                
                },
                error: function () {
                    $('#table-container').html('<div class="alert alert-danger">Failed to load data.</div>');
                }
            });
    }

    $('.load-table1').click(function (e) {
        e.preventDefault();
        loadUserTable();

        $('.sb-sidenav .nav-link').removeClass('active');
        $(this).addClass('active');
    });

    $(document).on('click','.load-table2',function (e) {
        e.preventDefault();
        loadAirlineTable();

        $('.sb-sidenav .nav-link').removeClass('active');
        $(this).addClass('active');
    });

    $(document).on('click','.load-table3',function (e) {
         e.preventDefault();
        loadAirportTable();

        $('.sb-sidenav .nav-link').removeClass('active');
        $(this).addClass('active');
    });

    $(document).on('click','.load-table4',function (e) {
        e.preventDefault();
        loadFlightTable();

        $('.sb-sidenav .nav-link').removeClass('active');
        $(this).addClass('active');
    });

    $(document).on('click','.load-table5',function (e) {
        e.preventDefault();
        loadBookingTable();

        $('.sb-sidenav .nav-link').removeClass('active');
        $(this).addClass('active');
    });

        

       
    $(document).on('click', ' .pagination a', function (e) {
        e.preventDefault();

        let url = $(this).attr('href');

         $('#table-container').html('<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>');

        $.ajax({
            url: url,
            type: 'GET',
            success: function (data) {
                $('#table-container').html(data);
            },
            error: function () {
                $('#table-container').html('<div class="alert alert-danger">Failed to load data.</div>');
            }
        });
        
        
    });

    function handleUserEvents(){

    //User add
    $(document).on('submit', '#addUserForm', function (e) {
        e.preventDefault();

        let formData = $(this).serialize();

        $.ajax({
            url: '/admin/users/store', 
            method: 'POST',
            data: formData,
            success: function (response) {
                $('#addUserModal').modal('hide');
                $('#addUserForm')[0].reset();

                if (response.user_count !== undefined) {
                    $('#userCount').text(response.user_count);
                }

                loadUserTable();

                Swal.fire({
                    toast: true,
                    icon: 'success',
                    title: 'User added!',
                    position: 'top-end',
                    timer: 2000,
                    showConfirmButton: false
                });
            }
            
        });
    });

    //Edit user
    $(document).on('click', '.edit-user-btn', function () {
        $('#edit-user-id').val($(this).data('id'));
        $('#edit-user-name').val($(this).data('name'));
        $('#edit-user-email').val($(this).data('email'));
        $('#edit-user-phone').val($(this).data('phone'));
        $('#editUserModal').modal('show');
    });

    $(document).on('submit', '#editUserForm', function (e) {
    e.preventDefault();
    let formData = $(this).serialize();

        $.ajax({
            url: '/admin/users/update',
            method: 'POST',
            data: formData,
            success: function (res) {
                $('#editUserModal').modal('hide');
                $('#editUserForm')[0].reset();
                loadUserTable(); 

                Swal.fire({
                    toast: true,
                    icon: 'success',
                    title: 'User updated!',
                    position: 'top-end',
                    timer: 2000,
                    showConfirmButton: false
                });
            },
            error: function () {
                Swal.fire('Error', 'Update failed.', 'error');
            }
        });
    });
    
    //Delete User
    $(document).on('submit', '.delete-user-form', function (e) {
        e.preventDefault();

        const form = $(this);
        const url = form.attr('action');

        Swal.fire({
            title: 'Are you sure?',
            text: 'This user will be permanently deleted!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete!',
            cancelButtonText: 'Cancel'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: url,
                    method: 'POST',
                    data: {
                        _method: 'DELETE',
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (response) {
                        loadUserTable(); // ✅ Reload updated table
                        $('#userCount').text(response.user_count);

                        Swal.fire({
                            toast: true,
                            icon: 'success',
                            title: 'User deleted!',
                            position: 'top-end',
                            timer: 2000,
                            showConfirmButton: false
                        });
                    },
                    error: function () {
                        Swal.fire('Error', 'Failed to delete user.', 'error');
                    }
                });
            }
        });
    });
    }

    function handleAirlineEvents(){
    //Add function
    $(document).on('submit', '#addAirlineForm', function (e) {
        e.preventDefault();

        let form = $('#addAirlineForm')[0]; // Get raw DOM form element
        let formData = new FormData(form); 

        $.ajax({
            url: '/admin/airlines/store', 
            method: 'POST',
            data: formData,
            processData: false, 
            contentType: false,
            success: function (response) {
                $('#addAirlineModal').modal('hide');
                $('#addAirlineForm')[0].reset();

                if (response.airline_count !== undefined) {
                    $('#airlineCount').text(response.airline_count);
                }

                loadAirlineTable();

                Swal.fire({
                    toast: true,
                    icon: 'success',
                    title: 'Airline added!',
                    position: 'top-end',
                    timer: 2000,
                    showConfirmButton: false
                });
            }
            
        });
    });

    
    //Edit Functions
    $(document).on('click', '.edit-airline-btn', function () {
        const button = $(this);
        $('#editAirlineId').val(button.data('id'));
        $('#editAirlineName').val(button.data('name'));
        $('#editSupportEmail').val(button.data('email'));
        $('#editSupportPhone').val(button.data('phone'));
        $('#editLogoPreview').attr('src', button.data('logo'));

        $('#editAirlineModal').modal('show');
    });


    $(document).on('submit', '#editAirlineForm', function (e) {
        e.preventDefault();

        const id = $('#editAirlineId').val();
        const formData = new FormData(this);

        $.ajax({
            url: `/admin/airlines/update/${id}`,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                $('#editAirlineModal').modal('hide');
                $('#editAirlineForm')[0].reset();
                loadAirlineTable();

                Swal.fire({
                    toast: true,
                    icon: 'success',
                    title: 'Airline updated!',
                    position: 'top-end',
                    timer: 2000,
                    showConfirmButton: false
                });
            },
            error: function (xhr) {
                console.error(xhr.responseText);
            }
        });
    });

    //Delete Functions
    $(document).on('submit', '.delete-airline-form', function (e) {
        e.preventDefault();

        const form = $(this);
        const actionUrl = form.attr('action');

        Swal.fire({
            title: 'Are you sure?',
            text: "This airline will be permanently deleted.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: actionUrl,
                    type: 'POST', // ⚠️ Important: type is POST even for DELETE
                    data: form.serialize(),
                    success: function (response) {
                        if (response.success) {
                            loadAirlineTable();
                            $('#airlineCount').text(response.airline_count);
                            Swal.fire({
                                toast: true,
                                icon: 'success',
                                title: 'Airline deleted successfully',
                                position: 'top-end',
                                showConfirmButton: false,
                                timer: 2000
                            });
                        }
                    },
                    error: function () {
                        Swal.fire('Error!', 'Failed to delete airline.', 'error');
                    }
                });
            }
        });
    });
    }

    function handleAirportEvents(){
    $(document).on('submit', '#addAirportForm', function (e) {
        e.preventDefault();

        let formData = $(this).serialize();

        $.ajax({
            url: '/admin/airports/store', 
            method: 'POST',
            data: formData,
            success: function (response) {
                $('#addAirportModal').modal('hide');
                $('#addAirportForm')[0].reset();


                loadAirportTable();

                Swal.fire({
                    toast: true,
                    icon: 'success',
                    title: 'Airport added Successfully!',
                    position: 'top-end',
                    timer: 2000,
                    showConfirmButton: false
                });
            }
            
        });
    });

    // Fill edit modal
    $(document).on('click', '.edit-airport-btn', function () {
        const airportId = $(this).data('airport_id');

        // Set hidden and display fields
        $('#edit_airport_id').val(airportId); // for backend (hidden)

        $('#edit_airport_name').val($(this).data('airport_name'));
        $('#edit_airport_location').val($(this).data('airport_location'));
        $('#edit_airport_address').val($(this).data('airport_address'));

        $('#editAirportModal').modal('show');
    });

    // Submit edit
    $(document).on('submit', '#editAirportForm', function (e) {
        e.preventDefault();

        const airportId = $('#edit_airport_id').val(); // use hidden field
        const formData = $(this).serialize();

        console.log('Submitting form for:', airportId, formData);

        $.ajax({
            url: '/admin/airports/update/' + airportId,
            method: 'POST',
            data: formData,
            success: function (response) {
                $('#editAirportModal').modal('hide');
                $('#editAirportForm')[0].reset();
                loadAirportTable();

                Swal.fire({
                    toast: true,
                    icon: 'success',
                    title: 'Airport updated!',
                    position: 'top-end',
                    timer: 2000,
                    showConfirmButton: false
                });
            },
            error: function (xhr) {
                console.error(xhr.responseText);
                Swal.fire('Error', 'Update failed!', 'error');
            }
        });
    });

    $(document).on('submit', '.delete-airport-form', function (e) {
        e.preventDefault();

        const form = $(this);
        const actionUrl = form.attr('action');

        Swal.fire({
            title: 'Are you sure?',
            text: 'This airport will be permanently deleted.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, delete it!',
        }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: actionUrl,
                type: 'POST',
                data: form.serialize(), // includes _method and _token
                success: function (response) {
                    loadAirportTable(); // ✅ your function to reload table

                    Swal.fire({
                        toast: true,
                        icon: 'success',
                        title: 'Airport deleted!',
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 2000,
                        timerProgressBar: true
                    });
                    },
                    error: function (xhr) {
                        console.error(xhr.responseText);
                        Swal.fire('Error', 'Failed to delete airport.', 'error');
                    }   
                });
            }
        });
    });
    }

    //Flight Cancel/ Delay
    $(document).on('click', '.delay-btn', function () {
    let flightId = $(this).data('id');
    let token = $('meta[name="csrf-token"]').attr('content');

    Swal.fire({
        title: 'Delay Flight',
        html: `
            <label>Select Time to Delay:</label>
            <select id="delayType" class="swal2-select">
                <option value="departure">Departure</option>
                <option value="arrival">Arrival</option>
            </select>
            <label>Minutes to Delay:</label>
            <input type="number" id="delayMinutes" class="swal2-input" placeholder="Enter minutes">
        `,
        showCancelButton: true,
        confirmButtonText: 'Apply Delay',
        preConfirm: () => {
            return {
                type: document.getElementById('delayType').value,
                minutes: document.getElementById('delayMinutes').value
            };
        }
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: `/admin/flights/${flightId}/delay`,
                type: 'PATCH',
                data: {
                    _token: token,
                    delayType: result.value.type,
                    minutes: result.value.minutes
                },
                success: function (response) {
                    if (response.success) {
                        loadFlightTable(); // reload updated table
                        Swal.fire({
                            toast: true,
                            icon: 'success',
                            title: 'Flight delayed successfully!',
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 2000,
                            background: '#f5f5f5', // whitesmoke background
                            color: '#333',          // dark text for contrast
                        });
                    }
                }
            });
        }
    });
    });
    $(document).on('click', '.cancel-btn', function () {
    let flightId = $(this).data('id');

    Swal.fire({
        title: 'Cancel Flight?',
        icon: 'error',
        showCancelButton: true,
        confirmButtonText: 'Yes, Cancel it',
        cancelButtonText: 'No'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: `/admin/flights/${flightId}/cancel`,
                type: 'PATCH',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function (response) {
                    if (response.success) {
                        loadFlightTable(); // ✅ Refresh entire table
                        Swal.fire('Cancelled!', 'Flight has been cancelled.', 'success');
                    }
                }
            });
        }
    });
    });
    //Flight store
    $(document).on('submit', '#addFlightForm', function (e) {
    e.preventDefault();

    let formData = $(this).serialize();

    $.ajax({
        url: '/admin/flights/store',   // your route
        method: 'POST',
        data: formData,
        success: function (response) {
            $('#addFlightModal').modal('hide');
            $('#addFlightForm')[0].reset();

            if (response.flight_count !== undefined) {
                    $('#flightCount').text(response.flight_count);
                }

            // reload flight table using your custom function
            loadFlightTable();

            Swal.fire({
                toast: true,
                icon: 'success',
                title: 'Flight added successfully!',
                position: 'top-end',
                timer: 2000,
                showConfirmButton: false
            });
        },
        error: function (xhr) {
            let errors = xhr.responseJSON?.errors;
            let errorMsg = "Something went wrong!";
            if (errors) {
                errorMsg = Object.values(errors).join("\n");
            }

            Swal.fire({
                toast: true,
                icon: 'error',
                title: errorMsg,
                position: 'top-end',
                timer: 2500,
                showConfirmButton: false
            });
        }
    });
    });


    $(document).on('change', '#flightDateFilter', function () {
        let selectedDate = $(this).val();
        FilterFlights("{{ route('admin.flights.filter') }}", selectedDate);  
    });

    $(document).on('click', '#flightTableBody .pagination a', function (e) {
        e.preventDefault();
        let url = $(this).attr('href');
        let selectedDate = $('#flightDateFilter').val();
        FliterFlights(url, selectedDate);
    });


    

    function FilterFlights(url, date) {
        $('#flightTableBody').html(`
            <div class="d-flex justify-content-center align-items-center p-4">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>
        `);

        $.ajax({
            url: url,
            type: 'GET',
            data: { date: date },
            success: function (data) {
                $('#flightTableBody').html(data);

                
            },
            error: function () {
                $('#flightTableBody').html('<div class="alert alert-danger">Failed to load filtered flights.</div>');
            }
        });
    }

});
</script>

<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@stack('scripts')
</body>
</html>