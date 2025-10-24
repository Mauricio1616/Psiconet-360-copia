<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Psiconet-360</title>

    <script src="https://cdn.tailwindcss.com"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{-- <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script> --}}
    <script src="https://kit.fontawesome.com/97cfb591ae.js" crossorigin="anonymous"></script>
    {{-- CSS principal --}}
    <link rel="stylesheet" href="{{ asset('build/assets/app-BLQnzmJG.css') }}">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfobject/2.2.12/pdfobject.min.js"></script>

    {{-- JS principal --}}
    {{-- <script src="{{ asset('build/assets/app-Bj43h_rG.js') }}" defer></script> --}}
    {{-- text necrita --}}
    {{-- <link rel="stylesheet" href="//unpkg.com/jodit@4.1.16/es2021/jodit.min.css"> --}}
    {{-- pwa --}}
    @laravelPWA
    @livewireStyles
</head>

<body class="bg-gray-100">
    <!-- Navbar -->
    @livewire('est-nav-layout')

    {{-- Navbar cuando esté en modo móvil --}}
    @livewire('est-nav-layout-mobile')

    {{-- Contenedor principal: sidebar escritorio + contenido --}}
    <div class="flex h-screen overflow-hidden">

        {{-- Sidebar: solo visible en escritorio --}}
        <aside
            class="hidden sm:flex sm:w-100 bg-white text-c-pri flex-col rounded-xl shadow-sm border border-gray-200
          transition hover:bg-gray-100">
            @livewire('est-sidebar-layout')
        </aside>

        {{-- Contenido dinámico --}}
        <main class="flex-1 bg-gray-100 overflow-auto">
            {{ $slot }}
        </main>
        {{-- Contenido dinámico --}}
        {{-- <main class="flex-1 bg-gray-100 p-6 overflow-auto">
        {{ $slot }}
    </main> --}}
    </div>


    @livewireScripts
    @stack('scripts')
    <!-- Include the Jodit JS Library -->
    <script src="//unpkg.com/jodit@4.1.16/es2021/jodit.min.js"></script>
</body>

</html>
