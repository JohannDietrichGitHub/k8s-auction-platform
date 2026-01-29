<?php

namespace App\Models;
use MongoDB\Laravel\Eloquent\Model;

class Collection extends Model
{

    protected $connection = 'mongodb';
    protected $collection = 'collections';

    protected $fillable = [
        'name',
        'status',
        'random_number',
        'title',
        'description'
    ];

}
