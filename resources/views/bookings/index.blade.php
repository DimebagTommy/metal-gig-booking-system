@extends('layouts.master')

@section('content')

    <h1>Bookings</h1>

    <a href="{{ route('bookings.create') }}" class="btn btn-primary mb-3">Add Booking</a>

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Gig</th>
                <th>Customer Name</th>
                <th>Email</th>
                <th>Quantity</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($bookings as $booking)
                <tr>
                    <td>{{ $booking->gig->name }}</td>
                    <td>{{ $booking->customer_name }}</td>
                    <td>{{ $booking->email }}</td>
                    <td>{{ $booking->quantity }}</td>

                    <td>
                        <a href="{{ route('bookings.show', $booking->id) }}" class="btn btn-info btn-sm">View</a>

                        <a href="{{ route('bookings.edit', $booking->id) }}" class="btn btn-warning btn-sm">Edit</a>

                        <form action="{{ route('bookings.destroy', $booking->id) }}"
                            method="POST" class="d-inline"
                            onsubmit="return confirm('Are you sure you want to delete this booking?');">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>

                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">No bookings available.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

@endsection