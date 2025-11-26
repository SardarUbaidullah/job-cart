<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class JobCart extends Model
{
    use HasFactory;

    protected $fillable = [
        'vehicle_name',
        'vehicle_number',
        'vehicle_mileage',
        'customer_name',
        'customer_email',
        'customer_number',
        'issue_description',
        'selected_services',
        'total_amount',
        'status'
    ];

    public function getServicesListAttribute()
    {
        if (!$this->selected_services) {
            return collect();
        }

        $serviceIds = json_decode($this->selected_services, true);
        return Service::whereIn('id', $serviceIds)->get();
    }
}
