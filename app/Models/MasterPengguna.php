<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MasterPengguna extends Model
{
     use HasFactory;
     protected $table = 'master_penggunas'; // nama tabel di database
     protected $primaryKey = 'id_pengguna'; // jika primary key bukan "id"
     public $incrementing = false; 
     
    protected $fillable = [
        'nama_pengguna',
        'jabatan',
        'departemen',
        'hak_akses',
    ];
}
