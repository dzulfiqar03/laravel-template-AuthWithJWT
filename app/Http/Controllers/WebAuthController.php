<?php

namespace App\Http\Controllers;

use App\Http\Resources\BaseResponseResource;
use App\Models\User;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;

class WebAuthController extends Controller
{
    /**
     * Display a listing of the resource.
     */
public function index()
{
    if (!Session::has('user')) {
        // Jika belum login, redirect ke halaman login
        return view('Pages/Auth/login');
    }

    // Jika sudah login, ambil data user dari session dan tampilkan halaman home

    return view('Pages/home', compact('user'));
}


    /**
     * Store a newly created resource in storage.
     */public function store(Request $request)
{
    $response = Http::post('http://127.0.0.1:8000/api/login', [
        'email' => $request->email,
        'password' => $request->password,
    ]);

    if ($response->successful()) {
        $data = $response->json();
        Session::put('access_token', $data['access_token']);
        Session::put('user', $data['user']);

        return redirect()->route('home');
    } else {
        Log::error('API Login Gagal', [
            'status' => $response->status(),
            'body' => $response->body()
        ]);
        return back()->with('error', 'Login gagal: ' . $response->body());
    }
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
