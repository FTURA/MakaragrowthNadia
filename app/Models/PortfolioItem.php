<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PortfolioItem extends Model
{
   protected $fillable = ['user_id', 'type', 'title', 'issuer', 'description',
                       'completed_at', 'file_path', 'status', 'verification_code', 'verified_at'];
protected $casts = ['completed_at' => 'date', 'verified_at' => 'datetime'];

public function user()
{
    return $this->belongsTo(User::class);
}
}

