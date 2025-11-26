<?php

namespace App\Http\Controllers;

use App\Models\JobCart;
use App\Models\Service;
use Illuminate\Http\Request;

class JobCartController extends Controller
{
    public function index()
    {
        $jobCarts = JobCart::latest()->get();
        return view('job_carts.index', compact('jobCarts'));
    }

   public function create()
{
    $services = Service::where('is_active', true)->get();
    return view('job_carts.create', compact('services'));
}

public function store(Request $request)
{
    $request->validate([
        'vehicle_name' => 'required|string|max:255',
        'vehicle_number' => 'required|string|max:20',
        'vehicle_mileage' => 'required|integer|min:0',
        'customer_name' => 'required|string|max:255',
        'customer_email' => 'required|email',
        'customer_number' => 'required|string|max:20',
        'issue_description' => 'required|string',
        'services' => 'required|array',
        'services.*' => 'exists:services,id'
    ]);

    $selectedServices = $request->services;
    $totalAmount = Service::whereIn('id', $selectedServices)->sum('price');

    JobCart::create([
        'vehicle_name' => $request->vehicle_name,
        'vehicle_number' => $request->vehicle_number,
        'vehicle_mileage' => $request->vehicle_mileage,
        'customer_name' => $request->customer_name,
        'customer_email' => $request->customer_email,
        'customer_number' => $request->customer_number,
        'issue_description' => $request->issue_description,
        'selected_services' => json_encode($selectedServices),
        'total_amount' => $totalAmount,
        'status' => 'pending'
    ]);

    return redirect()->route('job-carts.index')
        ->with('success', 'Job cart created successfully.');
}

// Add this new method to handle service creation from modal
public function addService(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'price' => 'required|numeric|min:0',
        'duration_minutes' => 'required|integer|min:1'
    ]);

    $service = Service::create($request->all());

    return response()->json([
        'success' => true,
        'service' => [
            'id' => $service->id,
            'name' => $service->name,
            'price' => $service->price,
            'description' => $service->description
        ]
    ]);
}

    public function show(JobCart $jobCart)
    {
        return view('job_carts.show', compact('jobCart'));
    }

    public function edit(JobCart $jobCart)
    {
        $services = Service::where('is_active', true)->get();
        $selectedServices = json_decode($jobCart->selected_services, true) ?? [];
        return view('job_carts.edit', compact('jobCart', 'services', 'selectedServices'));
    }

    public function update(Request $request, JobCart $jobCart)
    {
        $request->validate([
            'vehicle_name' => 'required|string|max:255',
            'vehicle_number' => 'required|string|max:20',
            'vehicle_mileage' => 'required|integer|min:0',
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email',
            'customer_number' => 'required|string|max:20',
            'issue_description' => 'required|string',
            'services' => 'required|array',
            'services.*' => 'exists:services,id',
            'status' => 'required|in:pending,in_progress,completed'
        ]);

        $selectedServices = $request->services;
        $totalAmount = Service::whereIn('id', $selectedServices)->sum('price');

        $jobCart->update([
            'vehicle_name' => $request->vehicle_name,
            'vehicle_number' => $request->vehicle_number,
            'vehicle_mileage' => $request->vehicle_mileage,
            'customer_name' => $request->customer_name,
            'customer_email' => $request->customer_email,
            'customer_number' => $request->customer_number,
            'issue_description' => $request->issue_description,
            'selected_services' => json_encode($selectedServices),
            'total_amount' => $totalAmount,
            'status' => $request->status
        ]);

        return redirect()->route('job-carts.index')
            ->with('success', 'Job cart updated successfully.');
    }

    public function destroy(JobCart $jobCart)
    {
        $jobCart->delete();
        return redirect()->route('job-carts.index')
            ->with('success', 'Job cart deleted successfully.');
    }
}
