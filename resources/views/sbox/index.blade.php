@extends('layout.app')

@section('content')
    <div class="max-w-4xl mx-auto mt-12 px-4">

        <!-- Header -->
        <div class="page-card text-center mb-8">
            <h1 class="text-4xl font-extrabold accent-text">S-Box Evaluator</h1>
            <p class="mt-3 text-gray-300">
                Evaluasi metrik kriptografi S-Box secara cepat, akurat, dan visual
            </p>
        </div>

        @if ($errors->any())
            <div class="page-card border-red-500/30 text-red-400 mb-6">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('error'))
            <div class="page-card border-red-500/30 text-red-400 mb-6">
                {{ session('error') }}
            </div>
        @endif

        <!-- Form -->
        <form action="{{ route('sbox.evaluate') }}" method="POST" id="sboxForm" class="page-card space-y-5">
            @csrf

            <label class="text-sm text-gray-300">
                Masukkan nilai S-Box
            </label>

            <textarea id="sbox_raw" name="sbox_raw" rows="3" placeholder="contoh: 0,1,2,3,4,5,6,7" class="w-full px-4 py-3"></textarea>

            <div class="flex flex-wrap gap-3">
                <button class="btn-primary">Evaluate</button>
                <button type="button" id="clearBtn" class="btn-ghost">Clear</button>
                <button type="button" id="sampleBtn" class="btn-ghost">Use Sample</button>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 p-5">
                <div
                    class="p-4 rounded-xl border border-white/10 bg-black/40 hover:shadow-[0_0_20px_rgba(56,189,248,.35)] transition">
                    <div class="text-sm text-gray-300">Preview</div>
                    <pre id="preview" class="mt-2 text-sm">[]</pre>
                </div>

                <div
                    class="p-4 rounded-xl border border-white/10 bg-black/40 hover:shadow-[0_0_20px_rgba(168,85,247,.35)] transition">
                    <div class="text-sm text-gray-300">Hints</div>
                    <ul class="list-disc pl-5 mt-2 text-sm text-gray-300">
                        <li>Integer ≥ 0</li>
                        <li>Nilai harus unik</li>
                        <li>Pemisah koma / spasi</li>
                    </ul>
                </div>
            </div>

            <div id="formErrors" class="text-red-400 text-sm"></div>
        </form>
    </div>


    <script>
        const form = document.getElementById('sboxForm');
        const input = document.getElementById('sbox_raw');
        const preview = document.getElementById('preview');
        const clearBtn = document.getElementById('clearBtn');
        const sampleBtn = document.getElementById('sampleBtn');
        const formErrors = document.getElementById('formErrors');

        function parseInput(raw) {
            if (!raw) return [];
            return raw.split(/[,\s]+/).map(s => Number(s.trim())).filter(s => !isNaN(s));
        }

        function updatePreview() {
            preview.textContent = JSON.stringify(parseInput(input.value));
        }

        input.addEventListener('input', updatePreview);

        clearBtn.onclick = () => {
            input.value = '';
            updatePreview()
        };
        sampleBtn.onclick = () => {
            input.value = '0,1,2,3,4,5,6,7';
            updatePreview()
        };

        form.addEventListener('submit', e => {
            document.querySelectorAll('input[name="sbox[]"]').forEach(n => n.remove());
            const arr = parseInput(input.value);
            if (arr.length === 0) {
                e.preventDefault();
                formErrors.textContent = 'Input tidak valid';
                return;
            }
            arr.forEach(v => {
                const h = document.createElement('input');
                h.type = 'hidden';
                h.name = 'sbox[]';
                h.value = v;
                form.appendChild(h);
            });
        });

        updatePreview();
    </script>
@endsection
