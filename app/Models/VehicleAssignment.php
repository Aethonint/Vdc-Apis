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

  // ✅ FIX: Explicitly tell Laravel to use 'driver_id'
    public function user()
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    // Vehicle seems correct if your DB column is 'vehicle_id'
    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class, 'vehicle_id');
    }
}