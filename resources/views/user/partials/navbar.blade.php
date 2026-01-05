<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm fixed-top  ">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <a class="navbar-brand d-flex align-items-center text-primary fw-bold" href="{{ url('/user/home') }}">
              <div class="logo-wrapper">
                <img src="{{ asset('images/animations/logo-removebg.png') }}" alt="AeroBook Logo" class="nav-logo" height="75px" width="75px" >
              </div>
              <span class="brand-text ms-1">AeroBook</span>
            </a>
            <ul class="navbar-nav mx-auto gap-5">
              <li class="nav-item">
                  <a class="nav-link text-dark fw-semibold" href="{{ url('/user/home') }}">Home</a>
              </li>
              <li class="nav-item">
                @auth
                  <a class="nav-link text-dark fw-semibold" href="{{ url('/user/flights') }}">Flights</a>
                @else
                  <a href="javascript:void(0);" 
                      class="nav-link text-dark fw-semibold"
                      onclick="openLoginModal()">Flights</a>
                @endauth
              </li>
              <li class="nav-item">
                @auth
                  <a class="nav-link text-dark fw-semibold" href="{{ url('/user/about') }}">About</a>
                @else
                  <a href="javascript:void(0);" 
                      class="nav-link text-dark fw-semibold"
                      onclick="openLoginModal()">About</a>
                @endauth
              </li>
              <li class="nav-item">
                @auth
                  <a class="nav-link text-dark fw-semibold" href="{{ url('/user/contact') }}">Contact</a>
                @else
                  <a href="javascript:void(0);" 
                      class="nav-link text-dark fw-semibold"
                      onclick="openLoginModal()">Contact</a>
                @endauth
              </li>
            </ul>
        <div class="d-flex align-items-center gap-4">
            <a href="#" class="text-dark text-decoration-none d-flex align-items-center">
                <i class="bi bi-headset me-1"></i>
                Customer Service
            </a>
            @guest
                <div class="dropdown custom-dropdown">
                    <button class="btn  dropdown-toggle d-flex align-items-center gap-2" type="button" id="authDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="background: linear-gradient(to right, #091540, #1E2A78);color:whitesmoke">
                        <i class="bi bi-person-circle me-1"></i> Login/Register
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end mt-2 shadow-sm" aria-labelledby="authDropdown">
                        <li>
                            <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#loginModal">
                                <i class="bi bi-box-arrow-in-right me-2"></i> Login
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#registrationModal">
                                <i class="bi bi-person-plus me-2"></i> Register
                            </a>
                        </li>
                    </ul>
                </div>
            @else

          <div class="dropdown custom-dropdown">
              <button class="btn dropdown-toggle d-flex align-items-center gap-2"
                      type="button"
                      id="userDropdown"
                      data-bs-toggle="dropdown"
                      aria-expanded="false"
                      style="background: linear-gradient(to right, #091540, #1E2A78); color: whitesmoke">
                  <i class="bi bi-person-circle me-1"></i>
                  {{ Auth::user()->name }}
              </button>
              <ul class="dropdown-menu dropdown-menu-end mt-2 shadow-sm" aria-labelledby="userDropdown">
                  <li>
                      <a class="dropdown-item" href="{{ route('profile') }}">
                          <i class="bi bi-person-fill me-2"></i> Profile
                      </a>
                  </li>
                  <li><hr class="dropdown-divider"></li>
                  <li>
                      <form method="POST" action="{{ route('user.logout') }}">
                          @csrf
                          <button type="submit" class="dropdown-item text-danger">
                              <i class="fas fa-sign-out-alt me-2"></i> Logout
                          </button>
                      </form>
                  </li>
              </ul>
          </div>

            @endguest
        </div>
        </div>
    </nav>


    <!-- Login Modal -->
<div class="modal fade" id="loginModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">

      <form method="POST" action="{{ route('login.post') }}">
        @csrf

        <div class="modal-header">
          <h3 class="modal-title" id="loginModalLabel"><i class="bi bi-person-bounding-box me-3 zoom-pulse"></i>Login</h3>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">

          <!-- Email -->
          <div class="mb-3">
            <label for="loginEmail" class="form-label">Email address</label>
            <input type="email" name="email" class="form-control" id="loginEmail" required>
          </div>

          <!-- Password -->
          <div class="mb-3">
            <label for="loginPassword" class="form-label">Password</label>
            <input type="password" name="password" class="form-control" id="loginPassword" required>
          </div>

        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-success ">Login<i class="bi bi-box-arrow-in-right ms-2"></i></button>
          <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
        </div>

      </form>

    </div>
  </div>
</div>

<!-- Registration Modal -->
<div class="modal fade" id="registrationModal" data-bs-keyboard="false" data-bs-backdrop="static" tabindex="-1" aria-labelledby="registerModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">

      <form method="POST" action="{{ route('register.post') }}">
        @csrf

        <div class="modal-header">
          <h3 class="modal-title" id="registerModalLabel"><i class="bi bi-person-bounding-box me-4 zoom-pulse"></i>User Registration</h3>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">

          <!-- Name -->
          <div class="mb-3">
            <label for="registerName" class="form-label">Full Name</label>
            <input type="text" name="name" class="form-control" id="registerName" required>
          </div>

          <!-- Email -->
          <div class="mb-3">
            <label for="registerEmail" class="form-label">Email address</label>
            <input type="email" name="email" class="form-control" id="registerEmail" required>
          </div>

          <!-- Phone -->
          <div class="mb-3">
            <label for="phone" class="form-label">Phone Number</label>
            <input type="number" name="phone" class="form-control" id="phone" required>
          </div>


          <!-- Password -->
          <div class="mb-3">
            <label for="registerPassword" class="form-label">Password</label>
            <input type="password" name="password" class="form-control" id="registerPassword" required>
          </div>

          <!-- Confirm Password -->
          <div class="mb-3">
            <label for="registerPasswordConfirmation" class="form-label">Confirm Password</label>
            <input type="password" name="password_confirmation" class="form-control" id="password_confirmation" required>
          </div>

        </div>

        <div class="modal-footer">
          <button class="takeoff-btn">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="white"
              viewBox="0 0 512 512" class="takeoff-icon">
                <path d="M480.1 239.2c-3.8-14.8-18.9-23.6-33.7-19.8l-103 26-158.5-95.4-27.1 7.3 
                    72.1 102.4-99.8 25.2-52.3-57.9-36.5 9.3 43.7 91.1 80.4-20.3 
                    160.1 41.4c3.6.9 7.4 1.3 11.1 1.3 4.5 0 9-.6 13.3-1.8l115.4-29.1c14.8-3.8 
                    23.6-18.9 19.8-33.7zM32 416h448v32H32z"/>
            </svg>
            Register
          </button>
          <button type="button" class="btn btn-danger" data-bs-dismiss="modal" style="padding: 10px 10px">Close</button>
        </div>

      </form>

    </div>
  </div>
</div>