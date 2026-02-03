<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Result extends Model
{
    protected $table = 'result';
    public $timestamps = false;

    protected $fillable = [
        'date',
        'workorder_id',
    ];

    protected $casts = [
        'date' => 'datetime',
    ];

    public function workorder()
    {
        return $this->belongsTo(Workorder::class, 'workorder_id');
    }
}
