<div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
    <div class="mb-8 bg-white p-6 rounded-2xl shadow-sm border border-gray-100 relative overflow-hidden">
        <div class="absolute top-0 right-0 w-32 h-32 bg-indigo-50 rounded-bl-full -z-10"></div>
        <h2 class="text-2xl font-extrabold text-indigo-900 mb-2">Bolsa de Trabajo</h2>
        <p class="text-gray-500 text-sm mb-6">Explora oportunidades laborales y postula para dar el siguiente gran paso en tu carrera profesional.</p>
        
        @if (session()->has('success'))
            <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative font-medium text-sm">
                {{ session('success') }}
            </div>
        @endif
        @if (session()->has('error'))
            <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative font-medium text-sm">
                {{ session('error') }}
            </div>
        @endif

        <div class="bg-gray-50 p-4 rounded-xl">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-indigo-700">Cargo</label>
                    <input type="text" wire:model.live="searchCargo" placeholder="Ej. Desarrollador" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-indigo-700">Empresa</label>
                    <input type="text" wire:model.live="searchEmpresa" placeholder="Ej. UAGRM" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-indigo-700">Ubicación</label>
                    <input type="text" wire:model.live="searchUbicacion" placeholder="Ej. Santa Cruz" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-indigo-700">Tipo de Contrato</label>
                    <select wire:model.live="searchContrato" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                        <option value="">Todos</option>
                        <option value="Tiempo Completo">Tiempo Completo</option>
                        <option value="Medio Tiempo">Medio Tiempo</option>
                        <option value="Temporal">Temporal</option>
                        <option value="Prácticas">Prácticas</option>
                        <option value="Freelance">Freelance</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($ofertas as $oferta)
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition-shadow duration-300 flex flex-col h-full group">
                <div class="h-32 bg-indigo-800 relative overflow-hidden">
                    @if($oferta->imagenOferta)
                        <img src="{{ asset('storage/' . $oferta->imagenOferta) }}" class="w-full h-full object-cover opacity-60 group-hover:opacity-80 transition duration-300">
                    @else
                        <div class="w-full h-full flex items-center justify-center bg-gradient-to-r from-indigo-500 to-purple-600 opacity-60">
                            <i class="fas fa-briefcase text-4xl text-white opacity-50"></i>
                        </div>
                    @endif
                    <div class="absolute bottom-0 left-0 w-full p-4 bg-gradient-to-t from-gray-900 to-transparent">
                        <span class="px-2 py-1 bg-indigo-500 text-white text-[10px] font-bold rounded uppercase tracking-wider mb-1 inline-block">
                            {{ $oferta->empresaTrabajo }}
                        </span>
                        <h3 class="text-lg font-bold text-white leading-tight line-clamp-1">{{ $oferta->cargoTrabajo }}</h3>
                    </div>
                </div>
                <div class="p-5 flex flex-col flex-grow">
                    <div class="space-y-2 mb-4">
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-map-marker-alt w-5 text-indigo-400"></i>
                            <span class="line-clamp-1">{{ $oferta->ubicacionTrabajo }}</span>
                        </div>
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-file-contract w-5 text-indigo-400"></i>
                            <span class="line-clamp-1">{{ $oferta->tipoContrato }}</span>
                        </div>
                        <div class="flex items-center text-sm text-gray-600">
                            <i class="fas fa-clock w-5 text-indigo-400"></i>
                            <span class="line-clamp-1">{{ $oferta->horarioTrabajo }}</span>
                        </div>
                    </div>
                    <div class="mt-auto pt-4 border-t border-gray-100 flex justify-between items-center">
                        <span class="text-xs text-gray-500 font-medium">
                            <i class="far fa-calendar-alt mr-1"></i>
                            @if($oferta->fechaLimitePostulacion)
                                Hasta {{ $oferta->fechaLimitePostulacion->format('d/m') }}
                            @else
                                Publicado {{ $oferta->created_at->diffForHumans() }}
                            @endif
                        </span>
                        <button wire:click="verDetalles({{ $oferta->id }})" class="text-indigo-600 font-bold text-sm hover:text-indigo-800 transition">
                            Ver Detalles <i class="fas fa-arrow-right ml-1"></i>
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full py-12 flex flex-col items-center justify-center text-center bg-white rounded-2xl border-2 border-dashed border-gray-200">
                <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mb-4">
                    <i class="fas fa-search text-2xl text-gray-300"></i>
                </div>
                <h3 class="text-lg font-bold text-gray-900">No se encontraron ofertas laborales</h3>
                <p class="text-gray-500 text-sm mt-1 max-w-sm">Intenta ajustar tus filtros de búsqueda para ver más resultados.</p>
            </div>
        @endforelse
    </div>

    @if($showModal && $selectedOferta)
        @include('livewire.estudiante.bolsa-trabajo.detalles')
    @endif
    
    @if($showPostularModal && $selectedOferta)
        @include('livewire.estudiante.bolsa-trabajo.postular')
    @endif
</div>
