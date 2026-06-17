<div x-data="{ openModal: false }"
     x-on:close-modal.window="openModal = false"
     class="p-4">

    @if (session()->has('success'))
        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
            {{ session('success') }}
        </div>
    @endif

    <div class="max-w-12xl mx-auto bg-white rounded-3xl shadow-2xl p-6 sm:p-8 lg:p-10">
        <h2 class="text-xl font-bold text-indigo-800 mb-6 text-center">Gestión de Bolsa de Trabajo</h2>

        <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
            <div class="flex space-x-2 w-full md:w-auto">
                <input type="text" wire:model.live="search" placeholder="Buscar empresa, cargo, ubicación..." class="border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-indigo-500 w-full md:w-64">
                <select wire:model.live="estadoFilter" class="border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-indigo-500 w-full md:w-48">
                    <option value="">Todos los estados</option>
                    <option value="Activa">Activa</option>
                    <option value="Inactiva">Inactiva</option>
                    <option value="Cerrada">Cerrada</option>
                </select>
                <select wire:model.live="contratoFilter" class="border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-indigo-500 w-full md:w-48">
                    <option value="">Cualquier Contrato</option>
                    <option value="Tiempo Completo">Tiempo Completo</option>
                    <option value="Medio Tiempo">Medio Tiempo</option>
                    <option value="Temporal">Temporal</option>
                    <option value="Prácticas">Prácticas</option>
                    <option value="Freelance">Freelance</option>
                </select>
            </div>
            <div class="flex space-x-2">
                <button wire:click="toggleTrashed" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 transition">
                    {{ $showTrashed ? 'Ver Activos' : 'Ver Papelera' }}
                </button>
                @if(!$showTrashed)
                <button wire:click="$set('isEditing', false)" @click="openModal = true" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition transform hover:scale-105 flex items-center gap-2">
                    <i class="fas fa-plus"></i> Registrar Oferta
                </button>
                @endif
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-indigo-200">
                <thead class="bg-indigo-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-medium text-indigo-700 uppercase">Imagen</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-indigo-700 uppercase">Empresa / Cargo</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-indigo-700 uppercase">Detalles</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-indigo-700 uppercase">Estado</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-indigo-700 uppercase">Acciones</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-indigo-100">
                    @forelse ($ofertasList as $oferta)
                        <tr class="hover:bg-indigo-50 transition {{ $oferta->trashed() ? 'opacity-50' : '' }}">
                            <td class="px-6 py-4">
                                @if ($oferta->imagenOferta)
                                    <img src="{{ asset('storage/' . $oferta->imagenOferta) }}" class="h-16 w-16 object-cover rounded-md border border-gray-300">
                                @else
                                    <div class="h-16 w-16 flex items-center justify-center rounded-md border bg-gray-100 text-gray-400 text-xs">S/N</div>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-semibold text-indigo-800">{{ $oferta->empresaTrabajo }}</div>
                                <div class="text-sm text-gray-600">{{ $oferta->cargoTrabajo }}</div>
                                <div class="text-xs text-gray-500"><i class="fas fa-map-marker-alt text-gray-400 mr-1"></i> {{ $oferta->ubicacionTrabajo }}</div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-700">
                                <div><span class="font-bold">Contrato:</span> {{ $oferta->tipoContrato }}</div>
                                <div><span class="font-bold">Postulantes:</span> {{ $oferta->postulaciones()->count() }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    {{ $oferta->estadoTrabajo === 'Activa' ? 'bg-green-100 text-green-800' : '' }}
                                    {{ $oferta->estadoTrabajo === 'Inactiva' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                    {{ $oferta->estadoTrabajo === 'Cerrada' ? 'bg-gray-100 text-gray-800' : '' }}">
                                    {{ $oferta->estadoTrabajo }}
                                </span>
                                @if($oferta->fechaLimitePostulacion && $oferta->fechaLimitePostulacion < now())
                                    <span class="ml-2 px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-orange-100 text-orange-800" title="Expirada">Expirada</span>
                                @endif
                                @if($oferta->trashed())
                                <span class="ml-2 px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Eliminado</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm space-x-2">
                                <a href="{{ route('bolsa.show', $oferta->uuid) }}" target="_blank" class="text-blue-600 hover:text-blue-900" title="Ver Enlace Público">Ver Link</a>
                                
                                @if($oferta->trashed())
                                    <button wire:click="restore({{ $oferta->id }})" class="text-green-600 hover:text-green-900">Restaurar</button>
                                    <button wire:click="forceDelete({{ $oferta->id }})" onclick="confirm('¿Estás seguro de eliminar permanentemente esta oferta?') || event.stopImmediatePropagation()" class="text-red-600 hover:text-red-900">Eliminar Físico</button>
                                @else
                                    <!-- Botón para ver postulantes -->
                                    <a href="{{ route('admin.bolsa-trabajo.postulantes', $oferta->id) }}" class="text-purple-600 hover:text-purple-900">Postulantes</a>
                                    
                                    <button wire:click="edit({{ $oferta->id }})" @click="openModal = true" class="text-yellow-600 hover:text-yellow-900">Editar</button>
                                    <button wire:click="delete({{ $oferta->id }})" class="text-red-600 hover:text-red-900">Eliminar</button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-6 text-sm text-gray-600">No hay ofertas de trabajo registradas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Modal Create/Edit --}}
    <div x-show="openModal" class="fixed inset-0 flex items-center justify-center z-50" style="display: none;">
        <div class="absolute inset-0 bg-black/40" @click="openModal=false; $wire.resetForm()"></div>
        <div class="relative bg-white rounded-xl shadow-2xl max-w-4xl w-full p-6 z-10 max-h-[90vh] overflow-y-auto">
            <h3 class="text-lg font-bold text-indigo-800 mb-4">{{ $isEditing ? 'Editar Oferta de Trabajo' : 'Registrar Oferta de Trabajo' }}</h3>
            
            @include('livewire.adm.bolsa-trabajo.create')
        </div>
    </div>
</div>
