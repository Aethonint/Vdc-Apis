<?php
namespace App\Traits;

use App\Models\Company;
use Illuminate\Database\Eloquent\Builder;

trait BelongsToCompany
{
    protected static function bootBelongsToCompany()
    {
        // 1. FILTER: Add the scope ALWAYS, but check Auth INSIDE the function
        static::addGlobalScope('company', function (Builder $builder) {
            // This code runs right before the SQL query is sent to the DB.
            // By this time, the user is definitely logged in.
            if (auth()->check() && auth()->user()->company_id) {
                $builder->where('company_id', auth()->user()->company_id);
            }
        });

        // 2. SAVE: Automatically add company_id when creating new data
        static::creating(function ($model) {
            if (auth()->check() && auth()->user()->company_id) {
                $model->company_id = auth()->user()->company_id;
            }
        });
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}