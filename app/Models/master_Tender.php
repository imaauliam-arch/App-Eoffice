<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class master_Tender extends Model
{
    use HasFactory; 
    protected $casts = [
    'dokumen_terpilih' => 'array', // otomatis decode/encode JSON
    ];

    protected $table = 'master_tender';
    protected $fillable=[
        'nama_tender',
        'klien',
        'lokasi_tender',
        'jenis_tender',
        'tgl_mulai',
        'tgl_selesai',
        'status_tender'
    ];

    public function dokumenUser()
    {
        return $this->hasMany(DokumenTenderUser::class, 'tender_id');
    }

    public function getSyaratDokumenAttribute()
    {
        $dokumenIds = $this->dokumen_terpilih ?? [];
        if (empty($dokumenIds)) return [];

        $dokumen = \App\Models\master_dokumenTender::whereIn('id', $dokumenIds)->get();

        return $dokumen->map(function($item){
            return [
                'id' => $item->id,
                'nama' => $item->jenis_dokumen,
                'template' => $item->template ?? ''
            ];
        })->toArray();
    }

}
