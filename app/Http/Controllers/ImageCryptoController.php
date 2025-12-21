<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ImageCryptoController extends Controller
{
    public function index()
    {
        return view('image-encryption');
    }

    public function encryptImage(Request $req)
    {
        // validate incoming request
        $req->validate([
            'image' => 'required|file|image',
            'key' => 'required|string'
        ]);

        try {
            $response = Http::attach(
                'image',
                file_get_contents($req->file('image')->getRealPath()),
                $req->file('image')->getClientOriginalName()
            )->post('http://127.0.0.1:5000/encrypt-image', [
                'key' => $req->key
            ]);

            if (!$response->ok()) {
                return response()->json([
                    'error' => 'Encryption backend error',
                    'details' => $response->body()
                ], $response->status());
            }

            $data = $response->json();

            return response()->json([
                'cipher_image' => $data['cipher_image'] ?? null,
                'entropy' => $data['entropy'] ?? null,
                'npcr' => $data['npcr'] ?? null,
                'uaci' => $data['uaci'] ?? null,
            ]);

        } catch (\Exception $e) {
            return response()->json(['error' => 'Server error: ' . $e->getMessage()], 500);
        }
    }

    public function decryptImage(Request $req)
    {
        $req->validate([
            'image' => 'required|file|image',
            'key' => 'required|string'
        ]);

        try {
            $response = Http::attach(
                'image',
                file_get_contents($req->file('image')->getRealPath()),
                $req->file('image')->getClientOriginalName()
            )->post('http://127.0.0.1:5000/decrypt-image', [
                'key' => $req->key
            ]);

            if (!$response->ok()) {
                return response()->json([
                    'error' => 'Decryption backend error',
                    'details' => $response->body()
                ], $response->status());
            }

            $data = $response->json();

            return response()->json([
                'plain_image' => $data['plain_image'] ?? null,
            ]);

        } catch (\Exception $e) {
            return response()->json(['error' => 'Server error: ' . $e->getMessage()], 500);
        }
    }
}
