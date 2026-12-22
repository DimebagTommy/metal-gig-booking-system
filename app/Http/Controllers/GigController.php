<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Gig;
use App\Models\Venue;

class GigController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Gig::with(['venue', 'bookings']);

        if ($request->filled('venue_id')) {
            $query->where('venue_id', $request->venue_id);
        }

        switch ($request->sort) {
            case 'price_asc':
                $query->orderBy('ticket_price', 'asc');
                break;

            case 'price_desc':
                $query->orderBy('ticket_price', 'desc');
                break;

            case 'date_desc':
                $query->orderBy('starts_at', 'desc');
                break;

            default:
                $query->orderBy('starts_at', 'asc');
        }

        $gigs = $query->get();
        $venues = Venue::all();

        return view('gigs.index', compact('gigs', 'venues'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $venues = Venue::all();
        return view('gigs.create', compact('venues'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'venue_id' => 'required|exists:venues,id',
            'bands' => 'required|string|max:255',
            'genre' => 'required|string|max:255',
            'starts_at' => 'required|date',
            'ticket_price' => 'required|numeric|min:0',
        ]);

        Gig::create($validated);

        return redirect()->route('gigs.index')->with('success', 'Gig created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $gig = Gig::findOrFail($id);

        return view('gigs.show', compact('gig'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $gig = Gig::findOrFail($id);
        $venues = Venue::all();

        return view('gigs.edit', compact('gig', 'venues'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $gig = Gig::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'venue_id' => 'required|exists:venues,id',
            'bands' => 'required|string|max:255',
            'genre' => 'required|string|max:255',
            'starts_at' => 'required|date',
            'ticket_price' => 'required|numeric|min:0',
        ]);

        $venue = Venue::findOrFail($validated['venue_id']);

        $bookedTickets = $gig->bookings()->sum('quantity');

        if ($venue->capacity < $bookedTickets) {
            return back()
                ->withInput()
                ->with('error', 'The selected venue is too small for the existing ' . $bookedTickets . ' booked tickets.');
        }

        $gig->update($validated);

        return redirect()->route('gigs.index')->with('success', 'Gig updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $gig = Gig::findOrFail($id);

        if ($gig->bookings()->exists()) {
            return redirect()->route('gigs.index')->with('error', 'Cannot delete a gig with existing bookings.');
        }

        $gig->delete();

        return redirect()->route('gigs.index')->with('success', 'Gig deleted successfully.');
    }
}
