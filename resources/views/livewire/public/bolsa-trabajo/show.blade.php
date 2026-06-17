<div class="min-h-screen bg-gray-50 py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="mb-6 flex justify-between items-center">
            <a href="{{ url('/') }}" class="text-indigo-600 font-bold hover:text-indigo-800 flex items-center">
                <i class="fas fa-arrow-left mr-2"></i> Inicio
            </a>
            <div x-data="{ copied: false }">
                <button @click="navigator.clipboard.writeText(window.location.href); copied = true; setTimeout(() => copied = false, 2000)" 
                    class="bg-white border border-gray-300 text-gray-700 px-4 py-2 rounded-lg shadow-sm hover:bg-gray-50 transition text-sm font-bold flex items-center">
                    <i class="fas fa-share-alt mr-2"></i>
                    <span x-text="copied ? 'Enlace Copiado' : 'Compartir'"></span>
                </button>
            </div>
        </div>

        <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-100">
            <!-- Header -->
            <div class="h-64 sm:h-80 bg-indigo-900 relative">
                @if($oferta->imagenOferta)
                    <img src="{{ asset('storage/' . $oferta->imagenOferta) }}" class="w-full h-full object-cover opacity-80">
                @else
                    <div class="w-full h-full flex items-center justify-center bg-gradient-to-r from-indigo-600 to-purple-700 opacity-80">
                        <i class="fas fa-briefcase text-8xl text-white opacity-20"></i>
                    </div>
                @endif
                <div class="absolute bottom-0 left-0 w-full p-8 bg-gradient-to-t from-gray-900 via-gray-900/80 to-transparent">
                    <span class="px-3 py-1 bg-indigo-500 text-white text-xs font-bold rounded-md uppercase tracking-wider mb-3 inline-block shadow">
                        {{ $oferta->empresaTrabajo }}
                    </span>
                    <h1 class="text-3xl sm:text-4xl font-extrabold text-white leading-tight">
                        {{ $oferta->cargoTrabajo }}
                    </h1>
                </div>
            </div>

            <div class="p-8 sm:p-10">
                <!-- Info Grid -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
                    <div class="bg-indigo-50 p-4 rounded-2xl flex flex-col items-center justify-center text-center">
                        <i class="fas fa-map-marker-alt text-indigo-500 text-2xl mb-2"></i>
                        <p class="text-xs text-gray-500 font-bold uppercase tracking-wide">Ubicación</p>
                        <p class="text-sm font-bold text-indigo-900">{{ $oferta->ubicacionTrabajo }}</p>
                    </div>
                    <div class="bg-indigo-50 p-4 rounded-2xl flex flex-col items-center justify-center text-center">
                        <i class="fas fa-file-contract text-indigo-500 text-2xl mb-2"></i>
                        <p class="text-xs text-gray-500 font-bold uppercase tracking-wide">Contrato</p>
                        <p class="text-sm font-bold text-indigo-900">{{ $oferta->tipoContrato }}</p>
                    </div>
                    <div class="bg-indigo-50 p-4 rounded-2xl flex flex-col items-center justify-center text-center">
                        <i class="fas fa-clock text-indigo-500 text-2xl mb-2"></i>
                        <p class="text-xs text-gray-500 font-bold uppercase tracking-wide">Horario</p>
                        <p class="text-sm font-bold text-indigo-900">{{ $oferta->horarioTrabajo }}</p>
                    </div>
                    <div class="bg-indigo-50 p-4 rounded-2xl flex flex-col items-center justify-center text-center">
                        <i class="fas fa-calendar-alt text-indigo-500 text-2xl mb-2"></i>
                        <p class="text-xs text-gray-500 font-bold uppercase tracking-wide">Límite</p>
                        <p class="text-sm font-bold text-indigo-900">
                            {{ $oferta->fechaLimitePostulacion ? $oferta->fechaLimitePostulacion->format('d/m/Y') : 'Abierto' }}
                        </p>
                    </div>
                </div>

                @if($oferta->salarioTrabajo)
                <div class="bg-green-50 border border-green-200 rounded-2xl p-5 flex items-center mb-8">
                    <div class="w-12 h-12 rounded-full bg-green-100 flex items-center justify-center text-green-600 mr-4 shadow-inner">
                        <i class="fas fa-money-bill-wave text-xl"></i>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-green-800 uppercase tracking-wider mb-1">Salario / Remuneración</p>
                        <p class="text-lg font-extrabold text-green-900">{{ $oferta->salarioTrabajo }}</p>
                    </div>
                </div>
                @endif

                <div class="space-y-8">
                    <!-- Descripción -->
                    <section>
                        <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-info-circle text-indigo-500 mr-2"></i> Descripción del Puesto
                        </h2>
                        <div class="prose max-w-none text-gray-600 leading-relaxed">
                            {!! $oferta->descripcionTrabajo !!}
                        </div>
                    </section>

                    <!-- Funciones -->
                    <section>
                        <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-tasks text-indigo-500 mr-2"></i> Funciones a Realizar
                        </h2>
                        <div class="prose max-w-none text-gray-600 leading-relaxed bg-gray-50 p-6 rounded-2xl border border-gray-100">
                            {!! $oferta->funcionesTrabajo !!}
                        </div>
                    </section>

                    <!-- Requisitos -->
                    <section>
                        <h2 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-check-circle text-indigo-500 mr-2"></i> Requisitos
                        </h2>
                        <div class="prose max-w-none text-gray-600 leading-relaxed bg-gray-50 p-6 rounded-2xl border border-gray-100">
                            {!! $oferta->requisitosTrabajo !!}
                        </div>
                    </section>

                    <!-- Contacto y CTA -->
                    <section class="bg-gradient-to-br from-indigo-900 to-indigo-700 rounded-3xl p-8 text-white text-center shadow-lg relative overflow-hidden mt-12">
                        <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-10"></div>
                        <div class="relative z-10">
                            <h2 class="text-2xl font-bold mb-2">¿Te interesa esta oportunidad?</h2>
                            <p class="text-indigo-200 mb-6">Inicia sesión en la plataforma para postular o contacta directamente a la empresa.</p>
                            
                            <div class="flex flex-col sm:flex-row justify-center items-center gap-4">
                                @if(auth()->check() && auth()->user()->hasRole('estudiante'))
                                    <a href="{{ route('estudiante.bolsa.index') }}" class="bg-white text-indigo-700 px-8 py-3 rounded-full font-bold shadow-lg hover:bg-gray-50 hover:shadow-xl transition transform hover:-translate-y-1">
                                        Ir a mi Portal para Postular
                                    </a>
                                @else
                                    <a href="{{ route('login') }}" class="bg-white text-indigo-700 px-8 py-3 rounded-full font-bold shadow-lg hover:bg-gray-50 hover:shadow-xl transition transform hover:-translate-y-1">
                                        Iniciar Sesión para Postular
                                    </a>
                                @endif
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>
</div>
