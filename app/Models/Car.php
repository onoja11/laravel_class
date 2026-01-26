<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    use HasFactory;
    protected $fillable = [
        'model',
        'plate_no',
        'description',
        'price',
        'rate',
        'user_id',
    ];
}
