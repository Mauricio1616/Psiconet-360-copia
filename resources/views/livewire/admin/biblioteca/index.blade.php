<div>
    @include('components.alert')

    <div class="max-w-12xl mx-auto bg-white rounded-3xl shadow-2xl p-6 sm:p-8 lg:p-10">
        <h2 class="text-xl font-bold text-indigo-800 mb-6 text-center">Biblioteca de Libros Digitales</h2>

        <div class="flex justify-end mb-6">
            <button wire:click="$set('openModalCreate', true)"
                class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition transform hover:scale-105">
                Subir Libro
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-indigo-200">
                <thead class="bg-indigo-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-medium text-indigo-700 uppercase">#</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-indigo-700 uppercase">Portada</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-indigo-700 uppercase">Título</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-indigo-700 uppercase">Autor</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-indigo-700 uppercase">Categoría</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-indigo-700 uppercase">Fecha</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-indigo-700 uppercase">Publicado por</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-indigo-700 uppercase">Estado</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-indigo-700 uppercase">Publicar</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-indigo-700 uppercase">Acciones</th>
                    </tr>
                </thead>

                <tbody class="bg-white divide-y divide-indigo-100">
                    @forelse ($libros as $index => $libro)
                        <tr class="hover:bg-indigo-50 transition">
                            <td class="px-6 py-4 text-sm">{{ $index + 1 }}</td>
                            <td class="px-6 py-4">
                                @if ($libro->portadaLibro)
                                    <img src="{{ asset('storage/'.$libro->portadaLibro) }}"
                                        class="h-20 w-16 object-cover rounded-md border border-gray-300">
                                @else
                                    <div
                                        class="h-20 w-16 flex items-center justify-center rounded-md border bg-gray-100 text-gray-700 font-bold">
                                        S/N
                                    </div>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm font-semibold text-indigo-800">{{ $libro->tituloLibro }}</td>
                            <td class="px-6 py-4 text-sm">{{ $libro->autorLibro }}</td>
                            <td class="px-6 py-4 text-sm">{{ $libro->categoriaLibro ?? '—' }}</td>
                            <td class="px-6 py-4 text-sm">{{ $libro->created_at->translatedFormat('d/m/Y') }}</td>
                            <td class="px-6 py-4 text-sm">{{ $libro->user->name . ' ' . $libro->user->apellido }}</td>
                            <td
                                class="px-6 py-4 text-sm font-semibold
                                @if ($libro->estadoLibro === 'publicado') text-green-600
                                @elseif ($libro->estadoLibro === 'archivado') text-gray-600
                                @else text-yellow-600 @endif">
                                {{ ucfirst($libro->estadoLibro) }}
                            </td>


                            <td class="px-6 py-4 text-sm">
                                <select wire:change="updateEstado({{ $libro->id }}, $event.target.value)"
                                    class="border border-gray-300 px-8 rounded-lg p-1 focus:ring-2 focus:ring-indigo-500">
                                    <option value="borrador" @selected($libro->estadoLibro === 'borrador')>Borrador</option>
                                    <option value="publicado" @selected($libro->estadoLibro === 'publicado')>Publicado</option>
                                    <option value="archivado" @selected($libro->estadoLibro === 'archivado')>Archivado</option>
                                </select>
                            </td>

                            <td class="px-6 py-4 text-sm space-x-2">
                                <a href="{{ Storage::url($libro->archivoLibro) }}" target="_blank"
                                    class="bg-indigo-600 text-white px-3 py-1 rounded-lg hover:bg-indigo-700">
                                    Ver PDF
                                </a>
                                <button class="bg-red-600 text-white px-3 py-1 rounded-lg hover:bg-red-700">
                                    Eliminar
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-6 text-sm text-gray-600">
                                No hay libros registrados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @include('livewire.admin.biblioteca.create')
</div>
