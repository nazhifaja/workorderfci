<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormulationItem extends Model
{
    protected $table = 'formulation_items';

    protected $fillable = [
        'formulation_id',
        'product_id',
        'quantity',
        'note',
    ];

    public function formulation()
    {
        return $this->belongsTo(Formulasi::class, 'formulation_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
