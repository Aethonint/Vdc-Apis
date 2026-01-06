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
}