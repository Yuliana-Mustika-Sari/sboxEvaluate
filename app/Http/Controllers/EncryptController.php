<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class EncryptController extends Controller
{
    public function index()
    {
        return view('crypto');
    }

    public function encrypt(Request $req)
    {
        $res = Http::post('http://127.0.0.1:5000/encrypt', [
            'plaintext' => $req->plaintext,
            'key' => $req->key
        ]);

        return back()->with([
            'ciphertext' => $res['ciphertext'],
            'mode' => 'enc'
        ]);
    }

    public function decrypt(Request $req)
    {
        $res = Http::post('http://127.0.0.1:5000/decrypt', [
            'ciphertext' => $req->ciphertext,
            'key' => $req->key
        ]);

        return back()->with([
            'plaintext' => $res['plaintext'],
            'mode' => 'dec'
        ]);
    }
}
