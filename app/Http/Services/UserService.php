<?php

namespace App\Http\Services;

use App\Models\User;

class UserService
{
    // Implement your service methods here

    public function UserAuth(array $data)
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => bcrypt($data['password']),
        ]);
    }
}
