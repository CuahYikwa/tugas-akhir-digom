<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Kegiatan extends Model
{
    protected $table = 'kegiatans';

    protected $fillable = [
        'gereja_id',
        'judul',
        'slug',
        'kategori',
        'tanggal_kegiatan',
        'waktu_kegiatan',
        'lokasi',
        'deskripsi',
        'foto',
        'is_published',
    ];

    protected $casts = [
        'tanggal_kegiatan' => 'date',
        'is_published' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::creating(function ($kegiatan) {
            if (empty($kegiatan->slug)) {
                $kegiatan->slug = Str::slug($kegiatan->judul) . '-' . Str::random(5);
            }
        });
    }

    public function gereja()
    {
        return $this->belongsTo(Gereja::class, 'gereja_id');
    }
}