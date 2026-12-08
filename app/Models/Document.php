<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Document extends Model
{
    public const TYPES = [
        'invoice' => ['label' => 'Invoice', 'plural' => 'Invoices', 'title' => 'INVOICE', 'icon' => 'bx-receipt', 'slug' => 'invoices'],
        'quotation' => ['label' => 'Quotation', 'plural' => 'Quotations', 'title' => 'QUOTATION', 'icon' => 'bx-file', 'slug' => 'quotations'],
        'warranty' => ['label' => 'Warranty Card', 'plural' => 'Warranty Cards', 'title' => 'WARRANTY CARD', 'icon' => 'bx-shield-quarter', 'slug' => 'warranty'],
    ];

    protected $fillable = [
        'type', 'number', 'customer_id', 'customer_name', 'customer_phone', 'customer_address',
        'issue_date', 'valid_until', 'unit_warranty_years', 'compressor_warranty_years',
        'unit_warranty_until', 'compressor_warranty_until',
        'subtotal', 'discount', 'advance', 'total', 'notes', 'source_id',
    ];

    protected $casts = [
        'issue_date' => 'date',
        'valid_until' => 'date',
        'unit_warranty_until' => 'date',
        'compressor_warranty_until' => 'date',
        'subtotal' => 'float',
        'discount' => 'float',
        'advance' => 'float',
        'total' => 'float',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(DocumentItem::class)->orderBy('position');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function source(): BelongsTo
    {
        return $this->belongsTo(Document::class, 'source_id');
    }

    public function derived(): HasMany
    {
        return $this->hasMany(Document::class, 'source_id');
    }

    public function scopeOfType(Builder $q, string $type): Builder
    {
        return $q->where('type', $type);
    }

    public function scopeSearch(Builder $q, ?string $term): Builder
    {
        if (! $term = trim((string) $term)) {
            return $q;
        }

        return $q->where(function ($q) use ($term) {
            $q->where('customer_name', 'like', "%{$term}%")
                ->orWhere('number', 'like', "%{$term}%")
                ->orWhere('customer_phone', 'like', "%{$term}%")
                ->orWhereHas('items', fn ($i) => $i->where('description', 'like', "%{$term}%"));
        });
    }

    public function meta(string $key): string
    {
        return self::TYPES[$this->type][$key];
    }

    public function isWarranty(): bool
    {
        return $this->type === 'warranty';
    }

    public function balance(): float
    {
        return max(0, $this->total - $this->advance);
    }

    public function fileName(): string
    {
        $name = preg_replace('/[^A-Za-z0-9]+/', '-', $this->customer_name);

        return trim("{$this->number}-{$name}", '-').'.pdf';
    }

    /**
     * Reserve the next number for a type (e.g. INV-0013) and advance the counter.
     * Skips numbers that already exist, so edits in Settings can never clash.
     */
    public static function nextNumber(string $type, bool $reserve = false): string
    {
        return DB::transaction(function () use ($type, $reserve) {
            $prefix = Setting::get("{$type}_prefix", '');
            $next = max(1, (int) Setting::get("{$type}_next", 1));

            do {
                $number = $prefix.str_pad((string) $next, 4, '0', STR_PAD_LEFT);
                $exists = self::where('number', $number)->exists();
                if ($exists) {
                    $next++;
                }
            } while ($exists);

            if ($reserve) {
                Setting::put(["{$type}_next" => (string) ($next + 1)]);
            }

            return $number;
        });
    }
}
