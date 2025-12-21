<!DOCTYPE html>
<html lang="en">

<head>
    <title>S-Box Analyzer</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-[#cfe9ff] min-h-screen p-8">

    <style>
        .back-btn { background: #042e57; color: white; padding: 8px 14px; border-radius: 8px; font-weight:700; text-decoration:none; }
        .primary-btn { background: #042e57; color:white; padding:10px 18px; border-radius:8px; }
    </style>

    <div class="max-w-7xl mx-auto bg-white shadow-xl rounded-xl p-8">

        <h1 class="text-4xl font-extrabold text-slate-900 text-center">Affine Transformation Matrix</h1>
        <p class="text-slate-600 mb-8 text-center">Affine Transformation Matrix (8 x 8)</p>
        <form method="POST" action="/affine" class="space-y-6">
            @csrf

            <div class="grid grid-cols-2 gap-4 max-w-xl justify-center mx-auto">
                @for ($i = 0; $i < 8; $i++)
                    <input type="text" name="rows[]" placeholder="R{{ $i }}"
                        class="bg-blue-50 border border-blue-200 rounded-lg px-4 py-3 placeholder-blue-300 text-slate-700 font-semibold focus:ring-2 focus:ring-blue-300 outline-none"
                        required>
                @endfor
            </div>

            <div class="max-w-xl mx-auto">
                <label class="block font-semibold mb-1">Constant Vector (C)</label>
                <input type="text" name="constant" placeholder="01100011"
                    class="bg-blue-50 border border-blue-200 rounded-lg px-4 py-3 w-full focus:ring-2 focus:ring-blue-300 outline-none"
                    required>
            </div>

            <div class="flex items-center justify-between max-w-xl mx-auto">
                <a href="/" class="back-btn">Back to Home</a>
                <button
                    class="primary-btn font-semibold flex items-center justify-center">
                    Generate S-Box
                </button>
            </div>
        </form>

        @if (isset($result))
            <div class="mt-10 rounded-xl p-6 flex justify-center bg-white border border-zinc-100 shadow-sm">

                <div class="overflow-auto w-full">
                    <table class="mx-auto w-full border-collapse text-center text-sm font-mono text-black table-auto">
                        <thead>
                            <tr>
                                <th class="px-3 py-2 text-slate-500 border-b border-zinc-200">x</th>
                                @for ($i = 0; $i < 16; $i++)
                                    <th class="px-3 py-2 text-slate-600 border-b border-zinc-200">
                                        {{ strtoupper(dechex($i)) }}</th>
                                @endfor
                            </tr>
                        </thead>
                        <tbody>
                            @for ($row = 0; $row < 16; $row++)
                                <tr>
                                    <td class="px-3 py-2 text-slate-600 border-b border-zinc-100 font-semibold">
                                        {{ $row * 16 }}
                                    </td>

                                    @for ($col = 0; $col < 16; $col++)
                                        @php
                                            $idx = $row * 16 + $col;
                                            $val = $result[$idx];
                                        @endphp

                                        <td class="px-3 py-2 border-b border-zinc-100">
                                            {{ $val }}
                                        </td>
                                    @endfor
                                </tr>
                            @endfor
                        </tbody>

                    </table>
                </div>

            </div>
        @endif
        @if (isset($analysis))
            <div class="mt-12">

                <h2 class="text-3xl font-bold text-slate-800 text-center mb-6">
                    Cryptographic Analysis
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

                    @php
                        $map = [
                            'Nonlinearity (NL)' => 'NL',
                            'Strict Avalanche Criterion (SAC)' => 'SAC',
                            'BIC-NL' => 'BIC_NL',
                            'BIC-SAC' => 'BIC_SAC',
                            'Linear Approximation Probability (LAP)' => 'LAP',
                            'Differential Approximation Probability (DAP)' => 'DAP',
                            'Differential Uniformity (DU)' => 'DU',
                            'Algebraic Degree (AD)' => 'AD',
                            'Transparency Order (TO)' => 'TO',
                            'Correlation Immunity (CI)' => 'CI',
                        ];
                    @endphp

                    @foreach ($map as $title => $key)
                        <div class="bg-white text-slate-800 rounded-xl p-5 shadow">

                            <div class="text-lg font-semibold mb-4">
                                {{ $title }}
                            </div>

                            <div class="space-y-2 text-sm text-slate-600">
                                @php
                                    $section = $analysis[$key] ?? [];
                                    if (!is_array($section)) {
                                        $section = ['value' => $section];
                                    }
                                @endphp

                                @foreach ($section as $k => $v)
                                    <div class="flex justify-between">
                                        <span>{{ $k }}</span>
                                        <span class="font-mono text-slate-800">
                                            {{ is_float($v) ? number_format($v, 4) : $v }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>

                        </div>
                    @endforeach

                </div>
            </div>
        @endif

    </div>

    <script>
        document.addEventListener('click', function(e) {
            if (e.target.matches('.copyBtn')) {
                const card = e.target.closest('.sbox-card');
                navigator.clipboard.writeText(
                    card.dataset.hex + ' ' + card.dataset.bin
                );
                e.target.textContent = 'Copied';
                setTimeout(() => e.target.textContent = 'Copy', 700);
            }
        });

        document.getElementById('copyAll')?.addEventListener('click', function() {
            const cards = [...document.querySelectorAll('.sbox-card')];
            const txt = cards.map(c => c.dataset.hex + ' ' + c.dataset.bin).join('\n');
            navigator.clipboard.writeText(txt);
        });

        document.getElementById('downloadCsv')?.addEventListener('click', function() {
            const cards = [...document.querySelectorAll('.sbox-card')];
            const rows = cards.map((c, i) => `${i},${c.dataset.hex},${c.dataset.dec},${c.dataset.bin}`);
            const csv = ['index,hex,dec,bin', ...rows].join('\n');
            const blob = new Blob([csv], {
                type: 'text/csv'
            });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'sbox.csv';
            a.click();
            URL.revokeObjectURL(url);
        });
    </script>

</body>

</html>
