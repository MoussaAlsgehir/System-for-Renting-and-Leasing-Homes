<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'apartmentrental676@gmail.com'],
            [
                'phone'    => '0939331971',
                'email'    => 'apartmentrental676@gmail.com',
                'password' => Hash::make('admin12345'),
                'role'     => 'admin',
                'status'   => 'active',
<<<<<<< HEAD
           'is_verified'=>1
                ]
=======
                'is_verified'=> 1
            ]
>>>>>>> 3e6405cb639fa9a43139fe31946bf6ded8edf0e8
        );
    }
}
