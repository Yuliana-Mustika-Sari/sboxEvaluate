<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>AES S-Box Analyzer</title>
    @vite('resources/css/app.css')
    <style>
        body { background: #cfe9ff; }
        .nav-link{ color:#042e57; font-weight:700 }
        .hero-title{ font-family: 'Georgia', serif; font-size:44px; font-weight:800; color:#042e57 }
        .card-dark{ background:#042e57; color:white; border-radius:10px; padding:22px; }
        .card-light{ background: rgba(255,255,255,0.9); border-radius:10px; padding:18px; border:1px solid rgba(4,46,87,0.12)}
        .cta{ background:#042e57; color:white; padding:12px 24px; border-radius:10px; font-weight:700 }
        .team-card{ background:#042e57; color:white; padding:18px; border-radius:10px; text-align:center; }
    </style>
</head>
<body class="min-h-screen font-sans">
    <header class="max-w-6xl mx-auto p-6 flex justify-between items-center">
        <div class="text-2xl font-bold text-blue-900">AES S-Box Analyzer</div>
        <nav class="flex gap-6">
            <a class="nav-link" href="/">Home</a>
            <a class="nav-link" href="#features">Features</a>
            <a class="nav-link" href="#team">Team</a>
        </nav>
    </header>

    <main class="max-w-4xl mx-auto text-center py-12">
        <h1 class="hero-title">AES S-Box Analyzer</h1>
        <p class="mt-6 text-blue-900/90">Aplikasi untuk menganalisis S-Box pada algoritma AES guna memahami proses substitusi dan keamanan kriptografi.</p>
        <div class="mt-8">
            <a class="cta inline-block" href="/image-encryption">Start Analyzing Now</a>
        </div>
    </main>

    <section class="max-w-6xl mx-auto p-8">
        <h2 class="text-2xl font-bold text-blue-900 mb-6">Explore Features</h2>

        <div class="grid grid-cols-3 gap-6">
            <a href="/affine" class="block transform hover:scale-105 transition">
                <div class="card-dark cursor-pointer">
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-full bg-white/20"></div>
                        <div>
                            <div class="text-lg font-bold">Affine Transformation Matrix</div>
                            <div class="text-sm mt-2 text-white/90">Memproses transformasi affine dengan input matriks 8x8 (8 row) dan constant vector, lalu menampilkan hasil transformasi.</div>
                        </div>
                    </div>
                </div>
            </a>

            <a href="/crypto" class="block transform hover:scale-105 transition">
                <div class="card-light cursor-pointer">
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-full bg-blue-900"></div>
                        <div>
                            <div class="text-lg font-bold text-blue-900">Encryption and Decryption</div>
                            <div class="text-sm mt-2 text-blue-900/80">Melakukan enkripsi dan dekripsi teks menggunakan AES dengan input plaintext/ciphertext dan secret key.</div>
                        </div>
                    </div>
                </div>
            </a>

            <a href="/image-encryption" class="block transform hover:scale-105 transition">
                <div class="card-dark cursor-pointer">
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 rounded-full bg-white/20"></div>
                        <div>
                            <div class="text-lg font-bold">Image Encryption and Decryption</div>
                            <div class="text-sm mt-2 text-white/90">Melakukan enkripsi dan dekripsi gambar menggunakan AES untuk menjaga keamanan data.</div>
                        </div>
                    </div>
                </div>
            </a>
        </div>
    </section>

    <section id="team" class="max-w-6xl mx-auto p-8">
        <h2 class="text-2xl font-bold text-blue-900 mb-6">Meet Our Team</h2>

        <div class="grid grid-cols-2 gap-6">
            <div class="team-card">Khusnun Najwa Ramdhani<br><span class="block mt-3 font-bold">2304130008</span></div>
            <div class="team-card">Yuliana Mustika Sari<br><span class="block mt-3 font-bold">2304130016</span></div>
            <div class="team-card">Sekar Tri Handayani<br><span class="block mt-3 font-bold">2304130031</span></div>
            <div class="team-card">Isna Nur Azizah<br><span class="block mt-3 font-bold">2304130033</span></div>
        </div>
    </section>

</body>
</html>
