<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TourBooking;

class TourBookingController extends Controller
{
    public function index()
    {
        return view('tour-booking');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:100',
            'email'       => 'required|email',
            'phone'       => 'required',
            'destination' => 'required',
            'price'       => 'readonly',
            'date'        => 'required|date',
            'persons'     => 'required|numeric|min:1',
        ]);

        TourBooking::create($request->all());

        return back()->with('success', 'Your tour has been booked successfully!');
    }
}
