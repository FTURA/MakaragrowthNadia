<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Opportunity extends Model
{
    protected $fillable = [
        'user_id', 'category', 'title', 'organization',
        'location', 'description', 'requirements', 'deadline', 'is_active',
    ];

    protected $casts = [
        'deadline'  => 'date',
        'is_active' => 'boolean',
    ];

    public function poster()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }
}