<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class item extends Model
{
        use SoftDeletes,HasFactory;

        public function d_invoices(){
        return $this->hasMany(d_invoice::class);
       } 

}
