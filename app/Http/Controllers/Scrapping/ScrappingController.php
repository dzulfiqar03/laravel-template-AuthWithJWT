<?php

namespace App\Http\Controllers\Scrapping;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;

class ScrappingController extends Controller
{
    public function index(Request $request)
    {
        $hasil_log = $request->query('hasil_log');
        $nama_lengkap = $request->query('nama_lengkap');
        $token = $request->query('token');
        $user = $request->query('user');
        return redirect()->route('home', [
            'token' => $token,
            'hasil_log' => $hasil_log,
            'nama_lengkap' => $nama_lengkap,
            'user' => $user
        ]);
    }

    public function run(Request $request)
    {
        $pilihan = $request->input('pilihan');
        $nama_depan = trim($request->input('first-name'));
        $nama_belakang = trim($request->input('last-name'));
        $nama_lengkap = $nama_depan . ' ' . $nama_belakang;
        $token = $request->input('token');
        $user = $request->input('name');

        $hasil_log = "Gagal memproses scraping.";

        try {
            $response = Http::asForm()->post('http://127.0.0.1:5050/run-script', [
                'first-name' => $nama_depan,
                'last-name' => $nama_belakang,
                'pilihan' => $pilihan
            ]);

            if ($response->successful() && $response->json('status') === 'ok') {
                $hasil_log = $response->json('data');
            } else {
                $hasil_log = $response->json('message') ?? 'Terjadi kesalahan saat memanggil API.';
            }
        } catch (\Throwable $e) {
            $hasil_log = "Gagal terhubung ke Python API:\n" . $e->getMessage();
        }



        return redirect()->route('scraping.form', [
            'token'=>$token,
            'hasil_log' => $hasil_log,
            'nama_lengkap' => $nama_lengkap,
            'user' => $user
        ]);
    }
}
