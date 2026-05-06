<div x-data="{ openModal: false }"
     x-on:close-modal.window="openModal = false"
     class="p-4">

    @include('components.alert')
    @include('components.delete-modal')

    <div class="max-w-12xl mx-auto bg-white rounded-3xl shadow-2xl p-6 sm:p-8 lg:p-10">
        <h2 class="text-xl font-bold text-indigo-800 mb-6 text-center">Biblioteca de Libros Digitales</h2>

        <div class="flex justify-end mb-6">
            <button wire:click="$set('isEditing', false)" @click="openModal = true"
                class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition transform hover:scale-105">
                Subir Libro
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-indigo-200">
                <thead class="bg-indigo-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-medium text-indigo-700 uppercase">#</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-indigo-700 uppercase">Portada <i
                                class="icons icon-check-success"></i>


                        </th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-indigo-700 uppercase">Título</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-indigo-700 uppercase">Autor</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-indigo-700 uppercase">Categoría</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-indigo-700 uppercase">Fecha</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-indigo-700 uppercase">Publicado por</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-indigo-700 uppercase">Estado</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-indigo-700 uppercase">Acciones</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-indigo-100">
                    @forelse ($libros as $index => $libro)
                        <tr class="hover:bg-indigo-50 transition">
                            <td class="px-6 py-4 text-sm">{{ $index + 1 }}</td>
                            <td class="px-6 py-4">
                                @if ($libro->portadaLibro)
                                    <img src="{{ asset('storage/' . $libro->portadaLibro) }}"
                                        class="h-20 w-16 object-cover rounded-md border border-gray-300">
                                @else
                                    <div
                                        class="h-20 w-16 flex items-center justify-center rounded-md border bg-gray-100 text-gray-700 font-bold">
                                        S/N</div>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm font-semibold text-indigo-800">{{ $libro->tituloLibro }}</td>
                            <td class="px-6 py-4 text-sm">{{ $libro->autorLibro }}</i></td>
                            <td class="px-6 py-4 text-sm">{{ $libro->categoriaLibro ?? '—' }}</td>
                            <td class="px-6 py-4 text-sm">{{ $libro->created_at->translatedFormat('d/m/Y') }}</td>
                            <td class="px-6 py-4 text-sm">{{ $libro->user->name . ' ' . $libro->user->apellido }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-800">
                                <select wire:change="updateEstado({{ $libro->id }}, $event.target.value)"
                                    class="border border-gray-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 w-full">
                                    <option value="borrador" @if ($libro->estadoLibro === 'borrador') selected @endif>Borrador
                                    </option>
                                    <option value="publicado" @if ($libro->estadoLibro === 'publicado') selected @endif>
                                        Publicado</option>
                                    <option value="archivado" @if ($libro->estadoLibro === 'archivado') selected @endif>
                                        Archivado</option>
                                </select>
                            </td>
                            {{-- <td class="px-6 py-4 text-sm font-semibold @if ($libro->estadoLibro === 'publicado') text-green-600 @elseif($libro->estadoLibro==='archivado') text-gray-600 @else text-yellow-600 @endif">{{ ucfirst($libro->estadoLibro) }}</td> --}}
                            <td class="px-6 py-4 text-sm space-x-2">
                                <a href="{{ Storage::url($libro->archivoLibro) }}" target="_blank"
                                    class="bg-indigo-600 text-white px-3 py-1 rounded-lg hover:bg-indigo-700">Ver
                                    PDF</a>
                                <button wire:click="edit({{ $libro->id }})" @click="openModal = true"
                                    class="bg-yellow-600 text-white px-3 py-1 rounded-lg hover:bg-yellow-700">Editar</button>
                                <button @click="$dispatch('confirm-delete', { id: {{ $libro->id }} })"
                                    class="bg-red-600 text-white px-3 py-1 rounded-lg hover:bg-red-700">Eliminar</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="text-center py-6 text-sm text-gray-600">No hay libros registrados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Modal --}}
    <div x-show="openModal"
         x-transition
         class="fixed inset-0 flex items-center justify-center z-50"
         style="display: none;"
         x-on:keydown.escape.window="openModal = false; $wire.resetForm()"
         x-on:close-modal.window="openModal = false">
        <div class="absolute inset-0 bg-black/40" @click="openModal=false; $wire.resetForm()"></div>

        <div class="relative bg-white rounded-xl shadow-2xl max-w-5xl w-full p-6 space-y-4 z-10 max-h-[90vh] overflow-y-auto" @click.stop>
            @if($isEditing)
                @include('livewire.admin.biblioteca.update')
            @else
                @include('livewire.admin.biblioteca.create')
            @endif
        </div>
    </div>
</div>
