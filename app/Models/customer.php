<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class customer extends Model
{
    public $incrementing = false;
    protected $primaryKey = 'kodecustomer';
    public function alamats(){
        return $this->hasMany(alamat::class, 'kodecustomer', 'kodecustomer');
    }
}
