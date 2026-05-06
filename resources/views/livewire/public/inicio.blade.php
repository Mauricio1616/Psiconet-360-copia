<div>
    <section class="max-w-5xl mx-auto px-4 min-h-[calc(100vh-10rem)] flex items-center justify-center">
        <div class="grid grid-cols-1 lg:grid-cols-2 rounded-3xl overflow-hidden shadow-2xl w-full bg-white">

            <!-- LADO AZUL -->
            <div class="bg-c-pri p-10 lg:p-12 text-white flex flex-col justify-center space-y-6">
                <div class="text-xs font-semibold tracking-widest opacity-80 uppercase">
                    CARRERA DE PSICOLOGÍA
                </div>

                <h1 class="text-4xl lg:text-5xl font-bold leading-tight">
                    Tu comunidad,<br>
                    <span class="text-[#ff6b6b]">tu red académica.</span>
                </h1>

                <p class="text-sm lg:text-base text-blue-100 max-w-md leading-relaxed">
                    Bienvenido a la red social oficial de la carrera. Un espacio diseñado
                    para conectar estudiantes, facilitar trámites y compartir conocimiento.
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-6">
                    <div class="bg-white/10 rounded-xl p-4 text-sm flex items-center gap-3 border border-white/5 shadow-sm">
                        <span class="text-xl">👥</span> 
                        <span class="font-medium">Comunidad activa</span>
                    </div>
                    <div class="bg-white/10 rounded-xl p-4 text-sm flex items-center gap-3 border border-white/5 shadow-sm">
                        <span class="text-xl">📚</span> 
                        <span class="font-medium">Recursos digitales</span>
                    </div>
                </div>
            </div>

            <!-- LADO BLANCO -->
            <div class="bg-white p-10 lg:p-12 space-y-6 flex flex-col justify-center">

                <h2 class="text-3xl lg:text-4xl font-extrabold text-gray-900 leading-tight">
                    Facilitamos tu vida académica<br>
                    <span class="text-[#BF0413]">con recursos y comunidad.</span>
                </h2>

                <p class="text-gray-600 text-sm lg:text-base leading-relaxed">
                    Psiconet360 te ofrece asistencia inmediata, libros, guías paso a paso
                    para tus trámites y herramientas académicas exclusivas.
                </p>

                <ul class="space-y-3 text-sm lg:text-base font-medium text-gray-700 pt-2">
                    <li class="flex items-center gap-3"><i class="fa-solid fa-check text-indigo-600 text-lg"></i> Biblioteca digital</li>
                    <li class="flex items-center gap-3"><i class="fa-solid fa-check text-indigo-600 text-lg"></i> Documentos guía para trámites</li>
                    <li class="flex items-center gap-3"><i class="fa-solid fa-check text-indigo-600 text-lg"></i> Anuncios oficiales y recursos</li>
                    <li class="flex items-center gap-3"><i class="fa-solid fa-check text-indigo-600 text-lg"></i> Voz estudiantil y consultas</li>
                </ul>

                <div class="flex flex-col sm:flex-row gap-4 pt-6">
                    @if (Route::has('login'))
                        @auth
                            <a wire:navigate href="{{ url('/admin/estudiantes') }}" class="btn-primary text-center">
                                Ir al panel
                            </a>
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