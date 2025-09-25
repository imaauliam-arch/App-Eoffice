<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ModelData extends Model
{
    use HasFactory;
    protected $fillable = ['judul', 'status', 'created_by'];
}
