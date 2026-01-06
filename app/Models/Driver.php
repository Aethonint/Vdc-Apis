<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\BelongsToCompany; // <--- Impor

class Driver extends Model
{
    use BelongsToCompany;
}
