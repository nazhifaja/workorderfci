<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Workorder extends Model
{
    protected $table = 'workorders';
    public $timestamps = false;

    protected $fillable = [
        'lot_number',
        'end_products_id',
        'formula_id',
    ];

    public function endProduct()
    {
        return $this->belongsTo(Product::class, 'end_products_id');
    }

    public function formula()
    {
        return $this->belongsTo(Formulasi::class, 'formula_id');
    }

    public function items()
    {
        return $this->hasMany(WorkorderItem::class, 'workorder_id');
    }

    public function transfers()
    {
        return $this->hasMany(WarehouseTransfer::class, 'workorder_id');
    }

    public function release()
    {
        return $this->hasOne(Release::class, 'workorder_id');
    }

    public function result()
    {
        return $this->hasOne(Result::class, 'workorder_id');
    }
}
