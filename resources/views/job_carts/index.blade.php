@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Job Carts</h1>
        <a href="{{ route('job-carts.create') }}" class="btn btn-primary">Create New Job Cart</a>
    </div>

    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Vehicle</th>
                    <th>Customer</th>
                    <th>Services</th>
                    <th>Total Amount</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($jobCarts as $jobCart)
                <tr>
                    <td>
                        <strong>{{ $jobCart->vehicle_name }}</strong><br>
                        {{ $jobCart->vehicle_number }}<br>
                        {{ number_format($jobCart->vehicle_mileage) }} km
                    </td>
                    <td>
                        <strong>{{ $jobCart->customer_name }}</strong><br>
                        {{ $jobCart->customer_email }}<br>
                        {{ $jobCart->customer_number }}
                    </td>
                    <td>
                        @foreach($jobCart->services_list as $service)
                            <span class="badge bg-secondary">{{ $service->name }}</span>
                        @endforeach
                    </td>
                    <td>${{ number_format($jobCart->total_amount, 2) }}</td>
                    <td>
                        <span class="badge
                            @if($jobCart->status == 'pending') bg-warning
                            @elseif($jobCart->status == 'in_progress') bg-info
                            @else bg-success @endif">
                            {{ ucfirst($jobCart->status) }}
                        </span>
                    </td>
                    <td>
                        <div class="btn-group">
                            <a href="{{ route('job-carts.show', $jobCart) }}" class="btn btn-sm btn-info">View</a>
                            <a href="{{ route('job-carts.edit', $jobCart) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('job-carts.destroy', $jobCart) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger"
                                    onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach

                @if($jobCarts->isEmpty())
                <tr>
                    <td colspan="6" class="text-center">No job carts found.</td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection
