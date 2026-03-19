<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'address'];

    // This allows you to see all users belonging to a branch
    public function users()
    {
        return $this->hasMany(User::class);
    }
}