<div class="p-4">
    <div class="mb-4 flex items-center justify-between">
        <a href="{{ route('admin.bolsa-trabajo') }}" class="text-indigo-600 hover:text-indigo-800 font-semibold flex items-center">
            <i class="fas fa-arrow-left mr-2"></i> Volver a Ofertas
        </a>
    </div>

    @if (session()->has('success'))
        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
            {{ session('success') }}
        </div>
    @endif
    @if (session()->has('error'))
        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
            {{ session('error') }}
        </div>
    @endif

    <div class="max-w-12xl mx-auto bg-white rounded-3xl shadow-2xl p-6 sm:p-8 lg:p-10">
        <div class="border-b pb-4 mb-6 flex flex-col md:flex-row justify-between items-start md:items-center">
            <div>
                <h2 class="text-2xl font-bold text-indigo-800">Postulantes para: {{ $oferta->cargoTrabajo }}</h2>
                <p class="text-gray-600 font-medium">{{ $oferta->empresaTrabajo }}</p>
            </div>
            <div class="mt-4 md:mt-0">
                <span class="px-3 py-1 bg-indigo-100 text-indigo-800 rounded-full font-bold">Total: {{ $postulantes->count() }}</span>
            </div>
        </div>

        <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
            <div class="flex space-x-2 w-full md:w-auto">
                <select wire:model.live="estadoFilter" class="border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-indigo-500 w-full md:w-64">
                    <option value="">Todos los estados</option>
                    <option value="Pendiente">Pendiente</option>
                    <option value="Revisado">Revisado</option>
                    <option value="Seleccionado">Seleccionado</option>
                    <option value="Rechazado">Rechazado</option>
                </select>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-indigo-200">
                <thead class="bg-indigo-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-medium text-indigo-700 uppercase">Estudiante</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-indigo-700 uppercase">Fecha</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-indigo-700 uppercase">Documentos</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-indigo-700 uppercase">Estado</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-indigo-700 uppercase">Acciones</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-indigo-100">
                    @forelse ($postulantes as $postulacion)
                        <tr class="hover:bg-indigo-50 transition">
                            <td class="px-6 py-4">
                                <div class="text-sm font-bold text-gray-900">{{ $postulacion->estudiante->name ?? 'Usuario Eliminado' }}</div>
                                <div class="text-sm text-gray-500">{{ $postulacion->estudiante->email ?? 'N/A' }}</div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">
                                {{ $postulacion->created_at->format('d/m/Y H:i') }}
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <button wire:click="descargarCV({{ $postulacion->id }})" class="text-indigo-600 hover:text-indigo-900 flex items-center font-bold">
                                    <i class="fas fa-file-pdf mr-1 text-red-500"></i> Descargar CV
                                </button>
                                @if($postulacion->cartaPresentacion)
                                <div class="mt-2 text-xs text-gray-600 line-clamp-2 max-w-xs" title="{{ $postulacion->cartaPresentacion }}">
                                    <span class="font-semibold text-gray-800">Carta:</span> {{ $postulacion->cartaPresentacion }}
                                </div>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                    {{ $postulacion->estadoPostulacion === 'Pendiente' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                    {{ $postulacion->estadoPostulacion === 'Revisado' ? 'bg-blue-100 text-blue-800' : '' }}
                                    {{ $postulacion->estadoPostulacion === 'Seleccionado' ? 'bg-green-100 text-green-800' : '' }}
                                    {{ $postulacion->estadoPostulacion === 'Rechazado' ? 'bg-red-100 text-red-800' : '' }}">
                                    {{ $postulacion->estadoPostulacion }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm space-x-2">
                                <div class="relative" x-data="{ open: false }">
                                    <button @click="open = !open" class="text-gray-500 hover:text-indigo-600">
                                        <i class="fas fa-ellipsis-v"></i> Cambiar Estado
                                    </button>
                                    <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-xl z-20 border border-gray-100">
                                        <button wire:click="cambiarEstado({{ $postulacion->id }}, 'Pendiente')" @click="open = false" class="block w-full text-left px-4 py-2 text-sm text-yellow-700 hover:bg-yellow-50">Pendiente</button>
                                        <button wire:click="cambiarEstado({{ $postulacion->id }}, 'Revisado')" @click="open = false" class="block w-full text-left px-4 py-2 text-sm text-blue-700 hover:bg-blue-50">Revisado</button>
                                        <button wire:click="cambiarEstado({{ $postulacion->id }}, 'Seleccionado')" @click="open = false" class="block w-full text-left px-4 py-2 text-sm text-green-700 hover:bg-green-50">Seleccionado</button>
                                        <button wire:click="cambiarEstado({{ $postulacion->id }}, 'Rechazado')" @click="open = false" class="block w-full text-left px-4 py-2 text-sm text-red-700 hover:bg-red-50">Rechazado</button>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-6 text-sm text-gray-600">No hay postulantes para esta oferta.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
