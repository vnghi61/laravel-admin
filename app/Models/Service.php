<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'price',
        'active',
    ];

    protected $appends = ['average_rating', 'review_count'];

    protected static function boot()
    {
        parent::boot();
        static::addGlobalScope('active', function ($builder) {
            $builder->where('active', 1);
        });
    }

    public function category(){
        return $this->belongsTo(ServiceCategory::class);
    }

    public function favoredBy()
    {
        return $this->belongsToMany(User::class, 'favorites');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function getAverageRatingAttribute()
    {
        return $this->reviews()->avg('rating') ?: 5;
    }

    public function getReviewCountAttribute()
    {
        return $this->reviews()->count();
    }

    public function scopeOrderByRating($query)
    {
        return $query->leftJoin('reviews', 'services.id', '=', 'reviews.service_id')
                    ->selectRaw('services.*, AVG(reviews.rating) as avg_rating')
                    ->groupBy('services.id')
                    ->orderByDesc('avg_rating');
    }

}
