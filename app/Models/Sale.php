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
    // This connects the 'user_id' in the sales table to the 'users' table
    return $this->belongsTo(User::class);
}
}
