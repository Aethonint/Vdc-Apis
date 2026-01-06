<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    // GET: List all vehicles for MY company
    public function index()
    {
        // The Trait 'BelongsToCompany' automatically adds "WHERE company_id = ..."
        return Vehicle::all(); 
    }

    // POST: Add a new vehicle
    public function store(Request $request)
    {
        // 1. VALIDATION
        $validated = $request->validate([
            // Unique rule checks 'vehicles' table, column 'registration_number'
            'registration_number' => 'required|string|unique:vehicles,registration_number', 
            'make'                => 'required|string',
            'model'               => 'required|string',
            'year'                => 'nullable|integer|min:1990|max:' . (date('Y') + 1),
            'color'               => 'nullable|string',
            'status'              => 'in:active,maintenance,inactive'
        ]);

        // 2. CREATE
        // We don't need to manually add 'company_id'. 
        // The 'BelongsToCompany' Trait in your Vehicle Model detects the logged-in user 
        // and injects their company_id automatically.
        $vehicle = Vehicle::create($validated);

        return response()->json([
            'message' => 'Vehicle added successfully',
            'vehicle' => $vehicle
        ], 201);
    }

    // GET: Show single vehicle (Security check included via Trait)
    public function show($id)
    {
        // If I try to find ID 5 (which belongs to another company), 
        // the Trait will block it and return null.
        $vehicle = Vehicle::find($id);

        if (!$vehicle) {
            return response()->json(['message' => 'Vehicle not found or access denied'], 404);
        }

        return response()->json($vehicle);
    }
}