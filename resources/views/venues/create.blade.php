@extends('layouts.master')

@section('content')

    <h1>Add Venue</h1>

    <form action="{{ route('venues.store') }}" method="POST">

        @csrf

        @include('venues.form')

        <button type="submit" class="btn btn-success">Save Venue</button>

        <a href="{{ route('venues.index') }}" class="btn btn-secondary">Cancel</a>

    </form>

@endsection