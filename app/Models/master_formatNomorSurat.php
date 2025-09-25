<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class master_formatNomorSurat extends Model
{
    use HasFactory;
    protected $table = 'master_format_nomor_surat';

    protected $fillable=[
        'format_penomoran'
    ];
}
