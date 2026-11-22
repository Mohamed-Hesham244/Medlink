<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class customer extends Model
{
    use SoftDeletes, HasFactory;

    public function invoices()
    {
        return $this->hasMany(invoice::class)->orderBy('id' , 'desc');
    }


    public function payments()
    {
        return $this->hasMany(payment::class)->orderBy('id' , 'desc');
    }

}