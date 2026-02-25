<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Depenser extends Model
{
    public function user(){
        return $this->belongsTo(User::class);
    }
    public function apayer(){
        return $this->belongsTo(Apayer::class);
    }
    public function colocation(){
        return $this->belongsTo(Colocation::class);
    }
    public function categorie(){
        return $this->belongsTo(Categorie::class);
    }
}
