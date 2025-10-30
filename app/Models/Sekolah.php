<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sekolah extends Model
{
    protected $fillable = [
        'team_masak_id',
        'nama_sekolah',
        'is_active',
    ];

    public function teamMasaks()
    {
        return $this->belongsToMany(TeamMasak::class, 'sekolah_team_masaks');
    }

    public function menu()
    {
        return $this->hasOne(Menu::class);
    }
}
