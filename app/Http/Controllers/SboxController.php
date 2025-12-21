<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SboxController extends Controller
{
    public function index()
    {
        return view('index');
    }

    public function analyze(Request $request)
    {
        // parsing input (spasi & enter)
        $sbox = preg_split('/\s+/', trim($request->sbox));
        $sbox = array_map('intval', $sbox);

        // kirim ke Flask
        $response = Http::post('http://127.0.0.1:5000/analyze', [
            'sbox' => $sbox
        ]);

        if ($response->failed()) {
            return back()->with('error', 'S-box harus 256 angka (0-255)');
        }

        return view('index', [
            'result' => $response->json(),
            'sbox_value' => $request->sbox
        ]);
    }
}
