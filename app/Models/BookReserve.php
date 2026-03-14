<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookReserve extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'email',
        'item_name',
        'pickup_date'
    ];
}
