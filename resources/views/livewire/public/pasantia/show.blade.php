<div class="bg-gray-50 min-h-screen py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-2xl sm:rounded-2xl">
            <!-- Header con Imagen -->
            <div class="relative h-64 md:h-80 bg-indigo-900 w-full overflow-hidden">
                @if($pasantia->imagenPasantia)
                    <img src="{{ asset('storage/' . $pasantia->imagenPasantia) }}" class="w-full h-full object-cover opacity-80 mix-blend-overlay">
                @else
                    <div class="w-full h-full flex items-center justify-center bg-gradient-to-r from-indigo-500 to-purple-600">
                        <svg class="w-32 h-32 text-white opacity-20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    </div>
                @endif
                <div class="absolute bottom-0 left-0 w-full p-8 bg-gradient-to-t from-gray-900 to-transparent">
                    <span class="px-3 py-1 bg-indigo-500 text-white text-sm font-bold rounded-full uppercase tracking-wide shadow-lg mb-3 inline-block">
                        {{ $pasantia->empresaPasantia }}
                    </span>
                    <h1 class="text-3xl md:text-5xl font-extrabold text-white mb-2 shadow-sm">{{ $pasantia->cargoPasantia }}</h1>
                </div>
            </div>

            <!-- Detalles de la Pasantía -->
            <div class="p-8 md:p-12">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <!-- Columna principal: Descripción y Requisitos -->
                    <div class="md:col-span-2 space-y-8">
                        <section>
                            <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                                <svg class="w-6 h-6 mr-2 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                Descripción de la Pasantía
                            </h2>
                            <div class="text-gray-700 leading-relaxed prose max-w-none">
                                {!! $pasantia->descripcionPasantia !!}
                            </div>
                        </section>

                        <hr class="border-gray-200">

                        <section>
                            <h2 class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                                <svg class="w-6 h-6 mr-2 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                Requisitos
                            </h2>
                            <div class="text-gray-700 leading-relaxed prose max-w-none">
                                {!! $pasantia->requisitosPasantia !!}
                            </div>
                        </section>
                    </div>

                    <!-- Columna secundaria: Detalles y Contacto -->
                    <div class="space-y-6">
                        <div class="bg-indigo-50 rounded-2xl p-6 border border-indigo-100 shadow-sm">
                            <h3 class="text-lg font-bold text-indigo-900 mb-4 border-b border-indigo-200 pb-2">Información Clave</h3>
                            
                            <ul class="space-y-4">
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-indigo-500 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    <div>
                                        <p class="text-xs font-semibold text-gray-500 uppercase">Ubicación</p>
                                        <p class="text-gray-800 font-medium">{{ $pasantia->ubicacionPasantia }}</p>
                                    </div>
                                </li>
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-indigo-500 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    <div>
                                        <p class="text-xs font-semibold text-gray-500 uppercase">Horario</p>
                                        <p class="text-gray-800 font-medium">{{ $pasantia->horarioPasantia }}</p>
                                    </div>
                                </li>
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-indigo-500 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    <div>
                                        <p class="text-xs font-semibold text-gray-500 uppercase">Publicado</p>
                                        <p class="text-gray-800 font-medium">{{ $pasantia->fechaPublicacion ? $pasantia->fechaPublicacion->format('d/m/Y') : $pasantia->created_at->format('d/m/Y') }}</p>
                                    </div>
                                </li>
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 text-indigo-500 mr-3 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                                    <div>
                                        <p class="text-xs font-semibold text-gray-500 uppercase">Estado</p>
                                        <p class="text-gray-800 font-medium">{{ $pasantia->estadoPasantia }}</p>
                                    </div>
                                </li>
                            </ul>
                        </div>

                        <div class="bg-gray-50 rounded-2xl p-6 border border-gray-200 shadow-sm">
                            <h3 class="text-lg font-bold text-gray-900 mb-4 border-b border-gray-200 pb-2">Contacto</h3>
                            
                            <div class="space-y-4">
                                <a href="mailto:{{ $pasantia->correoElectronicoPasantia }}" class="flex items-center text-gray-700 hover:text-indigo-600 transition">
                                    <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                    <span class="break-all">{{ $pasantia->correoElectronicoPasantia }}</span>
                                </a>
                                
                                @if($pasantia->numeroWhatsappPasantia)
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $pasantia->numeroWhatsappPasantia) }}" target="_blank" class="flex items-center text-gray-700 hover:text-green-600 transition">
                                    <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                                    <span>{{ $pasantia->numeroWhatsappPasantia }}</span>
                                </a>
                                @endif
                            </div>
                        </div>

                        <!-- Botón Compartir -->
                        <div x-data="{ copied: false }">
                            <button @click="navigator.clipboard.writeText(window.location.href); copied = true; setTimeout(() => copied = false, 2000)" class="w-full flex items-center justify-center bg-white border-2 border-indigo-600 text-indigo-700 px-4 py-3 rounded-xl hover:bg-indigo-50 transition font-bold shadow-sm">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"></path></svg>
                                <span x-text="copied ? '¡Enlace Copiado!' : 'Copiar Enlace Público'"></span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
