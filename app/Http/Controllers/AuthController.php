<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;

class AuthController extends Controller
{
    // 1. REGISTER NEW COMPANY (Becomes SuperAdmin)
    public function registerCompany(Request $request)
    {
        $request->validate([
            'company_name' => 'required',
            'company_code' => 'required|unique:companies,code', // e.g., 'london'
            'email' => 'required|email|unique:users',
            'password' => 'required'
        ]);

        return DB::transaction(function () use ($request) {
            // A. Create Company
            $company = Company::create([
                'name' => $request->company_name,
                'code' => $request->company_code
            ]);

            // B. Create User linked to Company
            $user = User::create([
                'name' => 'Owner',
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'company_id' => $company->id
            ]);

            // C. Assign 'super_admin' Role (Ensure Role exists first)
            // Note: In production, seed roles. Here we create if missing.
            $role = Role::firstOrCreate(['name' => 'super_admin']);
            $user->assignRole($role);

            return response()->json(['message' => 'Company Registered!', 'company_code' => $company->code]);
        });
    }

    // 2. CENTRAL LOGIN (Public)
    public function login(Request $request)
    {
        $request->validate([
            'company_code' => 'required',
            'email' => 'required',
            'password' => 'required'
        ]);

        // Find Company
        $company = Company::where('code', $request->company_code)->first();
        if (!$company) return response()->json(['message' => 'Invalid Company Code'], 404);

        // Find User inside that Company
        $user = User::where('company_id', $company->id)
                    ->where('email', $request->email)
                    ->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Invalid Credentials'], 401);
        }

        $token = $user->createToken('api')->plainTextToken;

        return response()->json([
            'token' => $token,
            'role' => $user->getRoleNames(),
            'redirect' => '/dashboard'
        ]);
    }
    
    // 3. ADD NEW USER (Driver, Mechanic, Admin)
    // Only logged in SuperAdmins/Admins can do this
    // 3. ADD NEW USER (Driver, Mechanic, Admin)
    public function addUser(Request $request) 
    {
        // 1. VALIDATION
        // 'unique:users,email' -> Checks DB. If email exists, sends 422 Error automatically.
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email', 
            'password' => 'required',
            'role' => 'required|in:admin,driver,mechanic'
        ]);
        
        // 2. CREATE USER
        // The Trait automatically adds 'company_id' based on the logged-in SuperAdmin
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);
        
        // 3. ASSIGN ROLE (THE FIX)
        // We force 'guard_name' => 'web' to prevent the Sanctum error
        $role = Role::firstOrCreate([
            'name' => $request->role, 
            'guard_name' => 'web' 
        ]);
        
        $user->assignRole($role);
        
        return response()->json(['message' => 'User created successfully!']);
    }
}