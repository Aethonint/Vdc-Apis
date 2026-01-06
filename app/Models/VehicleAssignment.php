<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToCompany;

class VehicleAssignment extends Model
{
    use BelongsToCompany;

    protected $fillable = [
        'company_id',
        'vehicle_id',
        'driver_id',
        'assigned_at',
        'unassigned_at'
    ];

    // RELATIONSHIPS
    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    // Fix: The 'driver' is actually a 'User'
    public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id');
    }
}