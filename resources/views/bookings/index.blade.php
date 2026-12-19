@extends('layouts.master')

@section('content')

    <h1>Bookings</h1>

    <button class="btn btn-primary mb-3">Create Booking</button>

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Gig</th>
                <th>Customer</th>
                <th>Email</th>
                <th>Quantity</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        </tbody>
    </table>

@endsection