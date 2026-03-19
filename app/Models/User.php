<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'name',
        'username',
        'password',
        'hourly_wage',
        'role',
        'branch_id', // ADD THIS LINE
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relationships
    public function attendances() {
        return $this->hasMany(Attendance::class, 'user_id');
    }

    public function branch() {
        // This line was causing the error because the Branch class was missing
        return $this->belongsTo(Branch::class);
    }

    public function sales() {
        return $this->hasMany(Sale::class, 'user_id');
    }
}