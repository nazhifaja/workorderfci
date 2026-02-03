<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WarehouseTransferItem extends Model
{
    protected $table = 'warehouse_transfer_items';
    public $timestamps = false;

    protected $fillable = [
        'warehouse_transfer_id',
        'product_id',
        'sent_qty',
        'workorder_item_id',
    ];

    public function transfer()
    {
        return $this->belongsTo(WarehouseTransfer::class, 'warehouse_transfer_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function workorderItem()
    {
        return $this->belongsTo(WorkorderItem::class, 'workorder_item_id');
    }
}
