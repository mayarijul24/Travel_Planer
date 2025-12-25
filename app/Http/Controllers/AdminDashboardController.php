<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Agent;
use App\Models\Package;
use App\Models\Hotel;
use App\Models\Destination;
use App\Models\TourBooking;

class AdminDashboardController extends Controller
{
    public function index()
    {
       
        if (!session('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        return view('admin.dashboard', [
            'users'        => User::count(),
            'agents'       => Agent::count(),
            'package'      => Package::count(),
            'hotel'        => Hotel::count(),
            'destinations' => Destination::count(),
            'bookings'  => TourBooking::count(),
        ]);
    }
}