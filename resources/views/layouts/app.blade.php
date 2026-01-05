<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aerobook</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js" integrity="sha384-7qAoOXltbVP82dhxHAUje59V5r2YsVfBafyUDxEdApLPmcdhBPg1DKg1ERo0BZlK" crossorigin="anonymous"></script>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Bootstrap Icons CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


    <style>
      .profile-card {
    background: linear-gradient(to right, #091540, #1E2A78);
    color: white;
    border-radius: 16px;
}

.profile-icon {
    width: 80px;
    height: 80px;
    margin: 0 auto;
    background: rgba(255,255,255,0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.profile-icon i {
    font-size: 48px;
    color: white;
}

.stats-card {
    border-radius: 14px;
}


    .navbar {
      padding-top: 0.1rem !important;
      padding-bottom: 0.1rem !important;  
    }
    .navbar-nav .nav-link {
      position: relative;
      padding-bottom: 6px; /* Gives space between text and underline */
      text-decoration: none;
      transition: color 0.3s ease;
    }
    .navbar-nav .nav-link:hover {
      transform: scale(1.1); /* zoom-in text */
    }
    .navbar-nav .nav-link::after {
      content: '';
      position: absolute;
      left: 0;
      bottom: 0;
      height: 3px;
      width: 100%;
      background: linear-gradient(90deg, #ff4da6, #ff0080);
      border-radius: 2px;
      transform: scaleX(1);
      transform-origin: left;
      transition: transform 0.3s ease;
    }
    .navbar-nav .nav-link:hover::after {
      transform: scaleX(1.3); /* Zooms the underline */
    }
    .custom-dropdown .dropdown-menu {
      background-color: #f8f9fa; /* Light background */
      border: 1px solid #007bff;
      border-radius: 0.5rem;
    }
    .custom-dropdown .dropdown-item {
      color: #007bff;
      font-weight: 500;
    }
    .custom-dropdown .dropdown-item:hover {
      background-color: #e3f2fd;
      color: #0056b3;
    }
    .takeoff-btn {
      background-color: #4B0082;
      color: white;
      padding: 10px 10px;
      font-size: 16px;
      border: none;
      border-radius: 8px;
      display: flex;
      align-items: center;
      gap: 10px;
      cursor: pointer;
      overflow: hidden;
      position: relative;
    }

  .takeoff-icon {
    transform: rotate(-20deg);
    animation: flyUpRight 1.5s ease-in-out infinite alternate;
  }

  .zoom-pulse {
    display: inline-block;
    animation: zoomInOut 1.5s ease-in-out infinite;
  }

  .brand-text{ /* Adjust as needed */
  display: inline-block;
    font-size: 1.9rem;
    
  }

   @keyframes flyUpRight {
    0% {
      transform: rotate(-20deg) translate(0, 0);
    }
    100% {
      transform: rotate(-20deg) translate(8px, -8px);
    }
  }
 

  @keyframes zoomInOut {
    0%, 100% {
      transform: scale(1);
    }
    50% {
      transform: scale(1.3);
    }
  }
    /*Airline Carousel Styling*/
.airline-carousel-container {
    padding: 2rem 0;
    background-color: #f8f9fa;
    "border-bottom: 2px solid #dee2e6;
}

.airline-carousel {
    max-width: 100%;
    height: 140px; /* Increased height */
    position: relative;
}

.carousel-track {
    overflow-x: auto;
    white-space: nowrap;
    scroll-behavior: smooth;
    gap: 2rem;
    padding: 0 1rem;
    display: flex;
    align-items: center;
}

.airline-logo {
    height: 100px; /* Increased logo size */
    margin: 0 20px;
    flex: 0 0 auto;
    transition: transform 0.3s ease;
}

.airline-logo:hover {
    transform: scale(1.1);
}

.carousel-arrow {
    font-size: 2rem;
    border: none;
    background: none;
    cursor: pointer;
    z-index: 10;
    color: #333;
    transition: color 0.2s ease;
}

.carousel-arrow:hover {
    color: #007bff;
}

/*Domestic routes toggle */
.extra-rows {
    overflow: hidden;
    transition: max-height 0.5s ease;
    max-height: 0; /* Start collapsed */
}

.extra-rows.collapsed {
    max-height: 0;
}

.extra-rows.expanded {
    max-height: 2000px; /* Large enough to fit content */
}

/*View More button domestic */
.view-more-btn {
    background-color: #fff8f3; /* soft background */
    color: #ff6600; /* orange text */
    border: none;
    padding: 8px 16px;
    font-size: 16px;
    font-weight: 500;
    border-radius: 12px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: background-color 0.3s ease, transform 0.3s ease;
}

.view-more-btn:hover {
    background-color: #fff2e6;
    transform: scale(1.02);
}

.view-more-btn .arrow {
    font-size: 14px;
    transition: transform 0.3s ease;
}

.view-more-btn.expanded .arrow {
    transform: rotate(180deg); /* arrow points up */
}
#extra-routes-international {
    overflow: hidden;
    transition: max-height 0.4s ease;
    max-height: 0;
}

#extra-routes-international.show {
    max-height: 500px; /* Adjust as needed */
}
#toggle-international-btn {
    background-color: #fff8f3; /* soft background */
    color: #ff6600; /* orange text */
    border: none;
    padding: 8px 16px;
    font-size: 16px;
    font-weight: 500;
    border-radius: 12px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: background-color 0.3s ease, color 0.3s ease;
}

#toggle-international-btn:hover{
  background-color: #fff2e6;
    transform: scale(1.02);
}

