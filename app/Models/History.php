<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class History extends Model
{
    protected $fillable = ['lamp_id', 'status'];

    public function lamp()
    {
        return $this->belongsTo(Lamp::class);
    }
}
