<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
protected $fillable = ['title', 'type', 'description', 'jurusan', 'tags', 'start_date', 'url'];
protected $casts = ['tags' => 'array', 'start_date' => 'date'];
}
