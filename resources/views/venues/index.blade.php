@extends('layouts.master')

@section('content')

    <h1>Venues</h1>

    <a href="{{ route('venues.create') }}" class="btn btn-primary mb-3">Add Venue</a>

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Name</th>
                <th>Location</th>
                <th>Capacity</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($venues as $venue)
                <tr>
                    <td>{{ $venue->name }}</td>
                    <td>{{ $venue->location }}</td>
                    <td>{{ $venue->capacity }}</td>

                    <td>
                        <a href="{{ route('venues.show', $venue->id) }}" class="btn btn-info btn-sm">View</a>

                        <a href="{{ route('venues.edit', $venue->id) }}" class="btn btn-warning btn-sm">Edit</a>

                        <form action="{{ route('venues.destroy', $venue->id) }}"
                            method="POST" class="d-inline"
                            onsubmit="return confirm('Are you sure you want to delete this venue?');">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">No venues available.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

@endsection