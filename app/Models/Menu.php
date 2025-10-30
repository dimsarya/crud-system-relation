<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $fillable = [
        'tanggal',
        'sekolah_id',
        'menu',
    ];

    public function sekolah()
    {
        return $this->belongsTo(Sekolah::class);
    }
}
