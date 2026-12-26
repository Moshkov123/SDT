<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Company extends Model
{
    /** @use HasFactory<\Database\Factories\CompanyFactory> */
    use HasFactory;

       use HasFactory;

    protected $fillable = ['name', 'address', 'email', 'phone'];

    protected $hidden = ['created_at', 'updated_at'];

    public function tourRoutes()
    {
        return $this->hasMany(TourRoute::class, 'companies_id');
    }
}
