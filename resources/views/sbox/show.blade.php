@extends('layout.app')

@section('content')
    <div class="max-w-3xl mx-auto mt-8 px-4">

        <h2 class="text-2xl font-semibold">Hasil Evaluasi S-Box</h2>

        <h4 class="mt-6 text-lg font-medium">S-Box yang Dikirim:</h4>
        <pre class="mt-2 p-3 bg-gray-100 border border-gray-200 rounded font-mono text-sm">{{ json_encode($input_sbox) }}</pre>

        <h4 class="mt-6 text-lg font-medium">Nilai Evaluasi:</h4>

        <div class="mt-3 overflow-x-auto">
            <table class="w-full table-auto border-collapse">
                <tbody>
                    <tr class="bg-gray-50">
                        <th class="text-left border px-4 py-2 bg-gray-100">NL</th>
                        <td class="border px-4 py-2">{{ $result['NL'] }}</td>
                    </tr>
                    <tr>
                        <th class="text-left border px-4 py-2 bg-gray-100">SAC</th>
                        <td class="border px-4 py-2">{{ $result['SAC'] }}</td>
                    </tr>
                    <tr class="bg-gray-50">
                        <th class="text-left border px-4 py-2 bg-gray-100">Differential Uniformity (DU)</th>
                        <td class="border px-4 py-2">{{ $result['DU'] }}</td>
                    </tr>
                    <tr>
                        <th class="text-left border px-4 py-2 bg-gray-100">Algebraic Degree (AD)</th>
                        <td class="border px-4 py-2">{{ $result['AD'] }}</td>
                    </tr>
                    <tr class="bg-gray-50">
                        <th class="text-left border px-4 py-2 bg-gray-100">Transparency Order (TO)</th>
                        <td class="border px-4 py-2">{{ $result['TO'] }}</td>
                    </tr>
                    <tr>
                        <th class="text-left border px-4 py-2 bg-gray-100">Correlation Immunity (CI)</th>
                        <td class="border px-4 py-2">{{ $result['CI'] }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            <a href="{{ route('sbox.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 text-gray-800 rounded hover:bg-gray-300">Kembali</a>
        </div>

    </div>
@endsection
