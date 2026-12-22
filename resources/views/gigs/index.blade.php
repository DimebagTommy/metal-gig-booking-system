@extends('layouts.master')

@section('content')
    <h1>Gigs</h1>

    <a href="{{ route('gigs.create') }}" class="btn btn-primary mb-3">Add Gig</a>

    <form action="{{ route('gigs.index') }}" method="GET" class="row mb-3">

        <div class="col-md-4">
            <label class="form-label">Filter by Venue</label>

            <select name="venue_id" class="form-select">
                <option value="">All Venues</option>

                @foreach ($venues as $venue)
                    <option value="{{ $venue->id }}" @selected(request('venue_id') == $venue->id)>
                        {{ $venue->name }}
                    </option>
                @endforeach

            </select>
        </div>

        <div class="col-md-4">
            <label class="form-label">Sort By</label>

            <select name="sort" class="form-select">
                <option value="date_asc" @selected(request('sort') == 'date_asc')>
                    Earliest Date
                </option>

                <option value="date_desc" @selected(request('sort') == 'date_desc')>
                    Latest Date
                </option>

                <option value="price_asc" @selected(request('sort') == 'price_asc')>
                    Lowest Price
                </option>

                <option value="price_desc" @selected(request('sort') == 'price_desc')>
                    Highest Price
                </option>
            </select>
        </div>

        <div class="col-md-4 d-flex align-items-end gap-2">
            <button type="submit" class="btn btn-primary">Apply</button>

            <a href="{{ route('gigs.index') }}" class="btn btn-secondary">Reset</a>
        </div>

    </form>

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
            @forelse ($gigs as $gig)
                <tr>
                    <td>{{ $gig->name }}</td>
                    <td>{{ $gig->venue->name }}</td>
                    <td>{{ $gig->starts_at }}</td>
                    <td>€{{ $gig->ticket_price }}</td>
                    <td>
                        @if ($gig->tickets_left <= 0)
                            <span class="badge bg-danger">Sold Out</span>
                        @elseif ($gig->tickets_left <= 10)
                            <span class="badge bg-warning text-dark">
                                Only {{ $gig->tickets_left }} left!
                            </span>
                        @else
                            <span class="badge bg-success">
                                {{ $gig->tickets_left }} available
                            </span>
                        @endif
                    </td>

                    <td>
                        <a href="{{ route('gigs.show', $gig->id) }}" class="btn btn-info btn-sm">View</a>

                        <a href="{{ route('gigs.edit', $gig->id) }}" class="btn btn-warning btn-sm">Edit</a>

                        <form action="{{ route('gigs.destroy', $gig->id) }}" method="POST" class="d-inline"
                            onsubmit="return confirm('Are you sure you want to delete this gig?');">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>

                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">No gigs available.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
