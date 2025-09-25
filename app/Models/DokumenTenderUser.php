<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DokumenTenderUser extends Model
{
    use HasFactory;

    protected $table = 'dokumen_tender_user';

    protected $fillable = [
        'tender_id',
        'dokumen_id',
        'file_path',
        'status',
    ];

    // Relasi ke Tender
    public function tender()
    {
        return $this->belongsTo(MasterTender::class, 'tender_id');
    }

    // Relasi ke master dokumen (syarat dokumen)
    public function dokumen()
    {
        return $this->belongsTo(MasterDokumenTender::class, 'dokumen_id');
    }
}
