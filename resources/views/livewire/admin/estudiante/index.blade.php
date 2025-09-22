<table class="min-w-full divide-y divide-gray-200 rounded-lg shadow">
    <thead class="bg-gray-50">
        <tr>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nombre</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Registro</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Acciones</th>
        </tr>
    </thead>

    <tbody class="bg-white divide-y divide-gray-200">
        @foreach ($usuarios as $index => $row)
            <tr class="hover:bg-gray-50 transition-colors">
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $index + 1 }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $row->name }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $row->registroUniversitario }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $row->email }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm space-x-3">
    {{-- Editar (icono lápiz) --}}
    <a href=""
       class="text-indigo-600 hover:text-indigo-900 transition transform hover:scale-110"
       title="Editar">
        <i class="fa-solid fa-pen-to-square"></i>
    </a>

    {{-- Eliminar (icono basura) --}}
    <button onclick="confirmDelete({{ $row->id }})"
            class="text-red-600 hover:text-red-900 transition transform hover:scale-110"
            title="Eliminar">
        <i class="fa-solid fa-trash"></i>
    </button>
</td>
            </tr>
        @endforeach
    </tbody>
</table>
