<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamMasak extends Model
{
    protected $fillable = [
        'nama_team',
    ];
    
    public function sekolahs()
    {
        return $this->belongsToMany(Sekolah::class, 'sekolah_team_masaks');
    }
}
