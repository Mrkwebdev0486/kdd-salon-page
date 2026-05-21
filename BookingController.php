<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $bookings = Booking::all();

        return view('hair.index', compact('bookings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('hair.booking');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name'     => 'required',
            'email'         => 'required|email',
            'phone'         => 'required',
            'booking_date'  => 'required|date',
            'booking_time'  => 'required'
        ]);

        Booking::create($validated);

        return redirect()->route('bookings.index')
            ->with('success', 'Your appointment has been booked!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Booking $booking)
    {
        return view('hair.show', compact('booking'));
    }

    /**
     * Search bookings.
     */
    public function search(Request $request)
    {
        $query = $request->input('query');

        $bookings = Booking::where('full_name', 'like', "%{$query}%")
            ->orWhere('email', 'like', "%{$query}%")
            ->orWhere('phone', 'like', "%{$query}%")
            ->get();

        return view('hair.index', compact('bookings'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Booking $booking)
    {
        return view('hair.edit', compact('booking'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Booking $booking)
    {
        $validated = $request->validate([
            'booking_date'  => 'required|date',
            'booking_time'  => 'required'
        ]);

        $booking->update($validated);

        return redirect()->route('bookings.index')
            ->with('success', 'Your information was updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Booking $booking)
    {
        $booking->delete();

        return redirect()->route('bookings.index')
            ->with('success', 'Your appointment has been canceled!');
    }
}