<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LightLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'guru_id',
        'lamp_id',
        'status',
    ];

    /**
     * Relasi: Setiap log lampu dimiliki oleh satu guru.
     */
    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }
}