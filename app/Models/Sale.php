<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
  protected $fillable = [
    'user_id', 
    'product_name',
    'amount',
    'sale_date', 
    'cash_sales', 
    'card_sales', 
     'ewallet_sales',
    'total_sales'
];

public function user()
{
    
    return $this->belongsTo(User::class);
}
}
