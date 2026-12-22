<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Gig;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with('gig')->get();

        return view('bookings.index', compact('bookings'));
    }

    public function create()
    {
        $gigs = Gig::all();

        return view('bookings.create', compact('gigs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'gig_id' => 'required|exists:gigs,id',
            'customer_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'quantity' => 'required|integer|min:1',
        ]);

        $gig = Gig::findOrFail($validated['gig_id']);

        if ($validated['quantity'] > $gig->tickets_left) {
            return back()
                ->withInput()
                ->with('error', 'Not enough tickets available. Only ' . $gig->tickets_left . ' tickets remaining.');
        }

        Booking::create($validated);

        return redirect()->route('bookings.index')->with('success', 'Booking created successfully.');
    }

    public function show(string $id)
    {
        $booking = Booking::findOrFail($id);

        return view('bookings.show', compact('booking'));
    }

    public function edit(string $id)
    {
        $booking = Booking::findOrFail($id);
        $gigs = Gig::all();

        return view('bookings.edit', compact('booking', 'gigs'));
    }

    public function update(Request $request, string $id)
    {
        $booking = Booking::findOrFail($id);

        $validated = $request->validate([
            'gig_id' => 'required|exists:gigs,id',
            'customer_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'quantity' => 'required|integer|min:1',
        ]);

        $gig = Gig::findOrFail($validated['gig_id']);

        $availableTickets = $gig->tickets_left;

        if ($booking->gig_id == $gig->id) {
            $availableTickets += $booking->quantity;
        }

        if ($validated['quantity'] > $availableTickets) {
            return back()
                ->withInput()
                ->with('error', 'Not enough tickets available. Maximum allowed: ' . $availableTickets);
        }

        $booking->update($validated);

        return redirect()->route('bookings.index')->with('success', 'Booking updated successfully.');
    }

    public function destroy(string $id)
    {
        $booking = Booking::findOrFail($id);

        $booking->delete();

        return redirect()->route('bookings.index')->with('success', 'Booking deleted successfully.');
    }
}
