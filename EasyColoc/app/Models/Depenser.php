<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Depenser extends Model
{
    protected $fillable = ['user_id','categorie_id','colocation_id','titel','montant','date'];   

    public function user(){
        return $this->belongsTo(User::class);
    }
    public function apayers(){
        return $this->hasMany(Apayer::class);
    }
    public function colocation(){
        return $this->belongsTo(Colocation::class);
    }
    public function categorie(){
        return $this->belongsTo(Categorie::class);
    }
}
