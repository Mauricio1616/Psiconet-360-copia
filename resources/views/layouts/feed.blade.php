<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Psiconet-360</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">


    <script src="https://cdn.tailwindcss.com"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://kit.fontawesome.com/97cfb591ae.js" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfobject/2.2.12/pdfobject.min.js"></script>

    <link rel="stylesheet" href="https://raw.githubusercontent.com/wild-wild/LibreIcons/main/css/icons.css">
    <link rel="stylesheet" href="//unpkg.com/jodit@4.1.16/es2021/jodit.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.css">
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
        {{-- <main class="flex-1 bg-gray-100 overflow-auto p-4">
            @yield('content') <!-- Reemplaza $slot -->
        </main> --}}

    </div>


    @livewireScripts
    @stack('scripts')
    <script>
        document.addEventListener('livewire:init', function() {
            const notyf = new Notyf({
                duration: 3000,
                ripple: true,
                position: {
                    // lado derecho
                    x: 'right',
                    y: 'top' // ARRIBA (puedes poner "center" si quieres también vertical)
                },
                dismissible: true,
                types: [{
                        type: 'info',
                        background: 'blue',
                        icon: false,
                        className: 'notyf-rounded'
                    },
                    {
                        type: 'success',
                        background: 'green',
                        icon: false,
                        className: 'notyf-rounded'
                    },
                    {
                        type: 'error',
                        background: 'red',
                        icon: false,
                        className: 'notyf-rounded'
                    },
                    {
                        type: 'warning',
                        background: 'orange',
                        icon: {
                            tagName: 'i',
                            text: '⚠️'
                        },
                        className: 'notyf-rounded'
                    }
                ]
            });


            // Escuchar eventos de Livewire 3
            Livewire.on('alert', (data) => {
                if (!data) return;

                // En Livewire 3, el evento puede venir como array o como objeto
                const eventData = Array.isArray(data) ? data[0] : data;

                if (eventData && eventData.type && eventData.message) {
                    switch (eventData.type) {
                        case 'success':
                            notyf.success(eventData.message);
                            break;
                        case 'error':
                            notyf.error(eventData.message);
                            break;
                        case 'info':
                            notyf.open({
                                type: 'info',
                                message: eventData.message
                            });
                            break;
                        case 'warning':
                            notyf.open({
                                type: 'warning',
                                message: eventData.message
                            });
                            break;
                        default:
                            notyf.open({
                                type: 'info',
                                message: eventData.message
                            });
                    }
                }
            });
            // Escuchar evento para copiar enlace o compartir
            Livewire.on('copiarEnlace', (url) => {
                if (navigator.share) {
                    navigator.share({
                        title: 'Psiconet-360',
                        text: 'Mira este recurso interesante:',
                        url: url
                    }).catch(console.error);
                } else {
                    navigator.clipboard.writeText(url).then(() => {
                        notyf.success('Enlace copiado al portapapeles');
                    }).catch(() => {
                        alert('No se pudo copiar el enlace: ' + url);
                    });
                }
            });
        });
    </script>
    @livewire('update-student-profile-modal')
    @stack('modals')

    <script src="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.js"></script>
    <!-- Include the Jodit JS Library -->
    <script src="//unpkg.com/jodit@4.1.16/es2021/jodit.min.js"></script>

</body>

</html>
