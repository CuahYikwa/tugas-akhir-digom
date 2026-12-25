<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    protected $table = 'media';

    protected $fillable = ['user_id', 'judul', 'file_path', 'tipe_file', 'ukuran_kb'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}