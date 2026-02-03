<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkorderItem extends Model
{
    protected $table = 'workorder_items';
    public $timestamps = false;

    protected $fillable = [
        'workorder_id',
        'product_id',
        'requested_qty',
        'note',
    ];

    public function workorder()
    {
        return $this->belongsTo(Workorder::class, 'workorder_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function transferItems()
    {
        return $this->hasMany(WarehouseTransferItem::class, 'workorder_item_id');
    }

    // Get total sent quantity for this item
    public function getTotalSentAttribute()
    {
        return $this->transferItems->sum('sent_qty');
    }

    // Get difference between requested and sent
    public function getDifferenceAttribute()
    {
        return $this->total_sent - $this->requested_qty;
    }
}
