<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DoorLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'guru_id',
        'action',
    ];

    /**
     * Relasi: Setiap log pintu dimiliki oleh satu guru.
     */
    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }
}