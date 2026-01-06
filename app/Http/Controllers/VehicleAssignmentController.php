<?php
namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\User;
use App\Models\VehicleAssignment;
use Illuminate\Http\Request;

class VehicleAssignmentController extends Controller
{
    public function assign(Request $request)
    {
        // 1. VALIDATION
        $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            // Check if this ID exists in 'users' table
            'driver_id'  => 'required|exists:users,id' 
        ]);

        // 2. FIND DATA
        // The Trait ensures we only find OUR company's vehicle/user
        $vehicle = Vehicle::find($request->vehicle_id);
        $driver  = User::find($request->driver_id);

        if (!$vehicle || !$driver) {
            return response()->json(['message' => 'Vehicle or Driver not found.'], 404);
        }

        // 3. ASSIGN
        // Check if already assigned (Optional safety)
        $exists = VehicleAssignment::where('vehicle_id', $vehicle->id)
                                   ->whereNull('unassigned_at') // Currently active
                                   ->exists();
        
        if ($exists) {
            return response()->json(['message' => 'Vehicle is already assigned!'], 400);
        }

        VehicleAssignment::create([
            'vehicle_id' => $vehicle->id,
            'driver_id'  => $driver->id, // This is the User ID
            'assigned_at' => now(),
            // company_id is auto-added by Trait
        ]);

        return response()->json(['message' => 'Driver assigned successfully!']);
    }
}