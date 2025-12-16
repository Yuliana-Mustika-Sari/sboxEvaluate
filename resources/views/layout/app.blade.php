<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>S-Box Evaluator</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        :root {
            --bg-main: #020617;
            --card-bg: rgba(15, 23, 42, .75);
            --border-soft: rgba(255, 255, 255, .08);
            --neon-blue: #38bdf8;
            --neon-purple: #a855f7;
            --neon-pink: #ec4899;
            --text-main: #e5e7eb;
            --text-muted: #9ca3af;
        }

        body {
            background:
                radial-gradient(1200px 600px at 10% 10%, rgba(168, 85, 247, .25), transparent 40%),
                radial-gradient(900px 500px at 90% 20%, rgba(56, 189, 248, .25), transparent 40%),
                radial-gradient(900px 600px at 50% 90%, rgba(236, 72, 153, .2), transparent 45%),
                linear-gradient(180deg, #020617, #020617);
            color: var(--text-main);
            min-height: 100vh;
        }

        .page-card {
            background: var(--card-bg);
            border: 1px solid var(--border-soft);
            border-radius: 18px;
            padding: 22px;
            backdrop-filter: blur(14px) saturate(130%);
            box-shadow: 0 20px 50px rgba(0, 0, 0, .6);
            position: relative;
            overflow: hidden;
        }

        .page-card::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(120deg,
                    transparent 30%,
                    rgba(255, 255, 255, .06),
                    transparent 70%);
            opacity: .3;
            pointer-events: none;
        }

        input,
        textarea,
        pre {
            background: rgba(0, 0, 0, .55);
            border: 1px solid var(--border-soft);
            border-radius: 12px;
            color: var(--text-main);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--neon-blue), var(--neon-purple));
            color: #020617;
            font-weight: 600;
            padding: 10px 18px;
            border-radius: 12px;
            box-shadow: 0 0 25px rgba(56, 189, 248, .45);
            transition: .25s;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 0 40px rgba(168, 85, 247, .6);
        }

        .btn-ghost {
            background: rgba(255, 255, 255, .06);
            color: var(--text-muted);
            padding: 10px 18px;
            border-radius: 12px;
            transition: .2s;
        }

        .btn-ghost:hover {
            background: rgba(255, 255, 255, .12);
            color: #fff;
        }

        .accent-text {
            background: linear-gradient(135deg, var(--neon-blue), var(--neon-pink));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
</head>

<body class="antialiased">
    <main class="min-h-screen">
        @yield('content')
    </main>

    @stack('scripts')
</body>

</html>
