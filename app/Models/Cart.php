<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Cart extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'cart';
    
    protected $fillable = [
        'user_id',
        'meal_id',
        'quantity',
        'added_at'
    ];
    
    public $timestamps = false; // Using custom 'added_at' field
    
    // Relationship to get the meal details
    public function meal()
    {
        return $this->belongsTo(Meal::class, 'meal_id', '_id');
    }
    
    // Relationship to get the user
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', '_id');
    }
    
    // Get total price for this cart item
    public function getTotalPriceAttribute()
    {
        return $this->quantity * ($this->meal->price ?? 0);
    }
}
