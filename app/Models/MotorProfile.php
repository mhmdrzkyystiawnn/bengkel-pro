<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MotorProfile extends Model
{
    protected $fillable = [
        'user_id',
        'merk_motor',
        'tipe_motor',
        'nomor_plat',
        'tahun',
        'catatan',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}