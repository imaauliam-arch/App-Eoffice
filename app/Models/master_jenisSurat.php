<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class master_jenisSurat extends Model
{
    use HasFactory;
    protected $table = 'master_jenis_surat';
    protected $fillable=[
        'Nama_jenisSurat'
    ];
}
