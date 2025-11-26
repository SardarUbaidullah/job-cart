@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Edit Job Cart</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('job-carts.update', $jobCart) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6">
                                <h5>Vehicle Information</h5>
                                <div class="mb-3">
                                    <label class="form-label">Vehicle Name</label>
                                    <input type="text" class="form-control" name="vehicle_name"
                                        value="{{ $jobCart->vehicle_name }}" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Vehicle Number</label>
                                    <input type="text" class="form-control" name="vehicle_number"
                                        value="{{ $jobCart->vehicle_number }}" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Vehicle Mileage</label>
                                    <input type="number" class="form-control" name="vehicle_mileage"
                                        value="{{ $jobCart->vehicle_mileage }}" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <h5>Customer Information</h5>
                                <div class="mb-3">
                                    <label class="form-label">Customer Name</label>
                                    <input type="text" class="form-control" name="customer_name"
                                        value="{{ $jobCart->customer_name }}" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Customer Email</label>
                                    <input type="email" class="form-control" name="customer_email"
                                        value="{{ $jobCart->customer_email }}" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Customer Phone</label>
                                    <input type="text" class="form-control" name="customer_number"
                                        value="{{ $jobCart->customer_number }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Issue Description</label>
                                    <textarea class="form-control" name="issue_description" rows="4" required>{{ $jobCart->issue_description }}</textarea>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Status</label>
                                    <select class="form-control" name="status" required>
                                        <option value="pending" {{ $jobCart->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="in_progress" {{ $jobCart->status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                        <option value="completed" {{ $jobCart->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Select Services</label>
                                    <div style="max-height: 200px; overflow-y: auto; border: 1px solid #ddd; padding: 10px;">
                                        @foreach($services as $service)
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox"
                                                name="services[]" value="{{ $service->id }}"
                                                id="service_{{ $service->id }}"
                                                {{ in_array($service->id, $selectedServices) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="service_{{ $service->id }}">
                                                {{ $service->name }} - ${{ number_format($service->price, 2) }}
                                            </label>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="d-grid">
                                    <a href="{{ route('services.create') }}" class="btn btn-outline-primary">
                                        Add New Service
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="mt-3">
                            <button type="submit" class="btn btn-primary">Update Job Cart</button>
                            <a href="{{ route('job-carts.index') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
