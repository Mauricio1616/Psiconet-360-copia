<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administrador</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    @livewireStyles
</head>

<body class="bg-gray-100 flex">

    <!-- Sidebar -->
    <aside class="w-64 bg-gray-800 text-white min-h-screen">
        <div class="p-6 text-2xl font-bold">AdminPanel</div>
        <nav class="mt-6">
            <a href="{{ route('admin.panel') }}"
                class="block py-2 px-6 hover:bg-gray-700 rounded transition">Dashboard</a>
            {{-- <a href="{{ route('admin.users') }}" class="block py-2 px-6 hover:bg-gray-700 rounded transition">Usuarios</a> --}}
            {{-- <a href="{{ route('admin.reports') }}" class="block py-2 px-6 hover:bg-gray-700 rounded transition">Reportes</a> --}}
            <a href="{{ route('profile.show') }}" class="block py-2 px-6 hover:bg-gray-700 rounded transition">Mi
                Perfil</a>

            <a href="{{ route('profile.show') }}" class="block py-2 px-6 hover:bg-gray-700 rounded transition">Publicaciones</a>
            <a href="{{ route('profile.show') }}" class="block py-2 px-6 hover:bg-gray-700 rounded transition">Reportes</a>
             <a href="{{ route('profile.show') }}" class="block py-2 px-6 hover:bg-gray-700 rounded transition">Roles</a>
            <a href="{{ route('profile.show') }}" class="block py-2 px-6 hover:bg-gray-700 rounded transition">Configuración</a>
            <form method="POST" action="{{ route('logout') }}" x-data>
                @csrf
                <button type="submit" class="w-full text-left py-2 px-6 hover:bg-gray-700 rounded transition">Cerrar
                    sesión</button>
            </form>
        </nav>
    </aside>

    <!-- Contenido principal -->
    <main class="flex-1 p-6">
        {{ $slot }}
    </main>

    @livewireScripts
</body>

</html>
