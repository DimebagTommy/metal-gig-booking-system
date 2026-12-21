@extends('layouts.master')

@section('content')

    <h1>Edit Booking</h1>

    <form action="{{ route('bookings.update', $booking->id) }}" method="POST">

        @csrf
        @method('PUT')

        @include('bookings.form')

        <button type="submit" class="btn btn-success">Update Booking</button>

        <a href="{{ route('bookings.index') }}" class="btn btn-secondary">Cancel</a>

    </form>

@endsection