<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryDisposal extends Model
{
    protected $table = 'inventory_disposals';
    
    protected $fillable = [
        'inventory_id',
        'disposal_type',
        'other_description',
        'quantity_disposed',
        'disposed_by',
        'disposed_at',
    ];

    protected $casts = [
        'disposed_at' => 'datetime',
    ];

    public function inventory()
    {
        return $this->belongsTo(Inventory::class);
    }

    public function disposedBy()
    {
        return $this->belongsTo(User::class, 'disposed_by');
    }
}
