<div class="mb-3">
    <label class="form-label">Venue Name</label>
    <input type="text" name="name" class="form-control"
        value="{{ old('name', $venue->name ?? '') }}" required>
</div>

<div class="mb-3">
    <label class="form-label">Location</label>
    <input type="text" name="location" class="form-control"
        value="{{ old('location', $venue->location ?? '') }}" required>
</div>

<div class="mb-3">
    <label class="form-label">Capacity</label>
    <input type="number" name="capacity" class="form-control" min="1"
        value="{{ old('capacity', $venue->capacity ?? '') }}" required>
</div>