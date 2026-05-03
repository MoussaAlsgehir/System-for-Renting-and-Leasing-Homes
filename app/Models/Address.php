<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    use HasFactory;
    protected $fillable = [
        "city",
        "longitude",
        "latitude"
    ];



    public function apartments()
    {
        return $this->hasMany(Apartment::class, 'address_id');
    }
}
