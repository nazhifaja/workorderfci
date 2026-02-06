<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WarehouseTransfer extends Model
{
    protected $table = 'warehouse_transfer';
    public $timestamps = false;

    protected $fillable = [
        'date',
        'from_rack_id',
        'to_rack_id',
        'reference',
        'workorder_id',
    ];

    protected $casts = [
        'date' => 'datetime',
    ];

    public function workorder()
    {
        return $this->belongsTo(Workorder::class, 'workorder_id');
    }

    public function fromRack()
    {
        return $this->belongsTo(Rack::class, 'from_rack_id');
    }

    public function toRack()
    {
        return $this->belongsTo(Rack::class, 'to_rack_id');
    }

    public function items()
    {
        return $this->hasMany(WarehouseTransferItem::class, 'warehouse_transfer_id');
    }
}
