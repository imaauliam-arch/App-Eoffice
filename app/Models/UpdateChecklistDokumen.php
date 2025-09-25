<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UpdateChecklistDokumen extends Model
{
    use HasFactory;

    protected $fillable = [
        'Surat_permohonan',
        'Proposal_teknis',
    ];
}
