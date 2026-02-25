<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Bid extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'bids';

    protected $fillable = [
        'article_id',
        'bidder_name',
        'amount',
    ];

    protected $casts = [
        'amount' => 'float',
    ];

    public function article()
    {
        return $this->belongsTo(Article::class);
    }
}
