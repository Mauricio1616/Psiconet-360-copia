<div class="p-6 space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between sm:items-center gap-4 border-b pb-3 mb-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                <i class="fa-solid fa-flag text-red-600"></i>
                Reportes de Publicaciones
            </h1>
            <p class="text-gray-500 text-sm">Revisa las publicaciones reportadas y los motivos de reporte.</p>
        </div>
    </div>

    <!-- Tabla de reportes -->
    <div class="bg-white shadow-lg rounded-xl overflow-hidden border border-gray-100">
        <table class="min-w-full text-sm text-left text-gray-700">
            <thead class="bg-gray-50 border-b border-gray-200">
                <tr>
                    <th class="px-6 py-3 font-semibold text-gray-600 uppercase w-16">#</th>
                    <th class="px-6 py-3 font-semibold text-gray-600 uppercase">Imagen</th>
                    <th class="px-6 py-3 font-semibold text-gray-600 uppercase">Publicación</th>
                    <th class="px-6 py-3 font-semibold text-gray-600 uppercase">Reportes</th>
                    <th class="px-6 py-3 font-semibold text-gray-600 uppercase">Usuarios / Motivo</th>
                    <th class="px-6 py-3 font-semibold text-gray-600 uppercase">Estado</th>
                    <th class="px-6 py-3 font-semibold text-gray-600 uppercase text-center w-32">Acciones</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-100">
                {{-- @forelse($reportes as $index => $post)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 font-medium text-gray-800">{{ $index + 1 }}</td>
                        <td class="px-6 py-4 text-gray-900">
                            @if ($post->imagenPost)
                                <img src="{{ asset('storage/' . $post->imagenPost) }}"
                                    class="w-20 h-20 object-cover rounded-md border border-gray-300 aspect-square">
                            @else
                                <div
                                    class="h-20 w-20 flex items-center justify-center rounded-md border bg-gray-100 text-gray-700 font-bold">
                                    S/N</div>
                            @endif

                        </td>
                        <td class="px-6 py-4 text-gray-900">{{ Str::limit($post->contenidoPost, 50) }}</td>
                        <td class="px-6 py-4 text-gray-600">{{ $post->reporte->count() }}</td>
                        <td class="px-6 py-4 text-gray-600">
                            <ul class="list-disc list-inside">
                                @foreach ($post->reporte as $reporte)
                                    <li><strong>{{ $reporte->user->name }}:</strong> {{ $reporte->motivo }}</li>
                                @endforeach
                            </ul>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <select wire:change="updateEstado({{ $post->id }}, $event.target.value)"
                                class="border border-gray-300 rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-indigo-500 w-full
                                    @if ($post->reportadoPost == 1) bg-red-100 text-red-700 @else bg-green-100 text-green-700 @endif">
                                <option class="bg-green-100 text-green-700" value="0"
                                    @if ($post->reportadoPost == 0) selected @endif>Activo</option>
                                <option class="bg-red-100 text-red-700" value="1"
                                    @if ($post->reportadoPost == 1) selected @endif>Restringir
                                </option>
                            </select>
                        </td>


                        <td class="px-6 py-4 text-center">
                            <button wire:click="verPublicacion({{ $post->id }})"
                                class="text-blue-600 hover:text-blue-800 transition">
                                <i class="fa-solid fa-eye text-lg"></i>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-6 text-gray-500 italic">
                            No hay publicaciones reportadas.
                        </td>
                    </tr>
                @endforelse --}}
            </tbody>
        </table>
    </div>

</div>
