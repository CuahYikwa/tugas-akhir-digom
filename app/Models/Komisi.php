<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Komisi extends Model
{
    protected $table = 'komisi';

    protected $fillable = ['nama_komisi', 'keterangan', 'urutan'];

    public function strukturOrganisasi()
    {
        return $this->hasMany(StrukturOrganisasi::class, 'komisi_id');
    }
}