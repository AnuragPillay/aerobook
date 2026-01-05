<?php

use App\Http\Controllers\AuthController;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\StripeController;
use App\Http\Controllers\UserProfileController;


Route::get('/', function () {
    return view('welcome');
});
Route::get('login')->name('login');
Route::get('registration')->name('registration');

Route::get('/user/home',[AuthController::class, 'index'])->name('user.home');

Route::get('/user/about',[AuthController::class, 'AboutPage']);
Route::get('/user/contact',[AuthController::class, 'ContactPage']);


Route::middleware(['auth','is_admin','prevent-back-history'])->group(function () {
    Route::get('/admin/dashboard',[AuthController::class, 'adminDashboard'])->name('admin.dashboard');
    Route::get('/admin/today-flights', [AdminController::class, 'todayFlights'])->name('admin.todayFlights');


    Route::get('/admin/tables/users', [AdminController::class, 'usersPage'])->name('admin.tables.users');
    Route::post('/admin/users/store',[AdminController::class, 'User_store'])->name('admin.users.store');
    Route::post('/admin/users/update', [AdminController::class, 'User_update'])->name('admin.users.update');
    Route::delete('/admin/users/delete/{id}', [AdminController::class, 'User_delete'])->name('admin.users.delete');

    Route::get('/admin/tables/airlines', [AdminController::class, 'airlinesPage'])->name('admin.tables.airlines');
    Route::post('/admin/airlines/store',[AdminController::class, 'Airline_store'])->name('admin.airlines.store');
    Route::post('/admin/airlines/update/{id}', [AdminController::class, 'Airline_update'])->name('admin.airlines.update');
    Route::delete('/admin/airlines/delete/{id}', [AdminController::class, 'Airline_delete'])->name('admin.airlines.delete');

    Route::get('/admin/tables/airports',[AdminController::class, 'airportsPage'])->name('admin.tables.airports');
    Route::post('/admin/airports/store',[AdminController::class, 'Airport_store'])->name('admin.airports.store');
    Route::post('/admin/airports/update/{airport_id}', [AdminController::class, 'Airport_update']);
    Route::delete('/admin/airports/delete/{airport_id}', [AdminController::class, 'Airport_delete'])->name('admin.airports.delete');

    Route::get('/admin/tables/flights',[AdminController::class, 'flightsPage'])->name('admin.tables.flights'); 
    Route::post('/admin/flights/store', [AdminController::class, 'Flightstore'])->name('admin.flights.store');
    Route::patch('/admin/flights/{flight}/delay', [AdminController::class, 'Flightdelay'])->name('admin.flights.delay');
    Route::patch('/admin/flights/{flight}/cancel', [AdminController::class, 'Flightcancel'])->name('admin.flights.cancel');

    Route::get('/admin/tables/bookings',[AdminController::class, 'bookingsPage'])->name('admin.tables.bookings'); 

    Route::get('/admin/flights/filter', [AdminController::class, 'filterByDate'])->name('admin.flights.filter');
   
 
});

Route::middleware(['auth'])->group(function () {
    Route::get('/user/flights', [UserController::class, 'flightsPage'])->name('flights.search'); 
    Route::post('/bookings/store', [UserController::class, 'booking_store'])->name('bookings.store');
    Route::get('/user/payments/{booking_id}',[UserController::class, 'paymentsPage'])->name('payments.show');

    Route::post('/create-checkout-session/{booking_id}', [StripeController::class, 'createSession'])->name('stripe.session');
    Route::get('/payment/success/{booking_id}', [StripeController::class, 'success'])->name('payment.success');
    Route::get('/payment/cancel/{booking_id}', [StripeController::class, 'cancel'])->name('payment.cancel');
    
});

Route::middleware(['auth'])->group(function () {

    Route::get('/profile', [UserProfileController::class, 'index'])->name('profile');

    Route::post('/profile/update', [UserProfileController::class, 'updateProfile'])->name('profile.update');

    Route::post('/profile/password', [UserProfileController::class, 'updatePassword'])->name('profile.password');

    Route::get('/ticket/download/{booking_id}', [UserProfileController::class, 'downloadTicket'])->name('ticket.download');

});



Route::get('/search-airports', [UserController::class, 'searchAirports'])->name('airports.search');




Route::post('post-login',[AuthController::class, 'login'])->name('login.post');
Route::post('post-register',[AuthController::class, 'register'])->name('register.post');
Route::get('logout',[AuthController::class, 'adminlogout'])->name('logout');
Route::post('/logout',[AuthController::class, 'userlogout'])->name('user.logout');









