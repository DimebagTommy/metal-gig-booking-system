<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Venue;

class VenueController extends Controller
{
    public function index()
    {
        $venues = Venue::all();

        return view('venues.index', compact('venues'));
    }

    public function create()
    {
        return view('venues.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1',
        ]);

        Venue::create($validated);

        return redirect()->route('venues.index')->with('success', 'Venue created successfully.');
    }

    public function show(string $id)
    {
        $venue = Venue::findOrFail($id);

        return view('venues.show', compact('venue'));
    }

    public function edit(string $id)
    {
        $venue = Venue::findOrFail($id);

        return view('venues.edit', compact('venue'));
    }

    public function update(Request $request, string $id)
    {
        $venue = Venue::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1',
        ]);

        foreach ($venue->gigs as $gig) {
            $bookedTickets = $gig->bookings()->sum('quantity');

            if ($validated['capacity'] < $bookedTickets) {
                return back()
                    ->withInput()
                    ->with('error', 'Cannot reduce capacity below ' . $bookedTickets . ' because tickets have already been booked for ' . $gig->name . '.');
            }
        }

        $venue->update($validated);

        return redirect()->route('venues.index')->with('success', 'Venue updated successfully.');
    }

    public function destroy(string $id)
    {
        $venue = Venue::findOrFail($id);

        if ($venue->gigs()->exists()) {
            return redirect()->route('venues.index')->with('error', 'Cannot delete a venue with existing gigs.');
        }

        $venue->delete();

        return redirect()->route('venues.index')->with('success', 'Venue deleted successfully.');
    }
}
