@extends('layouts.master')

@section('content')

    <h1>Booking Details</h1>

    <div class="card mb-3">
        <div class="card-body">

            <p><strong>Gig:</strong> {{ $booking->gig->name }}</p>

            <p><strong>Customer:</strong> {{ $booking->customer_name }}</p>

            <p><strong>Email:</strong> {{ $booking->email }}</p>

            <p><strong>Ticket Quantity:</strong> {{ $booking->quantity }}</p>

            <p><strong>Total Price:</strong>
                €{{ number_format($booking->quantity * $booking->gig->ticket_price, 2) }}
            </p>

        </div>
    </div>

    <a href="{{ route('bookings.index') }}" class="btn btn-secondary">Back</a>

@endsection