<div class="py-8">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
            <h2 class="text-3xl font-extrabold text-indigo-900 mb-8 text-center">Pasantías Disponibles</h2>

            <!-- Filtros -->
            <div class="bg-indigo-50 p-6 rounded-xl shadow-inner mb-8">
                <h3 class="text-lg font-bold text-indigo-800 mb-4 flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                    Filtros de Búsqueda
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-indigo-700">Empresa</label>
                        <input type="text" wire:model.live="searchEmpresa" placeholder="Ej. UAGRM" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-indigo-700">Cargo</label>
                        <input type="text" wire:model.live="searchCargo" placeholder="Ej. Psicólogo" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-indigo-700">Ubicación</label>
                        <input type="text" wire:model.live="searchUbicacion" placeholder="Ej. Santa Cruz" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-indigo-700">Horario</label>
                        <input type="text" wire:model.live="searchHorario" placeholder="Ej. Medio tiempo" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                    </div>
                </div>
            </div>

            <!-- Grid de Pasantías -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($pasantiasList as $pasantia)
                    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden hover:shadow-2xl transition duration-300 transform hover:-translate-y-1 flex flex-col h-full">
                        <div class="h-48 bg-gray-200 relative overflow-hidden">
                            @if($pasantia->imagenPasantia)
                                <img src="{{ asset('storage/' . $pasantia->imagenPasantia) }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-indigo-100 text-indigo-300">
                                    <svg class="w-20 h-20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                </div>
                            @endif
                            <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm px-3 py-1 rounded-full text-xs font-bold text-indigo-700 shadow-sm">
                                Nuevo
                            </div>
                        </div>
                        
                        <div class="p-6 flex flex-col flex-grow">
                            <h3 class="text-xl font-bold text-gray-900 mb-1 line-clamp-1">{{ $pasantia->cargoPasantia }}</h3>
                            <p class="text-indigo-600 font-semibold mb-4">{{ $pasantia->empresaPasantia }}</p>
                            
                            <div class="space-y-2 mb-6 flex-grow">
                                <div class="flex items-center text-sm text-gray-600">
                                    <svg class="w-4 h-4 mr-2 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    <span class="line-clamp-1">{{ $pasantia->ubicacionPasantia }}</span>
                                </div>
                                <div class="flex items-center text-sm text-gray-600">
                                    <svg class="w-4 h-4 mr-2 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    <span class="line-clamp-1">{{ $pasantia->horarioPasantia }}</span>
                                </div>
                                <div class="flex items-center text-sm text-gray-500 mt-2">
                                    <span class="text-xs">Publicado el {{ $pasantia->fechaPublicacion ? $pasantia->fechaPublicacion->format('d/m/Y') : $pasantia->created_at->format('d/m/Y') }}</span>
                                </div>
                            </div>
                            
                            <button wire:click="verDetalles({{ $pasantia->id }})" class="w-full block text-center bg-indigo-600 text-white px-4 py-3 rounded-xl hover:bg-indigo-700 transition font-medium">
                                Ver Detalles
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="col-span-1 md:col-span-2 lg:col-span-3 text-center py-12 bg-gray-50 rounded-2xl border border-dashed border-gray-300">
                        <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        <h3 class="text-lg font-medium text-gray-900">No se encontraron pasantías</h3>
                        <p class="mt-1 text-sm text-gray-500">Intenta ajustando los filtros de búsqueda.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    @if($showModal && $selectedPasantia)
        @include('livewire.estudiante.pasantia.detalles')
    @endif
</div>
