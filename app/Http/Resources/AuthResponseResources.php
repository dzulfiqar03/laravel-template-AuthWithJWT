<?php

namespace App\Http\Resources;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AuthResponseResources extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {

        // attempt a login (validate the credentials provided)
        // if attempt failed then "unauthenticated" will be returned automatically

        $user = $this->resource['auth'] === 'Register' ? User::create([
            'name' => $request['name'],
            'email' => $request['email'],
            'password' => bcrypt($request['password']),
        ]) : null;

        $token = $this->resource['auth'] === 'Login' ? auth()->attempt([
            'email' => $request->email,
            'password' => $request->password,
        ]) : auth()->login($user);

        // if token successfully generated then display success response
        if ($token) {
            return [
                'meta' => $this->resource['auth'] === 'Login' ? [
                    'code' => 200,
                    'message' => $this->resource['status'] === 'error' ? 'Validasi Gagal' : ($this->resource['status'] === 'Login Berhasil' || $this->resource['status'] !== 'Email Salah' || $this->resource['status'] !== 'Password Salah' ? 'User Berhasil Login' : 'User Not Found'),
                ] : ($this->resource['auth'] === 'Register' ? [
                    'code' => 200,
                    'message' => $this->resource['status'] === 'error' ? 'Validasi Gagal' : ($this->resource['status'] === 'Register Berhasil' ? 'User created successfully!' : 'User Not Created'),
                ] : [
                    'code' => 200,
                    'message' => 'Logout successfully!',

                ]),

                'data' => $this->resource['auth'] === 'Login' ? [
                    'user' => auth()->user()->name,
                    'access_token' => [
                        'token' => $token,
                        'type' => 'Bearer',
                        'expires_in' => auth()->factory()->getTTL() * 60,    // get token expires in seconds
                    ],
                ] : [
                    'user' => auth()->user(),
                    'access_token' => [
                        'token' => $token,
                        'type' => 'Bearer',
                        'expires_in' => auth()->factory()->getTTL() * 60,    // get token expires in seconds
                    ],
                ],

            ];
        } else {
            return [
                'meta' => $this->resource['auth'] === 'Login' ? [
                    'code' => 200,
                    'message' => !in_array($this->resource['status'], ['Email Salah', 'Password Salah'])
                        ? 'User Berhasil Login'
                        : 'User Not Found',
                ] : [
                    'code' => 200,
                    'message' => $this->resource['status'] === 'Error' ? 'Validasi Gagal' : ($this->resource['status'] === 'Register Berhasil' ? 'User created successfully!' : 'User Not Created'),
                ],

                'data' => [],
            ];
        }
    }

    public function withResponse($request, $response)
    {
        $response->setStatusCode($this['status'] === 'Success' ? $this['code'] ?? 200 : 422)->pretty();
    }
}
