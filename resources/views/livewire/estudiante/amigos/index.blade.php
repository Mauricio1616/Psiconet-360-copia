<div class="max-w-7xl mx-auto px-4 py-6">
    <h2 class="text-2xl font-bold text-c-pri mb-6">Amigos</h2>

    <!-- Grid de tarjetas -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach ($usuarios as $usuario)
            <!-- Tarjeta de Amigo -->
            <div class="bg-white rounded-2xl shadow hover:shadow-lg transition overflow-hidden">
                <div class="p-4 flex flex-col items-center">
                    <!-- Foto -->
                    <div class="w-24 h-24 rounded-full overflow-hidden border-4 border-c-pri shadow">
                        @if ($usuario->profile_photo_path)
                            <img src="{{ asset('storage/' . $usuario->profile_photo_path) }}" alt="{{ $usuario->name }}"
                                class="w-full h-full object-cover">
                        @else
                            <img src="https://www.pngkey.com/png/detail/114-1149878_setting-user-avatar-in-specific-size-without-breaking.png"
                                alt="Perfil" class="w-full h-full object-cover">
                        @endif
                    </div>


                    <!-- Nombre -->
                    <h3 class="mt-4 text-lg font-semibold text-gray-800">{{ $usuario->name }} {{ $usuario->apellido }}
                    </h3>

                    <!-- Rol (o texto genérico si no existe) -->
                    <p class="text-sm text-gray-500">
                        @php
                            $rol = $usuario->getRoleNames()->first(); // obtiene el primer rol
                        @endphp

                        @if ($rol === 'estudiante')
                            Estudiante de Psicología
                        @elseif($rol === 'administrador')
                            Administrador de la plataforma
                        @elseif($rol === 'docente')
                            Docente de Psicología
                        @else
                            Usuario
                        @endif
                    </p>


                    <!-- Botón (sin acción por ahora) -->
                    <button type="button"
                        class="mt-4 w-full bg-c-pri text-white font-medium px-4 py-2 rounded-xl hover:bg-opacity-90 transition">
                        Ver Perfil
                    </button>
                </div>
            </div>
        @endforeach
    </div>
</div>
