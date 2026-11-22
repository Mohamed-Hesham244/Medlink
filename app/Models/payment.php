<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class payment extends Model
{
        use SoftDeletes,HasFactory;


        public function customer(){
        return $this->belongsTo(customer::class);
       } 
        public function user(){
        return $this->belongsTo(User::class);
       } 


}
