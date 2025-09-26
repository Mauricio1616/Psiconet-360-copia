<div>
    @include('components.alert')
    <div class="max-w-12xl mx-auto bg-white rounded-3xl shadow-2xl p-6 sm:p-8 lg:p-10">

        <h2 class="text-xl font-bold text-indigo-800 mb-6 text-center">Documentos Formales</h2>

        <div class="flex justify-end mb-6">
            <button wire:click="$set('openModalCreate', true)"
                class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition transform hover:scale-105">
                Subir Documento
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-indigo-200">
                <thead class="bg-indigo-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-medium text-indigo-700 uppercase tracking-wider">#</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-indigo-700 uppercase tracking-wider">Título</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-indigo-700 uppercase tracking-wider">Subido por</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-indigo-700 uppercase tracking-wider">Fecha</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-indigo-700 uppercase tracking-wider">Estado</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-indigo-700 uppercase tracking-wider">Acciones</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-indigo-100">
                    @forelse ($docs as $index => $doc)
                        <tr class="hover:bg-indigo-50 transition-colors duration-200">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-800">{{ $index + 1 }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-800">{{ $doc->tituloDF }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-800">{{ $doc->user->name }}</td>

                            <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-800">
                                {{ $doc->created_at->translatedFormat('d \d\e F \d\e Y') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold
                                @if($doc->estadoDF === 'publicado') text-green-600
                                @elseif($doc->estadoDF === 'archivado') text-gray-600
                                @else text-yellow-600 @endif">
                                {{ ucfirst($doc->estadoDF) }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-800 space-x-3">
                                <a href="{{ Storage::url($doc->documentoDF) }}" target="_blank"
                                    class="bg-indigo-600 text-white px-3 py-1 rounded-lg text-sm hover:bg-indigo-700 transition">
                                    Ver PDF
                                </a>
                                <button onclick="confirmDelete({{ $doc->id }})"
                                    class="bg-red-600 text-white px-3 py-1 rounded-lg text-sm hover:bg-red-700 transition">
                                    Eliminar
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-4 text-center text-sm text-indigo-800">
                                No hay documentos registrados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Modal crear --}}
    @include('livewire.admin.documentoFormal.create')
</div>
