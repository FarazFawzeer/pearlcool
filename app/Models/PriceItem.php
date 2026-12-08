<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PriceItem extends Model
{
    protected $fillable = ['name', 'price', 'unit'];

    protected $casts = ['price' => 'float'];
}
