<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model; // BIEN UTILISER CELUI-CI

class TestData extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'test_collection';
    protected $fillable = ['name', 'status', 'random_number'];
}
