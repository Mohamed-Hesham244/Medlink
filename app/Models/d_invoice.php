<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class d_invoice extends Model
{
        use SoftDeletes;

        public function items(){
        return $this->belongsTo(item::class, 'item_id','id');
       } 

       public function invoice(){
        return $this->belongsTo(invoice::class);
       } 



}
