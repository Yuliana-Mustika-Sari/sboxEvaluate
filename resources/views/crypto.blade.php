<!DOCTYPE html>
<html>

<head>
    <title>Encryption & Decryption</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-[#cfe9ff] min-h-screen py-10">

    <style>
        .back-btn { background: #042e57; color: white; padding: 8px 14px; border-radius: 8px; font-weight:700; text-decoration:none; }
        .primary-btn { background: #042e57; color:white; padding:10px 18px; border-radius:8px; }
        .tab-active { background: #042e57; color: #fff; padding: 8px 16px; border-radius:8px; font-weight:700; }
        .tab-inactive { background: #fff; color: #042e57; padding: 8px 16px; border-radius:8px; border:1px solid rgba(4,46,87,0.12); }
    </style>

    <div class="max-w-5xl mx-auto bg-white rounded-xl shadow-md p-8">
        <h1 class="text-2xl md:text-3xl lg:text-4xl font-extrabold text-center mb-1">Encryption & Decryption</h1>
        <p class="text-center text-gray-500 mb-6">XOR Cipher Implementation</p>

        <!-- Tabs -->
        <div id="tabs" data-mode="{{ session('mode', 'enc') }}" class="flex items-center justify-center gap-4 mb-6">
            <button id="tabEnc" class="tab-active">Encryption</button>
            <button id="tabDec" class="tab-inactive">Decryption</button>
        </div>

        <div class="mx-auto max-w-3xl">
            <!-- Encryption panel -->
            <div id="panelEnc">
                <form method="POST" action="/encrypt" class="space-y-3">
                    @csrf
                    <label class="block text-lg font-bold">Plaintext</label>
                    <input name="plaintext" placeholder="Enter Plaintext"
                        class="w-full bg-blue-50 border border-blue-200 px-3 py-3 rounded-md placeholder-blue-300 text-slate-700 font-medium">

                    <label class="block text-lg font-bold">Key</label>
                    <input name="key" placeholder="Enter Key"
                        class="w-full bg-blue-50 border border-blue-200 px-3 py-3 rounded-md placeholder-blue-300 text-slate-700 font-medium">

                    @if (session('ciphertext'))
                        <div class="bg-blue-50 p-3 rounded-md font-mono wrap-break-words">{{ session('ciphertext') }}
                        </div>
                    @endif

                    <div class="flex items-center justify-between pt-3">
                        <a href="/" class="back-btn">Back to Home</a>
                        <button class="primary-btn font-bold">
                            Encrypt
                        </button>
                    </div>
                </form>
            </div>

            <div id="panelDec" class="hidden">
                <form method="POST" action="/decrypt" class="space-y-3">
                    @csrf
                    <label class="block text-lg font-bold ">Ciphertext</label>
                    <input name="ciphertext" placeholder="Enter Ciphertext"
                        class="w-full bg-blue-50 border border-blue-200 px-3 py-3 rounded-md placeholder-blue-300 text-slate-700 font-medium">

                    <label class="block text-lg font-bold ">Key</label>
                    <input name="key" placeholder="Enter Key"
                        class="w-full bg-blue-50 border border-blue-200 px-3 py-3 rounded-md placeholder-blue-300 text-slate-700 font-medium">

                    @if (session('plaintext'))
                        <div class="bg-blue-50 p-3 rounded-md wrap-break-words">{{ session('plaintext') }}</div>
                    @endif
                    <div class="flex items-center justify-between pt-3">
                        <a href="/" class="back-btn">Back to Home</a>
                        <button class="primary-btn">
                            Decrypt
                        </button>
                </form>
            </div>
        </div>

    </div>

    <script>
        (function() {
            const tabEnc = document.getElementById('tabEnc');
            const tabDec = document.getElementById('tabDec');
            const panelEnc = document.getElementById('panelEnc');
            const panelDec = document.getElementById('panelDec');
            const tabs = document.getElementById('tabs');

            function activateEnc() {
                tabEnc.className = 'tab-active';
                tabDec.className = 'tab-inactive';
                panelEnc.classList.remove('hidden');
                panelDec.classList.add('hidden');
            }

            function activateDec() {
                tabDec.className = 'tab-active';
                tabEnc.className = 'tab-inactive';
                panelDec.classList.remove('hidden');
                panelEnc.classList.add('hidden');
            }
            tabEnc.addEventListener('click', activateEnc);
            tabDec.addEventListener('click', activateDec);

            const mode = tabs.dataset.mode || 'enc';
            if (mode === 'dec') activateDec();
            else activateEnc();
        })();
    </script>

</body>

</html>
