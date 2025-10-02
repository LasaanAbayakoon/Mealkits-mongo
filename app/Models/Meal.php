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
        'name',
        'description',
        'price',
        'image',
        'quantity',
    ];

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;
}
