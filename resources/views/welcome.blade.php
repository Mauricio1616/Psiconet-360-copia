<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Carrera de Psicología</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet">
    {{-- CSS principal --}}
    <link rel="stylesheet" href="{{ asset('build/assets/app-rZrIxLzV.css') }}">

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
        }

        .btn:hover {
            background: #BF0413;
        }

        .half-img {
            object-fit: cover;
            width: 100%;
            height: 100vh;
            /* siempre altura completa */
            max-height: 100vh;
        }
    </style>
</head>

<body class="flex flex-col lg:flex-row min-h-screen">

    {{-- MITAD IZQUIERDA: FOTO --}}
    <figure class="w-full lg:w-1/2 order-first lg:order-none">
        <img src="https://i.ibb.co/1GkXdJV9/assets-task-01k5c1xfdvege85ps8bz8rszpw-1758120163-img-0.jpg"
            alt="Psicología" class="half-img">
    </figure>

    {{-- MITAD DERECHA: CONTENIDO --}}
    <section class="w-full lg:w-1/2 flex items-center justify-center px-8 py-12 lg:px-16">
        <div class="max-w-xl space-y-6">

            <h1 class="text-4xl lg:text-5xl font-bold leading-tight">
                Tú cuidas la mente de otros.<br>
                <span class="text-[#BF0413]">Nosotros cuidamos tu formación.</span>
            </h1>

            <p class="text-lg text-[#706f6c] leading-relaxed">
                Carrera de Psicología con enfoque humano, científico y actual. Desarrollo personal continuo, prácticas
                desde el primer año y salida laboral real.
            </p>

            <ul class="space-y-2 text-[#1b1b18]">
                <li>✔ Psicología 360°: clínica, educativa, organizacional</li>
                <li>✔ Laboratorio propio y centro de prácticas</li>
                <li>✔ Titulación oficial + habilitación profesional</li>
            </ul>

            <div class="pt-4">
                @if (Route::has('login'))
                    @auth
                        <script>
                            window.location = "{{ url('/admin/estudiantes') }}";
                        </script>
                    @else
                        <a href="{{ route('login') }}" class="btn inline-block">Iniciar sesión</a>
                    @endauth
                @endif
            </div>
        </div>
    </section>

</body>

</html>
