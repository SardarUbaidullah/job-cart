@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>Job Cart Details</h4>
                    <span class="badge
                        @if($jobCart->status == 'pending') bg-warning
                        @elseif($jobCart->status == 'in_progress') bg-info
                        @else bg-success @endif">
                        {{ ucfirst($jobCart->status) }}
                    </span>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Vehicle Information</h5>
                            <p><strong>Vehicle Name:</strong> {{ $jobCart->vehicle_name }}</p>
                            <p><strong>Vehicle Number:</strong> {{ $jobCart->vehicle_number }}</p>
                            <p><strong>Mileage:</strong> {{ number_format($jobCart->vehicle_mileage) }} km</p>
                        </div>

                        <div class="col-md-6">
                            <h5>Customer Information</h5>
                            <p><strong>Name:</strong> {{ $jobCart->customer_name }}</p>
                            <p><strong>Email:</strong> {{ $jobCart->customer_email }}</p>
                            <p><strong>Phone:</strong> {{ $jobCart->customer_number }}</p>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-12">
                            <h5>Issue Description</h5>
                            <p>{{ $jobCart->issue_description }}</p>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-12">
                            <h5>Selected Services</h5>
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Service Name</th>
                                        <th>Price</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($jobCart->services_list as $service)
                                    <tr>
                                        <td>{{ $service->name }}</td>
                                        <td>${{ number_format($service->price, 2) }}</td>
                                    </tr>
                                    @endforeach
                                    <tr class="table-primary">
                                        <td><strong>Total Amount</strong></td>
                                        <td><strong>${{ number_format($jobCart->total_amount, 2) }}</strong></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="mt-3">
                        <a href="{{ route('job-carts.edit', $jobCart) }}" class="btn btn-primary">Edit</a>
                        <a href="{{ route('job-carts.index') }}" class="btn btn-secondary">Back to List</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
