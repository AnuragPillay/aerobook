<nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
    <div class="sb-sidenav-menu">
        <div class="nav">
            <div class="sb-sidenav-menu-heading ">Core adjustments</div>
            <a class="nav-link fs-5 d-flex align-items-center {{ request()->is('admin/dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                <div class="sb-nav-link-icon me-3">
                    <i class="bi bi-house-door-fill fs-5"></i>
                </div>
            Dashboard
            </a>
            <a href="javascript:void(0);" class="nav-link fs-5 d-flex align-items-center load-table1" data-url="{{ route('admin.tables.users') }}">
                <div class="sb-nav-link-icon me-3"><i class="bi bi-people-fill fs-5"></i></div>
                    Users
            </a>
            <div class="sb-sidenav-menu-heading ">Flight Management</div>
            <a class="nav-link fs-5 d-flex align-items-center  load-table2" data-url="{{ route('admin.tables.airlines') }}" style="cursor: pointer">
                <div class="sb-nav-link-icon me-3"><i class="bi bi-building-fill-gear fs-5"></i></div>
                    Airlines
            </a>
            <a class="nav-link fs-5 d-flex align-items-center load-table3" data-url="{{ route('admin.tables.airports') }}" style="cursor: pointer">
                <div class="sb-nav-link-icon me-3"><i class="bi bi-airplane-fill fs-5"></i></div>
                  Airports
            </a>
            <a class="nav-link fs-5 d-flex align-items-center load-table4" data-url="{{ route('admin.tables.flights') }}" style="cursor: pointer">
                <div class="sb-nav-link-icon me-3"><i class="bi bi-send-check-fill fs-5"></i></div>
                    Flights
            </a>
            <div class="sb-sidenav-menu-heading ">Reservations</div>
            <a class="nav-link fs-5 d-flex align-items-center load-table5" data-url="{{ route('admin.tables.bookings') }}" style="cursor: pointer">
                <div class="sb-nav-link-icon me-3"><i class="bi bi-calendar3 fs-5"></i></div>
                    Bookings
            </a>
            <a class="nav-link fs-5 d-flex align-items-center" href="{{ url('admin/dashboard') }}">
                <div class="sb-nav-link-icon me-3"><i class="bi bi-cash-coin fs-5"></i></div>
                    Payments
            </a>
            
            </div>
        </div>
        <div class="sb-sidenav-footer">
            <div class="small">Logged in as:</div>
                Super Admin
        </div>
    </div>
</nav>      