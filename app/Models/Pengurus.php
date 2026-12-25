<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengurus extends Model
{
    protected $table = 'pengurus';

    protected $fillable = [
        'gereja_id',
        'nama_pengurus',
        'jabatan',
        'periode',
        'foto',
        'urutan',
    ];

    public function gereja()
    {
        return $this->belongsTo(Gereja::class, 'gereja_id');
    }
}