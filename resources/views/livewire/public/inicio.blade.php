<div>
  <!-- HERO CARD -->
    <section class="max-w-6xl mx-auto px-4 min-h-[calc(100vh-10rem)] flex items-center justify-center">
        <div class="grid grid-cols-1 lg:grid-cols-2 rounded-3xl overflow-hidden shadow-xl w-full">

            <!-- LADO AZUL -->
            <div class="bg-c-pri p-10 text-white space-y-6">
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
</div>