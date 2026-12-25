<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jemaat extends Model
{
    protected $table = 'jemaat';

    protected $fillable = [
        'gereja_id',
        'nomor_induk',
        'nama_lengkap',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'status_keluarga',
        'no_telepon',
        'foto',
        'tampilkan_publik',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'tampilkan_publik' => 'boolean',
    ];

    public function gereja()
    {
        return $this->belongsTo(Gereja::class, 'gereja_id');
    }
}