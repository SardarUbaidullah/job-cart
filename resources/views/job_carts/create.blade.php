@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4>Create New Job Cart</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('job-carts.store') }}" method="POST" id="jobCartForm">
                        @csrf

                        <div class="row">
                            <div class="col-md-6">
                                <h5>Vehicle Information</h5>
                                <div class="mb-3">
                                    <label class="form-label">Vehicle Name *</label>
                                    <input type="text" class="form-control" name="vehicle_name" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Vehicle Number *</label>
                                    <input type="text" class="form-control" name="vehicle_number" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Vehicle Mileage *</label>
                                    <input type="number" class="form-control" name="vehicle_mileage" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <h5>Customer Information</h5>
                                <div class="mb-3">
                                    <label class="form-label">Customer Name *</label>
                                    <input type="text" class="form-control" name="customer_name" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Customer Email *</label>
                                    <input type="email" class="form-control" name="customer_email" required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Customer Phone *</label>
                                    <input type="text" class="form-control" name="customer_number" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Issue Description *</label>
                                    <textarea class="form-control" name="issue_description" rows="4" required></textarea>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <label class="form-label mb-0">Select Services *</label>
                                    <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addServiceModal">
                                        + Add New Service
                                    </button>
                                </div>
                                <div id="services-container" style="max-height: 200px; overflow-y: auto; border: 1px solid #ddd; padding: 10px;">
                                    @foreach($services as $service)
                                    <div class="form-check">
                                        <input class="form-check-input service-checkbox" type="checkbox"
                                            name="services[]" value="{{ $service->id }}"
                                            id="service_{{ $service->id }}" data-price="{{ $service->price }}">
                                        <label class="form-check-label" for="service_{{ $service->id }}">
                                            {{ $service->name }} - ${{ number_format($service->price, 2) }}
                                        </label>
                                    </div>
                                    @endforeach
                                </div>
                                <div class="mt-2">
                                    <strong>Total Amount: $<span id="totalAmount">0.00</span></strong>
                                </div>
                            </div>
                        </div>

                        <div class="mt-3">
                            <button type="submit" class="btn btn-primary">Create Job Cart</button>
                            <a href="{{ route('job-carts.index') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Service Modal -->
<div class="modal fade" id="addServiceModal" tabindex="-1" aria-labelledby="addServiceModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addServiceModalLabel">Add New Service</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="addServiceForm">
                    @csrf
                    <div class="mb-3">
                        <label for="service_name" class="form-label">Service Name *</label>
                        <input type="text" class="form-control" id="service_name" name="name" required>
                    </div>

                    <div class="mb-3">
                        <label for="service_description" class="form-label">Description</label>
                        <textarea class="form-control" id="service_description" name="description" rows="3"></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="service_price" class="form-label">Price ($) *</label>
                                <input type="number" step="0.01" class="form-control" id="service_price" name="price" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="service_duration" class="form-label">Duration (minutes) *</label>
                                <input type="number" class="form-control" id="service_duration" name="duration_minutes" value="60" required>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="saveServiceBtn">Save Service</button>
            </div>
        </div>
    </div>
</div>


<script>
document.addEventListener('DOMContentLoaded', function() {
    // Calculate total amount
    function calculateTotal() {
        let total = 0;
        document.querySelectorAll('.service-checkbox:checked').forEach(checkbox => {
            total += parseFloat(checkbox.dataset.price);
        });
        document.getElementById('totalAmount').textContent = total.toFixed(2);
    }

    // Attach event listeners to service checkboxes
    document.querySelectorAll('.service-checkbox').forEach(checkbox => {
        checkbox.addEventListener('change', calculateTotal);
    });

    // Initial calculation
    calculateTotal();

    // Handle service form submission
    document.getElementById('saveServiceBtn').addEventListener('click', function() {
        const form = document.getElementById('addServiceForm');
        const formData = new FormData(form);

        // Simple validation
        const serviceName = document.getElementById('service_name').value;
        const servicePrice = document.getElementById('service_price').value;

        if (!serviceName || !servicePrice) {
            alert('Please fill in all required fields');
            return;
        }

        // Show loading state
        const saveBtn = this;
        saveBtn.disabled = true;
        saveBtn.textContent = 'Saving...';

        fetch('{{ route("job-carts.add-service") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Add new service to the list
                const servicesContainer = document.getElementById('services-container');
                const serviceId = data.service.id;

                const newServiceHtml = `
                    <div class="form-check">
                        <input class="form-check-input service-checkbox" type="checkbox"
                            name="services[]" value="${serviceId}"
                            id="service_${serviceId}" data-price="${data.service.price}" checked>
                        <label class="form-check-label" for="service_${serviceId}">
                            ${data.service.name} - $${parseFloat(data.service.price).toFixed(2)}
                        </label>
                    </div>
                `;

                servicesContainer.innerHTML += newServiceHtml;
                const newCheckbox = document.getElementById('service_' + serviceId);
                newCheckbox.addEventListener('change', calculateTotal);
                calculateTotal();
                const modal = bootstrap.Modal.getInstance(document.getElementById('addServiceModal'));
                modal.hide();
                form.reset();


            } else {
                alert('Error adding service');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error adding service');
        })
        .finally(() => {
            saveBtn.disabled = false;
            saveBtn.textContent = 'Save Service';
        });
    });

    // Reset modal when closed
    document.getElementById('addServiceModal').addEventListener('hidden.bs.modal', function () {
        document.getElementById('addServiceForm').reset();
    });
});
</script>

@endsection

