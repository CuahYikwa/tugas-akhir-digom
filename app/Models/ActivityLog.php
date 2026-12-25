<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ActivityLog extends Model
{
    protected $table = 'activity_logs';

    protected $fillable = ['user_id', 'aksi', 'modul', 'keterangan', 'ip_address'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public static function record(string $aksi, string $modul, string $keterangan): void
    {
        static::create([
            'user_id' => Auth::id(),
            'aksi' => strtoupper($aksi),
            'modul' => $modul,
            'keterangan' => $keterangan,
            'ip_address' => request()->ip(),
        ]);
    }
}