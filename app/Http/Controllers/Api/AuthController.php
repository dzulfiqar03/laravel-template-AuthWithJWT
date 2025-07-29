<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AuthResponseResources;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use PHPOpenSourceSaver\JWTAuth\Exceptions\TokenExpiredException;
use PHPOpenSourceSaver\JWTAuth\Exceptions\TokenInvalidException;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    public function __construct(User $user)
    {
        // model as dependency injection
        $this->user ?? $user;
    }

    public function index()
    {
        $user = User::all();
        $data = [
            'message' => 'Berhasil mengambil data',
            'status' => true,
            'data' => $user, // ganti dengan data yang ingin dikembalikan, misal: Model::all()
        ];

        return response()->json($data, 200)->pretty();
    }



    public function register(Request $request)
    {
        // validate the incoming request
        // set every field as required
        // set email field so it only accept the valid email format

        $messages = [
            'required' => ':Attribute harus diisi.',
            'email' => 'Isi :attribute dengan format yang benar',
            'numeric' => 'Isi :attribute dengan angka'
        ];

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|min:2|max:255',
            'email' => 'required|string|email:rfc,dns|max:255|unique:users',
            'password' => 'required|string|min:6|max:255',
        ], $messages);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->messages()
            ], 422)->pretty();
        }
        // if the request valid, create user

        // return the response as json 
        return new AuthResponseResources([
            'auth' => 'Register',
            'status' => 'Register Berhasil',

        ]);
    }

    public function login(Request $request)
    {
        $messages = [
            'required' => ':Attribute harus diisi.',
            'email' => 'Isi :attribute dengan format yang benar',
            'numeric' => 'Isi :attribute dengan angka'
        ];

        $validator = Validator::make($request->all(), [
            'email' => 'required|string',
            'password' => 'required|string',
        ], $messages);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->messages()
            ], 422)->pretty();
        }

        $userEmail = User::where('email', $request->email)->first();
        if (!$userEmail) {
            return new AuthResponseResources([
                'auth' => 'Login',
                'status' => 'Email Salah',

            ]);
        }


        $token = auth()->attempt([
            'email' => $request->email,
            'password' => $request->password,
        ]);
        if (!Hash::check($request->password, $userEmail->password)) {
            return response()->json([
                'access_token' => $token,
                'token_type' => 'Bearer',
                'user' => $userEmail
            ]);
        }

        return new AuthResponseResources([
            'auth' => 'Login',
            'status' => 'Login Berhasil',

        ]);
    }



    public function logout(Request $request)
    {
        try {
            JWTAuth::invalidate(JWTAuth::getToken()); // meng-invalidate token saat ini
            return response()->json(['message' => 'Logout berhasil']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Gagal logout atau token tidak valid'], 401);
        }
    }


    public function dashboard(Request $request)
    {
        try {
            $user = JWTAuth::parseToken()->authenticate();
        } catch (TokenInvalidException $e) {
            return response()->json(['error' => 'Token Invalid'], 401);
        } catch (TokenExpiredException $e) {
            return response()->json(['error' => 'Token is Expired'], 401);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Authorization Token not found'], 401);
        }

        if (!$user) {
            return response()->json(['error' => 'Invalid Email'], 401);
        }

        return response()->json([
            'message' => 'Authenticated successfully',
            'user' => $user
        ]);
    }
}
