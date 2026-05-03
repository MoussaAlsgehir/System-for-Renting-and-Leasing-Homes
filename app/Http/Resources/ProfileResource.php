<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProfileResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'first_name'        => $this->first_name,
            'last_name'         => $this->last_name,
            'full_name'         => $this->first_name . ' ' . $this->last_name,
            'date_of_birth'     => $this->date_of_birth,
            'profile_picture'   => $this->profile_picture,
            'national_id_image' => $this->national_id_image,
            'date_create'        => $this->created_at ? $this->created_at->format('Y-m-d') : null,
        ];
    }
}
