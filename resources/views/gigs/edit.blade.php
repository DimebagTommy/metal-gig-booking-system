@extends('layouts.master')

@section('content')

    <h1>Edit Gig</h1>

    <form action="{{ route('gigs.update', $gig->id) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Gig Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $gig->name) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Venue</label>

            <select name="venue_id" class="form-select" required>

                @foreach ($venues as $venue)
                    <option value="{{ $venue->id }}"
                        @selected(old('venue_id', $gig->venue_id) == $venue->id)>
                        {{ $venue->name }}
                    </option>
                @endforeach

            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Bands</label>
            <input type="text" name="bands" class="form-control" value="{{ old('bands', $gig->bands) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Genre</label>
            <input type="text" name="genre" class="form-control" value="{{ old('genre', $gig->genre) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Date and Time</label>
            <input type="datetime-local" name="starts_at" class="form-control"
                value="{{ old('starts_at', date('Y-m-d\TH:i', strtotime($gig->starts_at))) }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Ticket Price (€)</label>
            <input type="number" name="ticket_price" class="form-control" step="0.01" min="0"
                value="{{ old('ticket_price', $gig->ticket_price) }}" required>
        </div>

        <button type="submit" class="btn btn-success">Update Gig</button>

        <a href="{{ route('gigs.index') }}" class="btn btn-secondary">Cancel</a>

    </form>

@endsection