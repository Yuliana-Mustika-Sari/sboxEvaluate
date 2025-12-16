@extends('layout.app')

@section('content')
    <div class="max-w-5xl mx-auto mt-12 px-4">

        <!-- Header -->
        <div class="page-card mb-8 flex items-center justify-between">
            <h2 class="text-3xl font-bold accent-text">S-Box Evaluation Result</h2>
            <div class="flex gap-2">
                <button id="copyBtn" class="btn-primary">Copy JSON</button>
                <a href="{{ route('sbox.index') }}" class="btn-ghost">Back</a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- Result -->
                <div class="lg:col-span-2 page-card">
                    <div class="text-sm text-gray-300">Input S-Box</div>
                    <pre id="sboxJson" class="mt-2 p-3 border border-white/10 rounded text-sm max-h-28 overflow-auto">{{ json_encode($input_sbox) }}</pre>

                    <div class="mt-4 flex flex-wrap -mx-2">
                        @foreach ($result as $key => $val)
                            <div class="px-2 w-full sm:w-1/2 md:w-1/3">
                                <div class="p-3 rounded-lg border border-white/10 bg-black/30 hover:shadow-[0_0_18px_rgba(0,223,253,.18)] transition">
                                    <div class="text-xs text-gray-400">{{ $key }}</div>
                                    <div class="text-xl font-semibold text-white mt-2">{{ $val }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

            <!-- Summary -->
            <aside class="page-card bg-gradient-to-b from-black/40 to-black/20">
                <div class="text-sm text-gray-300 mb-3">Summary</div>
                <ul class="text-sm space-y-2 text-gray-300">
                    <li><b>Input length:</b> {{ count($input_sbox) }}</li>
                    <li><b>Status:</b> Valid</li>
                    <li><b>Calculated:</b> {{ now()->toDateTimeString() }}</li>
                </ul>
            </aside>

        </div>
    </div>

    <script>
        document.getElementById('copyBtn').onclick = function() {
            navigator.clipboard.writeText(
                document.getElementById('sboxJson').innerText
            );
            this.textContent = 'Copied!';
            setTimeout(() => this.textContent = 'Copy JSON', 1500);
        }
    </script>
@endsection
