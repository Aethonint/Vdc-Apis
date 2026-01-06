<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToCompany; // <--- Impor

class Vehicle extends Model
{
     use BelongsToCompany;
     protected $fillable = ['registration_number', 'make', 'model', 'company_id'];
}
