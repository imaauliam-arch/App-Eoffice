<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class master_dokumenTender extends Model
{
    use HasFactory;

     protected $table = 'master_dokumen_tender';
    protected $fillable=[
        'jenis_dokumen',
        'template_dokumen',
        'persyaratan_approval'
    ];

    public function dokumenUser()
    {
        return $this->hasMany(DokumenTenderUser::class, 'dokumen_id');
    }
}
