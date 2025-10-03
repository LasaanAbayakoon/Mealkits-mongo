<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Meal extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'meals';
    // MongoDB uses _id as primary key by default

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'meal_name',
        'description',
        'price',
        'image_url',
        'quantity',
    ];

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;
}
