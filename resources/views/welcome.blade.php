<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Carrera de Psicología</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet">
    {{-- CSS principal --}}
    <link rel="stylesheet" href="{{ asset('build/assets/app-BLQnzmJG.css') }}">

    {{-- JS principal --}}
    <script src="{{ asset('build/assets/app-Bj43h_rG.js') }}" defer></script>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <style>
            /* …tu Tailwind compilado… */
        </style>
    @endif

    <style>
        :root {
            --bg: #fdfdfc;
            --text: #1b1b18;
            --mute: #706f6c;
            --accent: #022873;
        }

        body {
            background: var(--bg);
            color: var(--text);
            font-family: 'Inter', sans-serif;
        }

        .btn {
            background: var(--accent);
            color: #fff;
            padding: .75rem 1.75rem;
            border-radius: .75rem;
            font-weight: 600;
            box-shadow: 0 8px 20px -6px var(--accent);
            transition: background .25s;
            display: inline-block;
            text-align: center;
        }

        .btn:hover {
            background: #BF0413;
        }

        .half-img {
            object-fit: cover;
            width: 100%;
            height: 100vh;
            max-height: 100vh;
        }
    </style>
</head>

<body class="flex flex-col lg:flex-row min-h-screen">

    {{-- MITAD IZQUIERDA: FOTO --}}
    <figure class="w-full lg:w-1/2 order-first lg:order-none">
        <img src="https://i.ibb.co/9HT8rZQs/561655017-122212604918267909-1596460493110961722-n.jpg"
            alt="Psicología"
            class="w-full h-64 sm:h-80 md:h-96 lg:h-screen object-cover">
    </figure>

    {{-- MITAD DERECHA: CONTENIDO --}}
    <section class="w-full lg:w-1/2 flex items-center justify-center px-4 py-8 sm:px-8 sm:py-12 lg:px-16 lg:py-12">
        <div class="max-w-xl space-y-6 text-center lg:text-left">

            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold leading-tight">
                Tú cuidas la salud mental de otros.<br>
                <span class="text-[#BF0413]">Nosotros cuidamos tu formación.</span>
            </h1>

            <p class="text-base sm:text-lg text-[#706f6c] leading-relaxed">
                Carrera de Psicología con enfoque humano, científico y actual. Desarrollo personal continuo, prácticas
                desde el primer año y salida laboral real.
            </p>

            <ul class="space-y-1 sm:space-y-2 text-[#1b1b18] text-sm sm:text-base">
                <li>✔ Psicología 360°: clínica, educativa, organizacional</li>
                <li>✔ Laboratorio propio y centro de prácticas</li>
                <li>✔ Titulación oficial + habilitación profesional</li>
            </ul>

            <div class="pt-4 flex flex-col sm:flex-row sm:space-x-4 space-y-2 sm:space-y-0 justify-center lg:justify-start">
                @if (Route::has('login'))
                    @auth
                        <script>window.location = "{{ url('/admin/estudiantes') }}";</script>
                    @else
                        <!-- Botón iniciar sesión -->
                        <a href="{{ route('login') }}" class="btn w-full sm:w-auto">Iniciar sesión</a>

                        <!-- Botón descargar app -->
                        <a href="https://drive.google.com/uc?export=download&id=1JFPGeqnQQlZoaDKKqaV2tKxIcW-Cn1zd"
                           class="btn w-full sm:w-auto bg-green-600 hover:bg-green-700">
                            Descargar App para Android
                        </a>
                    @endauth
                @endif
            </div>

        </div>
    </section>

</body>

</html>
