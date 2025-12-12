<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lamp extends Model
{
    protected $fillable = [ 'name', 'status' ];

    public function histories()
    {
        return $this->hasMany(History::class);
    }
}
