@extends('layouts.master')

@section('content')

    <h1>{{ $venue->name }}</h1>

    <div class="card mb-3">
        <div class="card-body">

            <p><strong>Location:</strong> {{ $venue->location }}</p>

            <p><strong>Capacity:</strong> {{ $venue->capacity }}</p>

            <p><strong>Number of Gigs:</strong> {{ $venue->gigs->count() }}</p>

        </div>
    </div>

    <a href="{{ route('venues.index') }}" class="btn btn-secondary">Back</a>

@endsection