<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    // fields we can fill
    protected $fillable = ['name', 'price', 'stock'];
}