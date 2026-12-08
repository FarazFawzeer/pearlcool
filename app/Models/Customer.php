<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    protected $fillable = ['name', 'phone', 'address'];

    public function documents(): HasMany
    {
        return $this->hasMany(Document::class)->latest('issue_date')->latest('id');
    }

    public function getInitialsAttribute(): string
    {
        $words = preg_split('/\s+/', trim($this->name)) ?: [];
        $letters = array_map(fn ($w) => mb_substr($w, 0, 1), array_slice($words, 0, 2));

        return mb_strtoupper(implode('', $letters)) ?: '?';
    }

    /** Find the matching customer (same name + phone) or create one. */
    public static function remember(string $name, ?string $phone, ?string $address): self
    {
        $name = trim($name);
        $phone = $phone ? trim($phone) : null;

        $customer = self::query()
            ->where('name', $name)
            ->when($phone, fn ($q) => $q->where(fn ($q) => $q->where('phone', $phone)->orWhereNull('phone')))
            ->first();

        if (! $customer) {
            return self::create(['name' => $name, 'phone' => $phone, 'address' => $address]);
        }

        $customer->fill(array_filter(['phone' => $phone, 'address' => $address]))->save();

        return $customer;
    }
}
