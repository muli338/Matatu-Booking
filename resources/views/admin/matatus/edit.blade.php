@extends('layouts.admin')

@section('content')
<div class="container">
    <h2 class="text-primary mb-3">Edit Matatu</h2>

    <form action="{{ route('admin.matatus.update', $matatu) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="plate_number" class="form-label">Plate Number</label>
            <input type="text" name="plate_number" class="form-control" value="{{ $matatu->plate_number }}" required>
        </div>

        <div class="mb-3">
            <label for="type" class="form-label">Type</label>
            <input type="text" name="type" class="form-control" value="{{ $matatu->type }}" required>
        </div>

        <div class="mb-3">
            <label for="capacity" class="form-label">Capacity</label>
            <input type="number" name="capacity" class="form-control" value="{{ $matatu->capacity }}" required>
        </div>

        <button class="btn btn-primary"><i class="bi bi-save"></i> Update</button>
        <a href="{{ route('admin.matatus.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
