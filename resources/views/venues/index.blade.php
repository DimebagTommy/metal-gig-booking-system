@extends('layouts.master')

@section('content')

    <h1>Venues</h1>

    <button class="btn btn-primary mb-3">Add Venue</button>

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Venue</th>
                <th>Location</th>
                <th>Capacity</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        </tbody>
    </table>

@endsection