<div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">
    @include('components.alert')
    <div class="flex justify-between items-center mb-8">
        <h2 class="text-3xl font-extrabold text-gray-900 dark:text-white tracking-tight">
            Instituciones
        </h2>
        <!-- solo se muestra para usuarios administradores -->
        @if (auth()->user()->hasRole('administrador') || auth()->user()->hasRole('administrativo'))
        <a href="{{ route('estudiante.instituciones.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:border-indigo-900 focus:ring focus:ring-indigo-300 disabled:opacity-25 transition shadow-lg hover:shadow-indigo-500/50 transform hover:-translate-y-0.5">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Crear Institución
        </a>
        @endif
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @forelse($instituciones as $inst)
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl overflow-hidden hover:shadow-2xl transition duration-300 transform hover:-translate-y-1 group">
                <div class="h-32 bg-gray-200 dark:bg-gray-700 relative">
                    @if($inst->portada_photo_path)
                        <img src="{{ asset('storage/' . $inst->portada_photo_path) }}" class="w-full h-full object-cover {{ $inst->trashed() ? 'opacity-50 grayscale' : '' }}" alt="Portada">
                    @else
                        <div class="w-full h-full bg-gradient-to-r from-indigo-500 to-purple-600 {{ $inst->trashed() ? 'opacity-50 grayscale' : '' }}"></div>
                    @endif
                    
                    @if($inst->trashed())
                        <div class="absolute inset-0 flex items-center justify-center z-0 pointer-events-none">
                            <span class="bg-red-600 text-white px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider shadow-lg">Eliminada</span>
                        </div>
                    @endif
                    
                    <div class="absolute top-2 right-2 z-10">
                        @if(auth()->user()->hasRole('administrador'))
                            <div x-data="{ open: false }" @click.away="open = false" class="relative">
                                <button @click="open = !open" class="text-white bg-black/30 hover:bg-black/50 rounded-full p-1.5 focus:outline-none transition">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path></svg>
                                </button>
                                <div x-show="open" style="display: none;" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-20 border border-gray-100">
                                    @if($inst->trashed())
                                        <button wire:click="restoreInstitucion({{ $inst->id }})" class="block w-full text-left px-4 py-2 text-sm text-green-600 hover:bg-gray-50">
                                            <i class="fa-solid fa-trash-arrow-up mr-2"></i> Restaurar
                                        </button>
                                    @else
                                        <button onclick="confirm('¿Estás seguro de eliminar esta institución? (Se podrá restaurar luego)') || event.stopImmediatePropagation()" wire:click="deleteInstitucion({{ $inst->id }})" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-50">
                                            <i class="fa-solid fa-trash mr-2"></i> Eliminar
                                        </button>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                    
                    <div class="absolute -bottom-8 left-4">
                        @if($inst->profile_photo_path)
                            <img src="{{ asset('storage/' . $inst->profile_photo_path) }}" class="w-16 h-16 rounded-full border-4 border-white dark:border-gray-800 shadow-md object-cover">
                        @else
                            <div class="w-16 h-16 rounded-full border-4 border-white dark:border-gray-800 shadow-md bg-indigo-100 dark:bg-indigo-900 flex items-center justify-center text-indigo-500 dark:text-indigo-300 font-bold text-xl">
                                {{ substr($inst->nombre, 0, 1) }}
                            </div>
                        @endif
                    </div>
                </div>
                <div class="pt-10 pb-6 px-6">
                    <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2 line-clamp-1 group-hover:text-indigo-500 transition-colors">
                        <a href="{{ route('estudiante.instituciones.show', $inst->slug) }}">
                            {{ $inst->nombre }}
                        </a>
                    </h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 line-clamp-2 mb-4 h-10">
                        {{ $inst->descripcion ?? 'Sin descripción' }}
                    </p>
                    <div class="flex items-center justify-between mt-4">
                        <span class="text-xs font-medium text-gray-500 dark:text-gray-400">
                            {{ $inst->seguidores()->count() }} seguidores
                        </span>
                        <a href="{{ route('estudiante.instituciones.show', $inst->slug) }}" class="text-sm font-semibold text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 dark:hover:text-indigo-300 transition-colors">
                            Ver Perfil &rarr;
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white dark:bg-gray-800 rounded-2xl shadow p-12 text-center">
                <div class="w-20 h-20 mx-auto bg-gray-100 dark:bg-gray-700 rounded-full flex items-center justify-center mb-4">
                    <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                </div>
                <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">No hay instituciones</h3>
                <p class="text-gray-500 dark:text-gray-400 mb-6">Sé el primero en crear una institución.</p>
                <a href="{{ route('estudiante.instituciones.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 transition">Crear ahora</a>
            </div>
        @endforelse
    </div>
    
    <div class="mt-8">
        {{ $instituciones->links() }}
    </div>
</div>
