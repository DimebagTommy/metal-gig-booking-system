@extends('layouts.master')

@section('content')

    <h1>Add Gig</h1>

    <form action="{{ route('gigs.store') }}" method="POST">

        @csrf

        <div class="mb-3">
            <label class="form-label">Gig Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Venue</label>
            <select name="venue_id" class="form-select" required>
                <option value="">Select a venue</option>

                @foreach ($venues as $venue)
                    <option value="{{ $venue->id }}">
                        {{ $venue->name }}
                    </option>
                @endforeach

            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Bands</label>
            <input type="text" name="bands" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Genre</label>
            <input type="text" name="genre" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Date and Time</label>
            <input type="datetime-local" name="starts_at" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Ticket Price (€)</label>
            <input type="number" name="ticket_price" class="form-control" step="0.01" min="0" required>
        </div>

        <button type="submit" class="btn btn-success">Save Gig</button>

        <a href="{{ route('gigs.index') }}" class="btn btn-secondary">Cancel</a>

    </form>

@endsection