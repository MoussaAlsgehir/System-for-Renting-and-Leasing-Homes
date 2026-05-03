<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{

    protected $guarded = ['id'];

    protected $casts = [
        'requested_changes' => 'array',
    ];
    public function tenant()
    {
        return $this->belongsTo(User::class, 'tenant_id');
    }

    public function apartment()
    {
        return $this->belongsTo(Apartment::class, 'apartment_id');
    }
    public function user()
    {

        return $this->belongsTo(User::class, 'user_id');
    }
}
