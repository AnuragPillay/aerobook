<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Airline;
use App\Models\Flight;
use Carbon\Carbon;


class AuthController extends Controller
{

    public function index()
    {
        return view('user.home');
    }

    

    public function AboutPage(){
        return view('user.about');
    }

    public function ContactPage(){
        return view('user.contact');
    }

    public function adminDashboard(){

        $userCount = User::where('role','user')->count();
        $airlineCount = Airline::count();
        $flightCount = Flight::count();
        return view('admin.dashboard',compact('userCount','airlineCount','flightCount'));
        
    }
    
    public function register(Request $request) {

        $request->validate([
            'name' => 'required',
            'email'=>'required|email|unique:users',
            'phone'=>'required|numeric',
            'password'=>'required|confirmed|min:6',
            
        ]);

        $user=User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'phone'=>$request->phone,
            'password'=>Hash::make($request->password),
            'role' => 'user',
        ]);

        Auth::login($user);

        return back()->with('success','User Registration Successfull!');
    }

    public function login(Request $request) {
        $request->validate([
            'email'=>'required|email',
            'password'=>'required|min:6',
        ]);

        $credentials = $request->only('email','password');

        if(Auth::attempt($credentials)){
            $user = Auth::user();

            if($user->role === 'admin'){
                return redirect()->route('admin.dashboard')->with('success','Admin Login Successfull!');
            }else{
                return back()->with('success1','User Login Successfull!');
            }
        }else{
            return back()->with('error');
        }


    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('user.home');
    }

    public function adminlogout(Request $request) 
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    
        return redirect('/');
    }

    public function userlogout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    
        return redirect('/');
    }

}
