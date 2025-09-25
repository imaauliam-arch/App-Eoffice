<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class master_tujuanSurat extends Model
{
    use HasFactory;
    protected $table = 'master_tujuan_surat';
    
    protected $fillable=[
        'nama_penerima',
        'perusahaan',
        'alamat',
        'kontak'
    ];
}
