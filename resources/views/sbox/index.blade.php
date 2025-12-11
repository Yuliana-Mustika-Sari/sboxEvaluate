@extends('layout.app')

@section('content')
    <div class="max-w-3xl mx-auto mt-8 px-4">

        <h2 class="text-2xl font-semibold mb-3">Evaluasi S-Box</h2>

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded mb-4">
                <strong class="block font-medium">Error:</strong>
                <ul class="list-disc pl-5 mt-2">
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded mb-4">{{ session('error') }}</div>
        @endif

        <form action="{{ route('sbox.evaluate') }}" method="POST" class="space-y-4">
            @csrf

            <label for="sbox" class="block text-sm font-medium text-gray-700">Masukkan nilai S-Box (pisahkan dengan koma):</label>
            <input type="text" name="sbox_raw" class="block w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-200" placeholder="contoh: 1,4,7,5" required>

            <div>
                <button type="submit" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Evaluate</button>
            </div>
        </form>

    </div>

    <script>
        // Convert text input ke array sebelum submit
        document.querySelector("form").addEventListener("submit", function(e) {
            let raw = document.querySelector("input[name='sbox_raw']").value;
            let arr = raw.split(",").map(x => parseInt(x.trim()));

            let hidden = document.createElement("input");
            hidden.type = "hidden";
            hidden.name = "sbox[]";

            arr.forEach(v => {
                let h = document.createElement("input");
                h.type = "hidden";
                h.name = "sbox[]";
                h.value = v;
                document.querySelector("form").appendChild(h);
            });
        });
    </script>
@endsection
