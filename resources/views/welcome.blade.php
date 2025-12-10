<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bagas SJW - Portfolio</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Rajdhani:wght@500;700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --cyber-yellow: #fcee0a;
            --cyber-blue: #00f0ff;
            --cyber-red: #ff003c;
            --cyber-black: #050505;
            --cyber-dark: #121212;
        }

        body {
            background-color: var(--cyber-black);
            color: var(--cyber-yellow);
            font-family: 'Rajdhani', sans-serif;
            overflow-x: hidden;
            /* Grid Background Effect */
            background-image: 
                linear-gradient(rgba(0, 240, 255, 0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(0, 240, 255, 0.03) 1px, transparent 1px);
            background-size: 40px 40px;
        }

        /* Font Judul Utama */
        h1, h2, .cyber-font {
            font-family: 'Orbitron', sans-serif;
            text-transform: uppercase;
        }

        /* Efek Garis Scan TV Lama */
        .scanlines {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to bottom, rgba(255,255,255,0), rgba(255,255,255,0) 50%, rgba(0,0,0,0.1) 50%, rgba(0,0,0,0.1));
            background-size: 100% 4px;
            pointer-events: none;
            z-index: 10;
        }

        /* Cyberpunk Card Style */
        .cyber-card {
            background-color: rgba(20, 20, 20, 0.8);
            border: 2px solid var(--cyber-yellow);
            position: relative;
            box-shadow: 5px 5px 0px var(--cyber-blue);
            transition: all 0.3s ease;
            clip-path: polygon(
                0 0, 
                100% 0, 
                100% 85%, 
                95% 100%, 
                0 100%
            );
        }

        .cyber-card:hover {
            transform: translate(-2px, -2px);
            box-shadow: 8px 8px 0px var(--cyber-red);
        }

        /* Glitch Text Effect */
        .glitch-text {
            position: relative;
            color: var(--cyber-yellow);
            font-weight: 900;
            text-shadow: 2px 2px 0px var(--cyber-red);
        }

        /* Tombol Khas Cyberpunk */
        .cyber-btn {
            background: var(--cyber-blue);
            color: var(--cyber-black);
            border: none;
            font-family: 'Orbitron', sans-serif;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 2px;
            clip-path: polygon(10% 0, 100% 0, 100% 70%, 90% 100%, 0 100%, 0 30%);
            transition: 0.2s;
        }
        
        .cyber-btn:hover {
            background: var(--cyber-yellow);
            cursor: pointer;
        }
    </style>
</head>
<body class="antialiased flex items-center justify-center min-h-screen">

    <div class="scanlines"></div>

    <div class="relative w-full max-w-2xl p-6 z-20">
        
        <div class="flex justify-between items-center mb-4 text-cyan-400 text-sm tracking-widest cyber-font">
            <span>SYSTEM: ONLINE</span>
            <span>Bagas DATABASE // VER 1.0</span>
        </div>

        <div class="cyber-card p-10 text-center">
            
            <div class="w-24 h-24 mx-auto mb-6 bg-yellow-400 rounded-full border-4 border-cyan-400 flex items-center justify-center overflow-hidden relative">
                <span class="text-4xl text-black font-bold">B</span>
                <div class="absolute inset-0 bg-black opacity-10" style="clip-path: polygon(30% 0, 40% 0, 20% 100%, 10% 100%);"></div>
            </div>

            <h1 class="text-5xl md:text-6xl mb-2 glitch-text tracking-wider">
                BAGAS SJW
            </h1>

            <div class="h-1 w-24 bg-cyan-400 mx-auto my-4"></div>

            <div class="space-y-2 mb-8">
                <p class="text-2xl text-white tracking-widest">
                    <span class="text-cyan-400">NIM:</span> 2306018
                </p>
                <p class="text-xl text-gray-300">
                    <span class="text-red-500 font-bold">KELAS:</span> A - INFORMATIKA
                </p>
                <p class="text-sm text-gray-400 mt-4 font-mono">
                    INSTITUT TEKNOLOGI GARUT
                </p>
            </div>

            <div class="flex flex-col md:flex-row gap-4 justify-center mt-8">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="cyber-btn px-8 py-3">
                            ACCESS DASHBOARD
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="cyber-btn px-8 py-3">
                            NETRUNNER LOGIN
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="cyber-btn px-8 py-3 bg-red-600 text-white hover:bg-white hover:text-black">
                                REGISTER ID
                            </a>
                        @endif
                    @endauth
                @endif
            </div>

        </div>

        <div class="text-center mt-6 text-xs text-gray-500 font-mono">
            &copy; Bagas budak NIGHT CITY - ALL RIGHTS RESERVED
        </div>

    </div>

</body>
</html>