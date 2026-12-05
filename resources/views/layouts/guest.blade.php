
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>FoodSave - Selamatkan Makanan</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'DM Sans', sans-serif;
            background: #f5f7f2;
        }

        .auth-wrapper {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        .brand-panel {
            position: relative;
            overflow: hidden;
            background: linear-gradient(145deg, #174c3c, #10392f);
            color: white;
            padding: 55px 9%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .brand-circle {
            position: absolute;
            border-radius: 50%;
            background: rgba(255,255,255,.045);
        }

        .auth-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 45px 25px;
        }

        .auth-card {
            width: 100%;
            max-width: 440px;
        }

        .auth-input {
            width: 100%;
            margin-top: 8px;
            padding: 13px 15px;
            border: 1px solid #dce5dc;
            border-radius: 12px;
            background: #fbfcfa;
            color: #243b30;
            outline: none;
            transition: .2s;
        }

        .auth-input:focus {
            border-color: #3b8c68;
            box-shadow: 0 0 0 3px rgba(59,140,104,.12);
        }

        .auth-label {
            font-size: 14px;
            font-weight: 600;
            color: #344b3e;
        }

        .auth-button {
            width: 100%;
            padding: 14px;
            border-radius: 12px;
            background: #24664d;
            color: white;
            font-weight: 700;
            transition: .2s;
        }

        .auth-button:hover {
            background: #174c3c;
            transform: translateY(-1px);
        }

        @media (max-width: 768px) {
            .auth-wrapper {
                grid-template-columns: 1fr;
            }

            .brand-panel {
                min-height: 230px;
                padding: 28px;
            }

            .brand-description {
                display: none;
            }

            .auth-panel {
                padding: 35px 22px;
                align-items: flex-start;
            }
        }
    </style>
</head>

<body>
    <main class="auth-wrapper">

        <!-- Panel Identitas FoodSave -->
        <section class="brand-panel">

            <div class="brand-circle" style="width:350px;height:350px;top:-120px;right:-100px;"></div>
            <div class="brand-circle" style="width:250px;height:250px;bottom:40px;left:-120px;"></div>

            <div class="relative z-10">
                <a href="/" class="inline-flex items-center gap-3">
                    <div class="w-11 h-11 rounded-xl bg-white flex items-center justify-center text-2xl">
                        🌱
                    </div>
                    <span class="text-2xl font-extrabold tracking-tight">FoodSave</span>
                </a>
            </div>

            <div class="relative z-10 brand-description">
                <div class="mb-6 inline-flex rounded-full px-4 py-2 text-sm font-semibold"
                     style="background:rgba(255,255,255,.12);">
                    🌍 Bersama Mengurangi Food Waste
                </div>

                <h1 class="text-4xl lg:text-5xl font-extrabold leading-tight mb-6">
                    Selamatkan<br>
                    Makanan,<br>
                    <span style="color:#a9e4bd;">Bagikan Harapan.</span>
                </h1>

                <p class="text-base leading-7 max-w-md" style="color:#d1e4d8;">
                    Menghubungkan pelaku usaha dengan masyarakat
                    untuk berbagi makanan berlebih dan menciptakan
                    dampak positif bagi lingkungan.
                </p>

                <div class="mt-10 flex items-center gap-3">
                    <div class="flex -space-x-2">
                        <span class="w-9 h-9 rounded-full bg-emerald-200 border-2 border-emerald-900 flex items-center justify-center">🍞</span>
                        <span class="w-9 h-9 rounded-full bg-yellow-200 border-2 border-emerald-900 flex items-center justify-center">🥗</span>
                        <span class="w-9 h-9 rounded-full bg-orange-200 border-2 border-emerald-900 flex items-center justify-center">🍎</span>
                    </div>
                    <span class="text-sm" style="color:#d1e4d8;">
                        Satu aksi kecil, dampak besar.
                    </span>
                </div>
            </div>

            <div class="relative z-10 text-sm" style="color:#b8d2c2;">
                © {{ date('Y') }} FoodSave Platform · SDG 2 Zero Hunger
            </div>
        </section>

        <!-- Panel Form -->
        <section class="auth-panel">
            <div class="auth-card">
                {{ $slot }}
            </div>
        </section>

    </main>
</body>
</html>