#toggle-international-btn .arrow {
    display: inline-block;
    transition: transform 0.3s ease;
}

#toggle-international-btn.active .arrow {
    transform: rotate(180deg);
}


.suggestions-box {
    position: absolute;
    top: 100%;
    left: 0;
    right: 0;
    z-index: 1050;
    background: white;
    border: 1px solid #ccc;
    border-top: none;
    max-height: 250px;
    overflow-y: auto;
    display: none;
}

.suggestions-box .list-group-item {
    cursor: pointer;
}

.suggestions-box .list-group-item:hover {
    background-color: #f1f1f1;
}

.flight-card {
  background: #fff;
  border: 1px solid #e5e5e5;
}

.small-form .form-label {
  font-size: 0.85rem; /* smaller labels */
}

.line-arrow {
    width: 80px;             /* length of the line */
    height: 2px;             /* thickness of the line */
    background: #ccc;        /* line color */
    position: relative;
    margin: 4px auto;
}

.line-arrow::after {
    content: '';
    position: absolute;
    right: 0;                /* arrow at the end */
    top: 50%;
    transform: translateY(-50%);
    width: 0;
    height: 0;
    border-top: 5px solid transparent;
    border-bottom: 5px solid transparent;
    border-left: 10px solid #ccc;  /* arrow color */
}

.list-airline-logo {
    width: 100px;           
    height: 100px;          
    object-fit: contain;     
    background-color: #fff; 
    display: inline-block;  
    vertical-align: middle; 
    transition: transform 0.3s ease, box-shadow 0.3s ease; /* smooth hover */
}

.list-airline-logo:hover {
    transform: scale(1.1);          /* slightly enlarge */
    box-shadow: 0 4px 10px rgba(0,0,0,0.15); /* subtle shadow */
}

</style>
</head>
<body>
      @if (session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: "{{ session('success') }}",
                showConfirmButton: true,
                timer: 2500
            });
        </script>
      @endif
    @if (session('error'))
        <script>
            Swal.fire({
            title: 'Login Denied',
            text: "{{ session('error') }}",
            icon: 'error',
            timer : 10000,
            confirmButtonText: 'OK'
        });
        </script>
    @endif

    @if(session('autherror'))
        <script>
          Swal.fire({
            text: "{{ session('error') }}",
            icon: 'error',
            timer : 10000,
            confirmButtonText: 'OK'
        });
        </script>
    @endif

    @include('user.partials.navbar')
    @yield('content')
    
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const logoWrapper = document.querySelector('.logo-wrapper');
    const logo = document.getElementById('navbarLogo');

    if (localStorage.getItem('logoTransition') === 'true') {
      localStorage.removeItem('logoTransition'); // clear flag after first load

      // Initial fake position (simulate welcome state)
      logoWrapper.style.transform = 'scale(2.5)';
      logoWrapper.style.opacity = '0';
      logoWrapper.style.transition = 'all 0.8s ease-out';

      setTimeout(() => {
        logoWrapper.style.transform = 'scale(1)';
        logoWrapper.style.opacity = '1';
      }, 100); // slight delay so transform kicks in
    }
  });

  
</script>
 

    <!-- Bootstrap JS + Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>  
@stack('scripts')
</body>
</html>