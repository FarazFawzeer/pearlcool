<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentItem extends Model
{
    public $timestamps = false;

    protected $fillable = ['position', 'description', 'unit_price', 'quantity', 'unit', 'amount'];

    protected $casts = [
        'unit_price' => 'float',
        'quantity' => 'float',
        'amount' => 'float',
    ];

    public function isFixed(): bool
    {
        return $this->unit_price === null;
    }

    /** "12 Meter", "2", or "-" for fixed amounts. */
    public function quantityLabel(): string
    {
        if ($this->isFixed() || $this->quantity === null) {
            return '-';
        }

        return trim(money_plain($this->quantity).' '.($this->unit ?? ''));
    }
}
