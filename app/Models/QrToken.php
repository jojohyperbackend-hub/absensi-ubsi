<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QrToken extends Model
{
    protected $fillable = [
        'token',
        'tanggal',
        'expired_at',
        'is_active',
    ];

    protected $casts = [
        'tanggal'    => 'date',
        'expired_at' => 'datetime',
        'is_active'  => 'boolean',
    ];

    public function absensis()
    {
        return $this->hasMany(Absensi::class);
    }

    public function isExpired(): bool
    {
        return now()->isAfter($this->expired_at) || !$this->is_active;
    }
}