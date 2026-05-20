<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class alamat extends Model
{
    use HasFactory;

    public function customers(){
        return $this->BelongsTo('App\Models\customer', 'kodecustomer');
    }
}
