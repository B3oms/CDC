<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    protected $table = 'inventory';

    protected $fillable = [
        'item_id',
        'quantity',
        'expiration_date',
        'box_code',
    ];

    protected $casts = [
        'expiration_date' => 'datetime',
    ];

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function disposals()
    {
        return $this->hasMany(InventoryDisposal::class);
    }

    /**
     * Stock that is still on hand and tied to an existing item.
     * Disposed (qty 0) and deleted items are excluded.
     */
    public function scopeAvailable($query)
    {
        return $query->where('quantity', '>', 0)->whereHas('item');
    }

    public function scopeExpiringWithin($query, int $days = 30)
    {
        return $query->available()
            ->whereNotNull('expiration_date')
            ->whereDate('expiration_date', '<=', now()->addDays($days));
    }
}