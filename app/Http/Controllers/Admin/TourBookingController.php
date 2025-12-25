<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TourBooking;
use Illuminate\Http\Request;

class TourBookingController extends Controller
{
    public function index()
    {
        $bookings = TourBooking::all();
        return view('admin.bookings.index', compact('bookings'));
    }

    public function create()
    {
        return view('admin.bookings.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'       => 'required',
            'email'      => 'required|email',
            'phone'      => 'required',
            'destination'=> 'required',
            'date'       => 'required',
            'persons'    => 'required|numeric',
            'message'    => 'nullable'
        ]);

        TourBooking::create($request->all());

        return redirect()->route('admin.bookings.index')->with('success', 'Booking Created Successfully');
    }

    public function edit($id)
    {
        $booking = TourBooking::findOrFail($id);
        return view('admin.bookings.edit', compact('booking'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name'       => 'required',
            'email'      => 'required|email',
            'phone'      => 'required',
            'destination'=> 'required',
            'date'       => 'required',
            'persons'    => 'required|numeric',
            'message'    => 'nullable'
        ]);

        $booking = TourBooking::findOrFail($id);
        $booking->update($request->all());

        return redirect()->route('admin.bookings.index')->with('success', 'Booking Updated Successfully');
    }

    public function destroy($id)
    {
        $booking = TourBooking::findOrFail($id);
        $booking->delete();

        return redirect()->route('admin.bookings.index')->with('success', 'Booking Deleted Successfully');
    }
}
