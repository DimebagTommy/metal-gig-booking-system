@extends('layouts.master')

@section('content')

    <h1>Add Booking</h1>

    <form action="{{ route('bookings.store') }}" method="POST">

        @csrf

        @include('bookings.form')

        <button type="submit" class="btn btn-success">Save Booking</button>

        <a href="{{ route('bookings.index') }}" class="btn btn-secondary">Cancel</a>

    </form>

@endsection