<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApartmentImage extends Model
{
    use HasFactory;
    protected $fillable = ['image', 'apartment_id'];
    protected $appends = ['full_url'];
    public function apartment()
    {
        return $this->belongsTo(Apartment::class);
    }
    public function getFullUrlAttribute()
    {

        return asset('storage/' . $this->image);
    }
}
