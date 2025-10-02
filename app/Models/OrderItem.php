<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class OrderItem extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'order_items';
    
    protected $fillable = [
        'order_id',
        'meal_id',
        'quantity',
        'price'
    ];
    
    public $timestamps = false;
    
    // Relationship to order
    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id', '_id');
    }
    
    // Relationship to meal
    public function meal()
    {
        return $this->belongsTo(Meal::class, 'meal_id', '_id');
    }
    
    // Get total for this item
    public function getTotalAttribute()
    {
        return $this->quantity * $this->price;
    }
    
    // Get formatted total
    public function getFormattedTotalAttribute()
    {
        return '$' . number_format($this->total, 2);
    }
}
