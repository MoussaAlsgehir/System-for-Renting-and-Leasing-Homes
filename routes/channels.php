<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('chat.{id}', function ($user, $id) {
 
    return (int) $user->id === (int) $id;
}, ['guards' => ['sanctum']]);



Broadcast::channel('chatonline.{id}', function ($user, $id) {


    return [
        'id' => (string) $user->id,
        'name' => ($user->profile?->first_name ?? 'User') . ' ' . ($user->profile?->last_name ?? ''),
    ];
}, ['guards' => ['sanctum']]);
