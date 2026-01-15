@extends('layouts.admin')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="text-primary">Matatus</h2>
        <a href="{{ route('admin.matatus.create') }}" class="btn btn-success">
            <i class="bi bi-plus-circle"></i> Add Matatu
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-striped table-bordered">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Plate Number</th>
                <th>Type</th>
                <th>Capacity</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($matatus as $matatu)
                <tr>
                    <td>{{ $matatu->id }}</td>
                    <td>{{ $matatu->plate_number }}</td>
                    <td>{{ $matatu->type }}</td>
                    <td>{{ $matatu->capacity }}</td>
                    <td>
                        <a href="{{ route('admin.matatus.edit', $matatu) }}" class="btn btn-primary btn-sm">
                            <i class="bi bi-pencil-square"></i> Edit
                        </a>
                        <form action="{{ route('admin.matatus.destroy', $matatu) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Are you sure you want to delete this matatu?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">
                                <i class="bi bi-trash3"></i> Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
