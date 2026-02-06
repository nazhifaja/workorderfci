<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Formulasi extends Model
{
    protected $table = 'formulasi';
    public $timestamps = false;

    protected $fillable = [
        'version',
        'note',
    ];

    public function items()
    {
        return $this->hasMany(FormulationItem::class, 'formulation_id');
    }
}
