<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Attendance extends Model
{
    use HasFactory;

    
    protected $fillable = [
        'user_id', 
        'date', 
        'time_in', 
        'time_out',
        'note'
    ];

    
    protected $primaryKey = 'id';

    
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getDailyEarningsAttribute()
{
    if (!$this->clock_in || !$this->clock_out) {
        return 0;
    }

    $start = \Carbon\Carbon::parse($this->clock_in);
    $end = \Carbon\Carbon::parse($this->clock_out);

    
    $hours = $start->diffInMinutes($end) / 60;

    
    return number_format($hours * $this->user->hourly_wage, 2);
}
}