<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Gereja extends Model
{
    protected $table = 'gerejas';

    protected $fillable = [
        'nama_gereja',
        'slug',
        'nama_gembala',
        'alamat',
        'informasi_singkat',
        'sejarah_singkat',
        'foto',
        'jumlah_jemaat_manual',
        'is_active',
    ];

    protected static function booted(): void
    {
        static::creating(function ($gereja) {
            if (empty($gereja->slug)) {
                $gereja->slug = Str::slug($gereja->nama_gereja);
            }
        });
    }

    public function users()
    {
        return $this->hasMany(User::class, 'gereja_id');
    }

    public function jemaat()
    {
        return $this->hasMany(Jemaat::class, 'gereja_id');
    }

    public function kegiatans()
    {
        return $this->hasMany(Kegiatan::class, 'gereja_id');
    }

    public function pengurus()
    {
        return $this->hasMany(Pengurus::class, 'gereja_id');
    }

    // Accessor otomatis: menghitung jumlah jemaat aktual di DB, atau fallback ke jumlah manual
    public function getTotalJemaatAttribute(): int
    {
        $countDb = $this->jemaat()->count();
        return $countDb > 0 ? $countDb : (int) $this->jumlah_jemaat_manual;
    }
}