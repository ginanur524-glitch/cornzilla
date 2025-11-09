<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Corndog extends Model
{
use HasFactory;
protected $fillable = ['name', 'description', 'price', 'stock', 'image'];
}