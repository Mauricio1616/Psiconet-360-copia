<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Psiconet360' }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles

    <style>
        :root {
            --blue: #0a2f6b;
            --blue-dark: #082555;
            --red: #BF0413;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #f4f6f8;
        }

        .btn-primary {
            background: var(--blue);
            color: #fff;
            padding: .75rem 1.5rem;
            border-radius: .75rem;
            font-weight: 600;
            box-shadow: 0 8px 20px -6px rgba(0, 0, 0, .3);
        }

        .btn-primary:hover {
            background: var(--blue-dark);
        }

        .btn-green {
            background: #16a34a;
            color: #fff;
            padding: .75rem 1.5rem;
            border-radius: .75rem;
            font-weight: 600;
        }

        .btn-green:hover {
            background: #15803d;
        }
    </style>
</head>

<body class="pt-20 bg-gray-100 font-sans flex flex-col min-h-screen">

    {{-- NAVBAR --}}
    <nav class="fixed top-0 left-0 w-full bg-c-pri shadow z-50">
        <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between">

            {{-- LOGO --}}
            <div class="font-bold text-lg text-white">
                PSICONET360
            </div>

            {{-- MENÚ --}}
            <div class="flex items-center space-x-6 text-sm font-medium text-white gap-3 ">
                <a wire:navigate href="{{ url('/') }}" class="hover:underline">Inicio</a>
                <a wire:navigate href="{{ route('memorias') }}" class="hover:underline">Memorias</a>
                <a wire:navigate href="{{ route('boletines') }}" class="hover:underline">Boletines</a>
            </div>

            {{-- AUTH --}}
            <div class="flex items-center space-x-3">
                @guest
                    <a wire:navigate href="{{ route('login') }}" class="w-10 h-10 flex items-center justify-center 
                      rounded-full bg-white 
                      hover:bg-gray-100 transition" title="Iniciar sesión">
                      <i class="fa-solid fa-user text-c-pri"></i>
                    </a>

                @else
                    <a wire:navigate href="{{ route('admin.panel') }}" class="px-4 py-2 rounded-lg bg-white text-c-pri font-semibold
                              hover:bg-gray-100 transition">
                        <i class="fa-solid fa-user text-c-pri"></i>
                    </a>
                @endguest
            </div>

        </div>
    </nav>


    {{-- CONTENIDO --}}
    <main class="flex-grow">
        {{ $slot }}
    </main>

    {{-- FOOTER --}}
    <footer class="bg-c-pri text-white py-10 mt-20">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <h3 class="font-bold mb-2">PSICONET360</h3>
                <p class="text-sm text-blue-200">
                    Plataforma académica de la Carrera de Psicología.
                </p>
            </div>

            <div>
                <h3 class="font-bold mb-2">Enlaces</h3>
                <ul class="text-sm space-y-1">
                    <li><a href="{{ url('/') }}">Inicio</a></li>
                    <li><a href="{{ route('memorias') }}">Memorias</a></li>
                    <li><a href="{{ route('boletines') }}">Boletines</a></li>
                </ul>
            </div>

            <div>
                <h3 class="font-bold mb-2">Contacto</h3>
                <p class="text-sm text-blue-200">
                    Carrera de Psicología<br>
                    Bolivia
                </p>
            </div>
        </div>

        <div class="text-center text-xs text-blue-200 mt-8">
            © {{ date('Y') }} PSICONET360
        </div>
    </footer>

    @livewireScripts
</body>

</html>