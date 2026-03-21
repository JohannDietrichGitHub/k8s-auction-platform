<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

/**
 * @property string $title
 * @property string $description
 * @property string $category
 * @property string $condition
 * @property float $starting_price
 * @property float $current_price
 * @property string $seller_name
 * @property string $status
 * @property \Carbon\Carbon|null $ends_at
 * @property int $bids_count
 */
class Article extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'articles';

    protected $fillable = [
        'title',
        'description',
        'category',
        'condition',
        'starting_price',
        'current_price',
        'seller_name',
        'status',
        'ends_at',
        'bids_count',
    ];

    protected $casts = [
        'starting_price' => 'float',
        'current_price' => 'float',
        'bids_count' => 'integer',
        'ends_at' => 'datetime',
    ];

    public function bids()
    {
        return $this->hasMany(Bid::class, 'article_id');
    }
}
