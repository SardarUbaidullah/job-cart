@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Services</h1>
        <a href="{{ route('services.create') }}" class="btn btn-primary">Create New Service</a>
    </div>

    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Price</th>
                    <th>Duration</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($services as $service)
                <tr>
                    <td>{{ $service->name }}</td>
                    <td>{{ $service->description ?: 'N/A' }}</td>
                    <td>${{ number_format($service->price, 2) }}</td>
                    <td>{{ $service->duration_minutes }} minutes</td>
                    <td>
                        <div class="btn-group">
                            <a href="{{ route('services.edit', $service) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('services.destroy', $service) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger"
                                    onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach

                @if($services->isEmpty())
                <tr>
                    <td colspan="5" class="text-center">No services found.</td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection
