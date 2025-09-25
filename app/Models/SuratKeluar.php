<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SuratKeluar extends Model
{
    use HasFactory; 
    
    protected $table = 'surat_keluar';
    
    protected $fillable = [
        'jenis_surat_id',
        'tanggal_surat',
        'perihal',
        'nomor_surat',
        'tujuan_surat',
        'isi_surat',
        'lampiran'
    ];

    public function jenisSurat()
    {
        // jika nama model master_jenisSurat: sesuaikan namespace/class name sesuai project
        return $this->belongsTo(master_jenisSurat::class, 'jenis_surat_id', 'id');
    }

    
}
