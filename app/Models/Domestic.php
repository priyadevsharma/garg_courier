<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Domestic extends Model
{
    use HasFactory;
    protected $table = "domestic_couriers";
    protected $guarded = [];
}
