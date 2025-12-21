<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AffineController extends Controller
{
    public function index()
    {
        return view('affine');
    }

    public function generate(Request $request)
    {
        $rows = $request->rows;
        $c = $request->constant;
        $mode = $request->mode ?? 'aes';

        // Validasi sederhana
        foreach ($rows as $row) {
            if (!preg_match('/^[01]{8}$/', $row)) {
                return back()->with('error', 'Setiap baris harus 8 bit (0/1)');
            }
        }

        if (!preg_match('/^[01]{8}$/', $c)) {
            return back()->with('error', 'Constant vector harus 8 bit');
        }

        $response = Http::post('http://127.0.0.1:5000/affine', [
            'matrix' => $rows,
            'constant' => $c,
            'mode' => $mode,
        ]);

        $json = $response->json();

        return view('affine', [
            'result' => $json['sbox'],
            'analysis' => $json['analysis'],
        ]);
    }
}
