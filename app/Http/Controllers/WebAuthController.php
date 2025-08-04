<?php

namespace App\Http\Controllers;

use App\Http\Requests\AuthRequest;
use App\Http\Resources\BaseResponseResource;
use App\Models\User;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class WebAuthController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        if ($request->routeIs('home')) {
            $token = $request->query('token');
            $hasil_log = $request->query('hasil_log');      
            $user = $request->query('user');
            $nama_lengkap = $request->query('nama_lengkap');
            if (!$token) {
                return view('Pages/Auth/login');
            }
            return view('Pages/home', compact('user', 'token', 'hasil_log', 'nama_lengkap'));
        } elseif ($request->routeIs('register')) {
            return view('Pages/Auth/register');
        } else {
            return view('Pages/Auth/login');
        }
    }

    public function store(AuthRequest $request)
    {

        if ($request->routeIs('login.submit')) {
            $internalRequest = Request::create('/api/login', 'POST', [
                'email' => $request->email,
                'password' => $request->password,
            ]);
        } else {
            $internalRequest = Request::create('/api/register', 'POST', [
                'name' => $request->name,
                'email' => $request->email,
                'password' => $request->password,
            ]);
        }

        $response = Route::dispatch($internalRequest);
        $responseBody = json_decode($response->getContent(), true);

        // Cek jika login berhasil
        if ($response->status() === 200 && !empty($responseBody['data'])) {
            if ($request->routeIs('login.submit')) {
                Session::put('token', $responseBody['data']['access_token']['token']);
                Session::put('user', $responseBody['data']['user']);

                $tokens = $responseBody['data']['access_token']['token'];
                $users = $responseBody['data']['user'];
                logger()->info($responseBody);
                return redirect()->route('home', [
                    'token' => $tokens,
                    'user' => trim(json_encode($users), '"'),
                ]);
            } elseif ($request->routeIs('register.submit')) {
                logger()->info($responseBody);
                return redirect()->route(
                    'login'
                );
            }
        }

        return back()->withErrors(['email' => 'Login gagal']);
    }


    public function logout(Request $request)
    {
        $internalRequest = Request::create('/api/logout', 'POST');

        $internalRequest->headers->set('Authorization', 'Bearer ' . $request->token);

        $response = Route::dispatch($internalRequest);
        $responseBody = json_decode($response->getContent(), true);

        // Cek jika login berhasil
        if ($response->status() === 200 && isset($responseBody['message'])) {
            Session::forget(['token', 'user']);

            logger()->info($responseBody);
            return redirect()->route('login');
        }

        return back()->withErrors(['email' => 'Login gagal']);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return new BaseResponseResource([
            'message' => 'Operation successful',
            'data' => ['item1', 'item2', 'item3'],
            'code' => 200
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
