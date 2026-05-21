<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    protected $fillable = [
        'user_id',
        'nip',
        'nama',
        'jabatan',
        'departemen',
        'no_telp',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}