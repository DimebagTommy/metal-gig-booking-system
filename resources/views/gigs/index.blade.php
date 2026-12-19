@extends('layouts.master')

@section('content')

    <h1>Gigs</h1>

    <button class="btn btn-primary mb-3">Add Gig</button>

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Gig</th>
                <th>Venue</th>
                <th>Date</th>
                <th>Price</th>
                <th>Tickets Left</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        </tbody>
    </table>

@endsection