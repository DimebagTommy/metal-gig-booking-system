@extends('layouts.master')

@section('content')

    <h1>{{ $gig->name }}</h1>

    <div class="card mb-3">
        <div class="card-body">

            <p><strong>Venue:</strong> {{ $gig->venue->name }}</p>

            <p><strong>Bands:</strong> {{ $gig->bands }}</p>

            <p><strong>Genre:</strong> {{ $gig->genre }}</p>

            <p><strong>Date and Time:</strong> {{ $gig->starts_at }}</p>

            <p><strong>Ticket Price:</strong> €{{ $gig->ticket_price }}</p>

            <p><strong>Tickets Left:</strong>
                {{ $gig->venue->capacity - $gig->bookings->sum('quantity') }}
            </p>

        </div>
    </div>

    <a href="{{ route('gigs.index') }}" class="btn btn-secondary">Back</a>

@endsection