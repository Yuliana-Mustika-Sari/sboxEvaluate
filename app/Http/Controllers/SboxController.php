<?php

namespace App\Http\Controllers;

use ClosedGeneratorException;
use GuzzleHttp\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class SboxController extends Controller
{
    public function index()
    {
        return view('sbox.index');
    }
    public function evaluate(Request $request)
    {
        $request->validate([
            'sbox' => 'required|array|min:4',
            'sbox.*' => 'numeric',
        ]);
        $client = new Client();
        try {
            $response = $client->post('http://127.0.0.1:5000/evaluate', [
                'json' => [
                    'sbox' => $request->input('sbox')
                ]
            ]);
            $data = json_decode($response->getBody(), true);
            return view('sbox.show', [
                'result' => $data,
                'input_sbox' => $request->input('sbox')
            ]);
        } catch (\Exception $e) {
            return back()->with('error', 'Error communicating with the evaluation service: ' . $e->getMessage());
        }
    }
}
