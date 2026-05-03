<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Apartment extends Model
{
    use HasFactory;

    protected $table = 'apartments';

    protected $guarded = ['id'];

    protected $appends = ['average_rating', 'reviews_count'];

    // العلاقة مع التقييمات
    public function evaluations()
    {
        return $this->hasMany(Evaluation::class, 'apartment_id');
    }
    // Accessor لحساب المتوسط
    public function getAverageRatingAttribute()
    {

        return round($this->evaluations_avg_rating ?? $this->evaluations()->avg('rating') ?? 0, 1);
    } // Accessor لحساب العدد
    public function getReviewsCountAttribute()
    {
        return $this->evaluations_count ?? $this->evaluations()->count();
    }
    public function owner()
    {
        return $this->belongsTo(User::class, "owner_id");
    }

    public function images()
    {
        return $this->hasMany(ApartmentImage::class);
    }

    public function address()
    {
        return $this->belongsTo(Address::class, 'address_id');
    }

    // public function userFavorite(){
    //     return $this->belongsToMany(User::class , 'favorites');
    // }

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'apartment_id');
    }


    public function evaluations_users()
    {
        return $this->belongsToMany(User::class, 'evaluations');
    }
}
