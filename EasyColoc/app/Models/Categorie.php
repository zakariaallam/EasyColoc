<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categorie extends Model
{
    protected $fillable = ['name','colocation_id'];

    public function depender(){
        return $this->hasMany(Depenser::class);
    }
    public function colocation(){
        return $this->belongsTo(colocation::class);
    }
}
