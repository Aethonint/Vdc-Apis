<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\VehicleAssignment;
use Illuminate\Support\Facades\Auth;

class VehicleAssignmentController extends Controller
{
    // 1. GET ALL ASSIGNMENTS
    public function index()
    {
        // ✅ The 'with' function loads the relationships defined in the Model
        $assignments = VehicleAssignment::with(['user', 'vehicle'])
                        ->where('company_id', Auth::user()->company_id)
                       
                        ->latest()
                        ->get();

        return response()->json($assignments);
    }

    // 2. CREATE ASSIGNMENT
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'vehicle_id' => 'required|exists:vehicles,id',
        ]);

        // Check duplicates
        $exists = VehicleAssignment::where('vehicle_id', $request->vehicle_id)
                                   ->where('status', 'active')
                                   ->exists();
                                   
        if ($exists) {
            return response()->json(['message' => 'Vehicle is already assigned!'], 422);
        }

        $assignment = VehicleAssignment::create([
            'company_id' => Auth::user()->company_id,
            // ✅ Map the frontend 'user_id' to your database 'driver_id'
            'driver_id' => $request->user_id, 
            'vehicle_id' => $request->vehicle_id,
            'assigned_at' => now(),
            'status' => 'active'
        ]);

        return response()->json(['message' => 'Assigned successfully', 'data' => $assignment]);
    }

    // 3. UNASSIGN
    public function destroy($id)
    {
        $assignment = VehicleAssignment::where('company_id', Auth::user()->company_id)->find($id);

        if ($assignment) {
            $assignment->update(['status' => 'ended', 'ended_at' => now()]);
        }

        return response()->json(['message' => 'Unassigned successfully']);
    }
}