<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Invoice extends Model
{
    use HasFactory, HasUuid, SoftDeletes;

    protected $primaryKey = 'uuid';
    public $incrementing = false;
    protected $keyType = 'string';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'client_id',
        'invoice_number',
        'issue_date',
        'due_date',
        'status',
        'currency_code',
        'sub_total',
        'tax_rate',
        'tax_amount',
        'total_amount',
        'notes',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'issue_date' => 'date',
            'due_date' => 'date',
            'sub_total' => 'decimal:2',
            'tax_rate' => 'decimal:2',
            'tax_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class, 'client_id', 'uuid');
    }

    public function items(): HasMany
    {
        return $this->hasMany(InvoiceItem::class, 'invoice_id', 'uuid');
    }

    /**
     * Calculate totals before saving the invoice.
     */
    protected static function booted(): void
    {
        static::saving(function (self $invoice) {
            // Only calculate if items exist (handle edge cases)
            if ($invoice->exists && $invoice->items()->exists()) {
                // We will recalculate based on DB items to ensure accuracy
                // This logic might need an Observer if you want perfect real-time accuracy
                // But for now, we rely on the form passed values or we calculate here.
            }

            // Note: Since we are using Repeater with relationship,
            // the items are saved AFTER the invoice is saved.
            // So the BEST place to calculate totals is in an Observer or a hook in the Resource.
            // But for simplicity, let's leave the logic in the Resource for now.
        });
    }
}
