<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Carrera de Psicología</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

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

<body id="inicio" class="pt-20">

    <!-- NAVBAR -->
    <nav class="fixed top-0 left-0 w-full bg-c-pri shadow z-50">
        <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between">
            <div class="font-bold text-lg text-white">
                PSICONET360
            </div>
            <div class="text-white flex space-x-6 text-sm font-medium">
                <a href="#inicio" class="hover:text-white">Inicio</a>
                <a href="#memorias" class="hover:text-white">Memorias</a>
            </div>
        </div>
    </nav>

    <!-- HERO CARD -->
    <section class="max-w-6xl mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-2 rounded-3xl overflow-hidden shadow-xl">

            <!-- LADO AZUL -->
            <div class="bg-gradient-to-br from-[#0a2f6b] to-[#082555] p-10 text-white space-y-6">
                <div class="text-sm font-semibold opacity-80">
                    CARRERA DE PSICOLOGÍA
                </div>

                <h1 class="text-4xl font-bold leading-tight">
                    Tu comunidad,<br>
                    <span class="text-red-400">tu red académica.</span>
                </h1>

                <p class="text-sm text-blue-100 max-w-md">
                    Bienvenido a la red social oficial de la carrera. Un espacio diseñado
                    para conectar estudiantes, facilitar trámites y compartir conocimiento.
                </p>

                <div class="grid grid-cols-2 gap-4 pt-4">
                    <div class="bg-white/10 rounded-xl p-4 text-sm">
                        👥 Comunidad activa
                    </div>
                    <div class="bg-white/10 rounded-xl p-4 text-sm">
                        📚 Recursos digitales
                    </div>
                </div>
            </div>

            <!-- LADO BLANCO -->
            <div class="bg-white p-10 space-y-6 flex flex-col justify-center">

                <h2 class="text-3xl font-bold">
                    Facilitamos tu vida académica<br>
                    <span class="text-red-600">con recursos y comunidad.</span>
                </h2>

                <p class="text-gray-600 text-sm">
                    Psiconet360 te ofrece asistencia inmediata, libros, guías paso a paso
                    para tus trámites y herramientas académicas exclusivas.
                </p>

                <ul class="space-y-2 text-sm">
                    <li>✔ Biblioteca digital</li>
                    <li>✔ Documentos guía para trámites</li>
                    <li>✔ Anuncios oficiales y recursos</li>
                    <li>✔ Voz estudiantil y consultas</li>
                </ul>

                <div class="flex flex-col sm:flex-row gap-4 pt-4">
                    @if (Route::has('login'))
                        @auth
                            <script>
                                window.location = "{{ url('/admin/estudiantes') }}";
                            </script>
                        @else
                            <a href="{{ route('login') }}" class="btn-primary text-center">
                                Iniciar sesión
                            </a>

                            <a href="https://wiledu.com/apk/Psiconet360.apk" class="btn-green text-center">
                                Descargar App Android
                            </a>
                        @endauth
                    @endif
                </div>

            </div>
        </div>
    </section>

    <!-- MEMORIAS -->
    <section id="memorias" class="mt-24 py-20 bg-gray-100 text-center">
        <h2 class="text-3xl font-bold text-[#0a2f6b]">
            Memorias Académicas
        </h2>
        <p class="text-gray-500 mt-2">
            Próximamente disponibles.
        </p>
    </section>

    <!-- FOOTER -->
    <footer class="bg-[#0a2f6b] text-white py-10">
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
                    <li><a href="#inicio">Inicio</a></li>
                    <li><a href="#memorias">Memorias</a></li>
                    <li><a href="{{ route('login') }}">Iniciar sesión</a></li>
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

</body>

</html>
