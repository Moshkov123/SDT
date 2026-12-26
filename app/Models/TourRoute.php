<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TourRoute extends Model
{
    /** @use HasFactory<\Database\Factories\TourRouteFactory> */
    use HasFactory;

    public function post(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
