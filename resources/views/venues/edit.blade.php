@extends('layouts.master')

@section('content')

    <h1>Edit Venue</h1>

    <form action="{{ route('venues.update', $venue->id) }}" method="POST">

        @csrf
        @method('PUT')

        @include('venues.form')

        <button type="submit" class="btn btn-success">Update Venue</button>

        <a href="{{ route('venues.index') }}" class="btn btn-secondary">Cancel</a>

    </form>

@endsection