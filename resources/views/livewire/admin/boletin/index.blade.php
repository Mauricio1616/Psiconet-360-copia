<div x-data="{ openModal: false }" x-on:close-modal.window="openModal = false" class="p-4 bg-gray-50 min-h-screen">

    <!-- Success Alerts -->
    @if (session()->has('success'))
        <div x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 3000)"
            class="fixed top-5 right-5 z-50 flex items-center w-full max-w-xs p-4 space-x-3 text-sm text-green-800 bg-green-100 rounded-lg shadow-lg"
            role="alert">
            <svg class="w-5 h-5 inline mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                    clip-rule="evenodd"></path>
            </svg>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
    @endif
    @include('components.delete-modal')

    <div class="max-w-7xl mx-auto">
        <!-- Header -->
        <div
            class="flex flex-col md:flex-row justify-between items-center mb-6 bg-white p-6 rounded-2xl shadow-sm border border-gray-100 gap-4">
            <div class="mb-2 md:mb-0">
                <h1
                    class="text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-indigo-600">
                    Boletines Informativos
                </h1>
                <p class="text-gray-500 mt-1">Administra los boletines informativos y comunicados</p>
            </div>

            <div class="flex flex-col md:flex-row gap-4 w-full md:w-auto items-center">
                <!-- Search Bar -->
                <div class="relative w-full md:w-64">
                    <input wire:model.live.debounce.300ms="search" type="text"
                        placeholder="Buscar por título o autor..."
                        class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm shadow-sm">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                            fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd"
                                d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                                clip-rule="evenodd" />
                        </svg>
                    </div>
                </div>

                <button wire:click="resetForm" @click="openModal = true"
                    class="w-full md:w-auto bg-blue-600 hover:bg-blue-700 text-white font-medium py-2.5 px-5 rounded-lg shadow-lg flex items-center justify-center transition-all duration-300 transform hover:scale-105 whitespace-nowrap">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Nuevo Boletín
                </button>
            </div>
        </div>

        <!-- Content Grid -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden flex flex-col">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">
                                Portada</th>
                            <th
                                class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider cell-expand">
                                Título / Descripción</th>
                            <th class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">
                                Autor</th>
                            <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">
                                Estado</th>
                            <th class="px-6 py-4 text-center text-xs font-bold text-gray-500 uppercase tracking-wider">
                                Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($boletines as $boletin)
                            <tr class="hover:bg-blue-50/50 transition-colors group">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div
                                        class="relative w-16 h-20 rounded-lg overflow-hidden shadow-sm group-hover:shadow-md transition-shadow">
                                        <img src="{{ asset('storage/' . $boletin->imgBoletin) }}"
                                            class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500"
                                            alt="Portada">
                                    </div>
                                </td>
                                <td class="px-6 py-4 cell-expand">
                                    <h3
                                        class="text-sm font-bold text-gray-900 mb-1 group-hover:text-blue-600 transition-colors">
                                        {{ $boletin->tituloBoletin }}
                                    </h3>
                                    <p class="text-xs text-gray-500 line-clamp-2 leading-relaxed">
                                        {{ $boletin->descripcionBoletin }}
                                    </p>
                                    <div class="mt-2 flex items-center space-x-3">
                                        @if($boletin->pdfBoletin)
                                            <span
                                                class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-red-50 text-red-700 border border-red-100">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z">
                                                    </path>
                                                </svg>
                                                PDF
                                            </span>
                                        @endif
                                        @if($boletin->enlaceBoletin)
                                            <span
                                                class="inline-flex items-center px-2 py-1 rounded text-xs font-medium bg-blue-50 text-blue-700 border border-blue-100">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1">
                                                    </path>
                                                </svg>
                                                Enlace
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center text-sm text-gray-600">
                                        {{ $boletin->autorBoletin }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <span
                                        class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full
                                                        {{ $boletin->estadoBoletin === 'publicado' ? 'bg-green-100 text-green-800' : '' }}
                                                        {{ $boletin->estadoBoletin === 'borrador' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                                        {{ $boletin->estadoBoletin === 'archivado' ? 'bg-gray-100 text-gray-800' : '' }}">
                                        {{ ucfirst($boletin->estadoBoletin) }}
                                    </span>
                                </td>
                                <td class="p-4 text-center">
                                    <div class="flex justify-center items-center space-x-2">
                                        {{-- Botón Ver (Ojito) --}}
                                        @if($boletin->enlaceBoletin)
                                            <a href="{{ Str::startsWith($boletin->enlaceBoletin, ['http://', 'https://']) ? $boletin->enlaceBoletin : 'https://' . $boletin->enlaceBoletin }}"
                                                target="_blank"
                                                class="p-2 text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors tooltip"
                                                title="Ver Enlace">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                                    </path>
                                                </svg>
                                            </a>
                                        @elseif($boletin->pdfBoletin)
                                            <a href="{{ asset('storage/' . $boletin->pdfBoletin) }}" target="_blank"
                                                class="p-2 text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors tooltip"
                                                title="Ver PDF">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                                    </path>
                                                </svg>
                                            </a>
                                        @endif

                                        <button wire:click="edit({{ $boletin->id }})" @click="openModal = true"
                                            class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors tooltip"
                                            title="Editar">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                                                </path>
                                            </svg>
                                        </button>
                                        <button type="button"
                                            @click="$dispatch('confirm-delete', { id: {{ $boletin->id }} })"
                                            class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors tooltip"
                                            title="Eliminar">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                </path>
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-gray-400">
                                    <div class="flex flex-col items-center">
                                        <svg class="w-12 h-12 mb-3 text-gray-300" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                            </path>
                                        </svg>
                                        <p class="text-base font-medium">No hay boletines registrados</p>
                                        <p class="text-sm mt-1">Comienza añadiendo un nuevo boletín</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($boletines->hasPages())
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-100">
                    {{ $boletines->links() }}
                </div>
            @endif
        </div>
    </div>

    {{-- Manual Modal --}}
    <div x-show="openModal" x-transition class="fixed inset-0 flex items-center justify-center z-50"
        style="display: none;" x-on:keydown.escape.window="openModal = false; $wire.resetForm()"
        x-on:close-modal.window="openModal = false">

        <div class="absolute inset-0 bg-black/40" @click="openModal=false; $wire.resetForm()"></div>

        <div class="relative bg-white rounded-xl shadow-2xl max-w-7xl w-full p-0 overflow-y-auto max-h-[90vh]"
            @click.stop>
            @if($isEditing)
                @include('livewire.admin.boletin.update')
            @else
                @include('livewire.admin.boletin.create')
            @endif
        </div>
    </div>
</div>