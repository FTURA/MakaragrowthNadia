<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = ['user_id', 'nim', 'jurusan', 'angkatan', 'minat', 'xp', 'level', 'membership_tier'];

    protected $attributes = [
        'xp'    => 0,
        'level' => 1,
    ];

    protected $casts = ['minat' => 'array'];

    public function user() { return $this->belongsTo(User::class); }
}