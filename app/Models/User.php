<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;


#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
   /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    public function profile()  
    {
         return $this->hasOne(Profile::class); 
    }
    public function badges() 
    { 
        return $this->belongsToMany(Badge::class)->withPivot('earned_at'); 
    }
    public function pointTransactions() 
    { 
        return $this->hasMany(PointTransaction::class); 
        }
    public function portfolioItems()
     {
         return $this->hasMany(PortfolioItem::class); 
         }
    public function mentorProfile()
        {
        return $this->hasOne(MentorProfile::class);
    }
}
