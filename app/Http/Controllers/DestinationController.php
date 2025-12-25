<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Destination;

class DestinationController extends Controller
{
    public function getDestinations()
    {
        return response()->json(Destination::all());
    }

    public function showDestinations()
    {
        return view('destinations');
    }
    public function showBookingForm(Request $request)
{
    $destinations = Destination::all(); 
    return view('tour-booking', [
        'destinations' => $destinations, 
        'selectedDestination' => $request->destination,
        'selectedPrice' => $request->price
    ]);
}


}
