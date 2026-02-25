<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Colocation extends Model
{
    public function adhesion(){
        return $this->belongsTo(Adhesion::class);
    }
    public function depenser(){
        return $this->belongsTo(Depenser::class);
    }
}
