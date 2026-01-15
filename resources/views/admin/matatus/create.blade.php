@extends('layouts.admin')

@section('content')
<div class="container">
    <h2 class="text-primary mb-3">Add New Matatu</h2>

    <form action="{{ route('admin.matatus.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="plate_number" class="form-label">Plate Number</label>
            <input type="text" name="plate_number" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="type" class="form-label">Type</label>
            <input type="text" name="type" class="form-control" placeholder="e.g. 14-seater, minibus" required>
        </div>

        <div class="mb-3">
            <label for="capacity" class="form-label">Capacity</label>
            <input type="number" name="capacity" class="form-control" required>
        </div>

        <button class="btn btn-success"><i class="bi bi-save"></i> Save</button>
        <a href="{{ route('admin.matatus.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
