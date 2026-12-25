<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StrukturOrganisasi extends Model
{
    protected $table = 'struktur_organisasi';

    protected $fillable = [
        'komisi_id',
        'jabatan',
        'nama_pejabat',
        'tingkat',
        'foto',
        'urutan',
    ];

    public function komisi()
    {
        return $this->belongsTo(Komisi::class, 'komisi_id');
    }
}