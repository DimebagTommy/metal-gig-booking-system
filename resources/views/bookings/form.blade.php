<div class="mb-3">
    <label class="form-label">Gig</label>

    <select name="gig_id" class="form-select" required>
        <option value="">Select a gig</option>

        @foreach ($gigs as $gig)
            <option value="{{ $gig->id }}"
                @selected(old('gig_id', $booking->gig_id ?? '') == $gig->id)>
                {{ $gig->name }}
            </option>
        @endforeach

    </select>
</div>

<div class="mb-3">
    <label class="form-label">Customer Name</label>
    <input type="text" name="customer_name" class="form-control"
        value="{{ old('customer_name', $booking->customer_name ?? '') }}" required>
</div>

<div class="mb-3">
    <label class="form-label">Email</label>
    <input type="email" name="email" class="form-control"
        value="{{ old('email', $booking->email ?? '') }}" required>
</div>

<div class="mb-3">
    <label class="form-label">Ticket Quantity</label>
    <input type="number" name="quantity" class="form-control" min="1"
        value="{{ old('quantity', $booking->quantity ?? 1) }}" required>
</div>