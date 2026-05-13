<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Location;

class LocationController extends Controller
{
    public function index()
    {
        return view('track');
    }

    // 🟢 Save location
    public function store(Request $request)
    {
        Location::create([
            'user_id' => 1, // demo (auth laga sakta hai)
            'latitude' => $request->lat,
            'longitude' => $request->lng
        ]);

        return response()->json(['status' => true]);
    }

    // 🔵 Get latest locations
    public function get()
    {
        return Location::latest()->take(10)->get();
    }
}