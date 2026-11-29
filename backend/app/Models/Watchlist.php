<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Watchlist extends Model
{
    protected $fillable = ['user_id', 'film_id', 'status'];

    public function film(): BelongsTo
    {
        return $this->belongsTo(Film::class);
    }
}