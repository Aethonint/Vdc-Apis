<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // GET /api/users
    public function index()
    {
        // The Trait automatically adds "WHERE company_id = X"
        // It will also hide the Password field automatically.
        return User::all();
    }
    // Add this method inside your class
public function drivers()
{
    // ❌ OLD (Caused Error): Looks for a physical column named 'role'
    // ->where('role', 'driver') 

    // ✅ NEW (Spatie Way): Queries the separate roles table correctly
    $drivers = User::where('company_id', auth()->user()->company_id)
                   ->role('driver') // <--- This uses Spatie's relationship
                   ->get(['id', 'name', 'email']); 

    return response()->json($drivers);
}
}