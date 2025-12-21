<!DOCTYPE html>
<html>

<head>
    <title>Image Encryption & Decryption</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-[#cfe9ff] min-h-screen py-10">

    <style>
        /* Mockup styles */
        .page-title {
            font-weight: 800;
            font-size: 40px;
            color: #042e57;
        }

        .subtitle {
            color: #11456a;
        }

        .tab-active {
            background: #042e57;
            color: white;
            padding: 14px 40px;
            border-radius: 8px;
            font-weight: 700;
        }

        .tab-inactive {
            background: rgba(255, 255, 255, 0.6);
            color: #042e57;
            padding: 14px 36px;
            border-radius: 8px;
            border: 1px solid rgba(4, 46, 87, 0.15);
        }

        .file-panel {
            border: 2px solid rgba(4, 46, 87, 0.25);
            background: rgba(255, 255, 255, 0.35);
            padding: 14px;
            border-radius: 8px;
        }

        .choose-btn {
            background: #e6eef8;
            color: #042e57;
            padding: 8px 12px;
            border-radius: 6px;
            font-weight: 700;
        }

        .key-input {
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid rgba(4, 46, 87, 0.12);
            padding: 14px;
            border-radius: 8px;
            color: #042e57;
            font-weight:600;
        }

        .big-action {
            background: #042e57;
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            font-weight: 700;
            box-shadow: 0 6px 18px rgba(4,46,87,0.12);
        }

        .back-btn {
            background: #042e57;
            color: white;
            padding: 8px 14px;
            border-radius: 8px;
            font-weight: 700;
            text-decoration: none;
            box-shadow: 0 6px 18px rgba(4,46,87,0.08);
            font-size: 14px;
        }

        /* Result area visuals */
        .result-img-box { width: 160px; height: 160px; border-radius: 12px; overflow: hidden; background: #f8fafc; border:1px solid rgba(4,46,87,0.06); display:flex; align-items:center; justify-content:center; }
        .metric-box { background:#dff0ff; border:1px solid rgba(4,46,87,0.18); border-radius:10px; padding:12px 16px; min-width: 260px; min-height:56px; display:flex; flex-direction:column; align-items:flex-start; justify-content:center; }
        .metric-title { color:#042e57; font-weight:800; margin-bottom:6px; }
        .metric-value { color:#042e57; font-size:20px; font-weight:800; }
    </style>

    <div class="max-w-5xl mx-auto bg-white rounded-xl shadow-md p-8">

        <h1 class="page-title text-center mb-1">
            Image Encryption & Decryption
        </h1>
        <p class="text-center subtitle mb-8">
            XOR / S-Box Image Cipher
        </p>
        <!-- Tabs -->
        <div id="tabs" class="flex justify-center gap-6 mb-10">
            <button id="tabEnc" class="tab-active">Encryption</button>
            <button id="tabDec" class="tab-inactive">Decryption</button>
        </div>

        <!-- ================= ENCRYPTION ================= -->
        <div id="panelEnc">

            <form id="encryptForm" class="grid gap-10">
                @csrf
                <div>
                    <h2 class="font-bold text-xl mb-4">Plain Image</h2>

                    <div class="w-full mb-4 file-panel">
                        <label class="flex items-center w-full">
                            <div class="choose-btn">Choose File</div>
                            <span id="encFileName" class="ml-4 text-slate-700">No file chosen</span>
                            <input id="encFileInput" type="file" name="image" required
                                class="opacity-0 absolute w-0 h-0">
                        </label>
                    </div>

                    <h2 class="font-bold text-xl mb-2">Key</h2>
                    <div class="w-full mb-6">
                        <input id="encKey" name="key" required placeholder="Enter Key" class="w-full key-input">
                    </div>

                    <div class="w-full flex items-center justify-between">
                        <a href="/" class="big-action inline-block">Back to Home</a>
                        <button id="encSubmit" type="submit" class="big-action">Encryption</button>
                    </div>
                </div>
            </form>

        </div>

        <!-- ================= DECRYPTION ================= -->
        <div id="panelDec" class="hidden">

            <form id="decryptForm" enctype="multipart/form-data">
                @csrf

                <div class="grid  gap-6">
                    <div>
                        <h2 class="font-bold text-xl mb-4">Cipher Image</h2>

                        <div class="w-full mb-4 file-panel">
                            <label class="flex items-center w-full">
                                <div class="choose-btn">Choose File</div>
                                <span id="decFileName" class="ml-4 text-slate-700">No file chosen</span>
                                <input id="decFileInput" type="file" name="image" required
                                    class="opacity-0 absolute w-0 h-0">
                            </label>
                        </div>

                        <h2 class="font-bold text-xl mb-2">Key</h2>
                        <div class="w-full mb-6">
                            <input id="decKey" name="key" required placeholder="Enter Key"
                                class="w-full key-input">
                        </div>

                        <div class="w-full flex items-center justify-between">
                            <a href="/" class="big-action inline-block">Back to Home</a>
                            <button id="decSubmit" type="submit" class="big-action">Decryption</button>
                        </div>

                    </div>
            </form>

        </div>

    </div>

    <script>
        const encFileInput = document.getElementById('encFileInput');
        const encFileName = document.getElementById('encFileName');
        if (encFileInput) encFileInput.addEventListener('change', (e) => {
            const f = e.target.files && e.target.files[0];
            encFileName.textContent = f ? f.name : 'No file chosen';
        });

        const decFileInputEl = document.getElementById('decFileInput');
        const decFileName = document.getElementById('decFileName');
        if (decFileInputEl) decFileInputEl.addEventListener('change', (e) => {
            const f = e.target.files && e.target.files[0];
            decFileName.textContent = f ? f.name : 'No file chosen';
        });
    </script>

    <div id="resultArea" class="max-w-6xl mx-auto mt-8 hidden">
        <div class="bg-white rounded-xl shadow-md p-6">
            <h2 class="text-2xl font-bold mb-4">Result</h2>

            <div class="flex items-start gap-8 mb-6 justify-center">
                <div class="text-center">
                    <div class="result-img-box mx-auto border">
                        <img id="resultPlain" class="w-full h-full object-contain" alt="Result plain">
                    </div>
                    <div class="mt-3 font-semibold">Plain Image</div>
                </div>
                <div class="text-center">
                    <div class="result-img-box mx-auto border">
                        <img id="resultCipher" class="w-full h-full object-contain" alt="Result cipher">
                    </div>
                    <div class="mt-3 font-semibold">Cipher Image</div>
                </div>
            </div>

            <div id="metricsContainer" class="flex gap-6 justify-center mt-4">
                <div class="metric-box">
                    <div class="metric-title">Entropy</div>
                    <div id="resultEntropy" class="metric-value">&nbsp;</div>
                </div>
                <div class="metric-box">
                    <div class="metric-title">UACI</div>
                    <div id="resultUaci" class="metric-value">&nbsp;</div>
                </div>
                <div class="metric-box">
                    <div class="metric-title">NPCR</div>
                    <div id="resultNpcr" class="metric-value">&nbsp;</div>
                </div>
            </div>

        </div>
    </div>

    <script>
        const tabEnc = document.getElementById('tabEnc');
        const tabDec = document.getElementById('tabDec');
        const panelEnc = document.getElementById('panelEnc');
        const panelDec = document.getElementById('panelDec');

        tabEnc.onclick = () => {
            tabEnc.className = 'tab-active';
            tabDec.className = 'tab-inactive';
            panelEnc.classList.remove('hidden');
            panelDec.classList.add('hidden');
            const resultArea = document.getElementById('resultArea');
            if (resultArea) resultArea.classList.add('hidden');
        };

        tabDec.onclick = () => {
            tabDec.className = 'tab-active';
            tabEnc.className = 'tab-inactive';
            panelDec.classList.remove('hidden');
            panelEnc.classList.add('hidden');
            const resultArea = document.getElementById('resultArea');
            if (resultArea) resultArea.classList.add('hidden');
        };
        document.getElementById('encryptForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            try {
                const formEl = this;
                const formData = new FormData(formEl);
                const file = formData.get('image');

                const resultArea = document.getElementById('resultArea');
                const rPlain = document.getElementById('resultPlain');
                const rCipher = document.getElementById('resultCipher');
                const rEnt = document.getElementById('resultEntropy');
                const rUaci = document.getElementById('resultUaci');
                const rNpcr = document.getElementById('resultNpcr');
                const metricsContainer = document.getElementById('metricsContainer');

                const plainUrl = (file && file.size) ? URL.createObjectURL(file) : '';
                if (rPlain) rPlain.src = plainUrl;

                if (metricsContainer) metricsContainer.classList.remove('hidden');
                if (rEnt) rEnt.textContent = 'loading...';
                if (rUaci) rUaci.textContent = 'loading...';
                if (rNpcr) rNpcr.textContent = 'loading...';

                const res = await fetch('/encrypt-image', {
                    method: 'POST',
                    body: formData
                });

                if (!res.ok) {
                    const text = await res.text();
                    console.error('Server returned non-OK:', text);
                    alert('Encryption failed: ' + (text || res.statusText));
                    if (rEnt) rEnt.textContent = 'error';
                    if (rUaci) rUaci.textContent = 'error';
                    if (rNpcr) rNpcr.textContent = 'error';
                    return;
                }

                const data = await res.json();

                if (data.error) {
                    alert('Backend error: ' + (data.error || JSON.stringify(data)));
                    if (rEnt) rEnt.textContent = 'error';
                    if (rUaci) rUaci.textContent = 'error';
                    if (rNpcr) rNpcr.textContent = 'error';
                    return;
                }

                if (rCipher && data.cipher_image) rCipher.src = 'data:image/png;base64,' + data.cipher_image;

                if (rEnt) rEnt.textContent = data.entropy ?? '';
                if (rUaci) rUaci.textContent = data.uaci ?? '';
                if (rNpcr) rNpcr.textContent = data.npcr ?? '';
                if (metricsContainer) metricsContainer.classList.remove('hidden');

                if (resultArea) {
                    resultArea.classList.remove('hidden');
                    resultArea.scrollIntoView({
                        behavior: 'smooth'
                    });
                }

            } catch (err) {
                console.error(err);
                alert('Request failed: ' + err.message);
                const rEnt = document.getElementById('resultEntropy');
                const rUaci = document.getElementById('resultUaci');
                const rNpcr = document.getElementById('resultNpcr');
                if (rEnt) rEnt.textContent = '';
                if (rUaci) rUaci.textContent = '';
                if (rNpcr) rNpcr.textContent = '';
            }
        });

        const decForm = document.getElementById('decryptForm');

        decForm.addEventListener('submit', async function(e) {
            e.preventDefault();

            try {
                const formData = new FormData(this);
                const file = formData.get('image');

                const resultArea2 = document.getElementById('resultArea');
                const rPlain = document.getElementById('resultPlain');
                const rCipher = document.getElementById('resultCipher');
                const rEnt = document.getElementById('resultEntropy');
                const rUaci = document.getElementById('resultUaci');
                const rNpcr = document.getElementById('resultNpcr');
                const metricsContainer = document.getElementById('metricsContainer');

                const cipherUrl = (file && file.size) ? URL.createObjectURL(file) : '';
                if (rCipher) rCipher.src = cipherUrl;

                if (metricsContainer) metricsContainer.classList.add('hidden');
                if (rEnt) rEnt.textContent = '';
                if (rUaci) rUaci.textContent = '';
                if (rNpcr) rNpcr.textContent = '';

                const res = await fetch('/decrypt-image', {
                    method: 'POST',
                    body: formData
                });

                if (!res.ok) {
                    const text = await res.text();
                    alert('Decryption failed: ' + (text || res.statusText));
                    if (rEnt) rEnt.textContent = 'error';
                    if (rUaci) rUaci.textContent = 'error';
                    if (rNpcr) rNpcr.textContent = 'error';
                    return;
                }

                const data = await res.json();

                if (data.error) {
                    alert('Backend error: ' + (data.error || JSON.stringify(data)));
                    if (rEnt) rEnt.textContent = 'error';
                    if (rUaci) rUaci.textContent = 'error';
                    if (rNpcr) rNpcr.textContent = 'error';
                    return;
                }

                if (rPlain && data.plain_image) rPlain.src = 'data:image/png;base64,' + data.plain_image;

                if (rEnt) rEnt.textContent = data.entropy ?? '';
                if (rUaci) rUaci.textContent = data.uaci ?? '';
                if (rNpcr) rNpcr.textContent = data.npcr ?? '';

                if (resultArea2) {
                    resultArea2.classList.remove('hidden');
                    resultArea2.scrollIntoView({
                        behavior: 'smooth'
                    });
                }

            } catch (err) {
                console.error(err);
                alert('Request failed: ' + err.message);
                const rEnt = document.getElementById('resultEntropy');
                const rUaci = document.getElementById('resultUaci');
                const rNpcr = document.getElementById('resultNpcr');
                if (rEnt) rEnt.textContent = '';
                if (rUaci) rUaci.textContent = '';
                if (rNpcr) rNpcr.textContent = '';
            }
        });
    </script>

</body>

</html>
