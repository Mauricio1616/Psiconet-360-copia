<div>
    @include('components.alert')
    @include('livewire.admin.consultas.detalles')
    <div class="max-w-12xl mx-auto bg-white rounded-3xl shadow-2xl p-6 sm:p-8 lg:p-10">

        <h2 class="text-xl font-bold text-indigo-800 mb-6 text-center">Estados de las Consultas</h2>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-indigo-200">
                <thead class="bg-indigo-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-sm font-medium text-indigo-700 uppercase tracking-wider">#
                        </th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-indigo-700 uppercase tracking-wider">
                            Cod.</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-indigo-700 uppercase tracking-wider">
                            Fecha</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-indigo-700 uppercase tracking-wider">
                            Nombre Completo</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-indigo-700 uppercase tracking-wider">
                            Semestre</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-indigo-700 uppercase tracking-wider">
                            Motivo</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-indigo-700 uppercase tracking-wider">
                            Estado</th>
                        <th class="px-6 py-3 text-left text-sm font-medium text-indigo-700 uppercase tracking-wider">
                            Detalle</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-indigo-100">
                    @forelse ($consultas as $index => $row)
                        <tr class="hover:bg-indigo-50 transition-colors duration-200">
                            <!-- Número de fila -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-800">{{ $index + 1 }}</td>

                            <!-- ID o código de consulta -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-800">00{{ $row->id }}</td>
                            {{-- fecha --}}
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-800">
                                {{ \Carbon\Carbon::parse($row->created_at)->translatedFormat('d \d\e F \d\e Y \a \l\a\s h:i A') }}

                                {{-- nombre del estudiante --}}
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-800">
                                {{ $row->user->name }} {{ $row->user->apellido }}
                                <!-- Semestre -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-800">{{ $row->semestreActual }}
                            </td>

                            <!-- Motivo -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-800">
                                {{ $row->categoriaConsulta }}
                            </td>

                            <!-- Estado -->
                            <td
                                class="px-6 py-4 whitespace-nowrap text-sm font-semibold
            @if ($row->estadoConsulta === 'atendido') text-green-600
            @elseif($row->estadoConsulta === 'pendiente') text-yellow-500
            @elseif($row->estadoConsulta === 'rechazado') text-red-500 @endif
        ">
                                {{ $row->estadoConsulta }}
                            </td>

                            <!-- Botón detalle -->
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-800">
                                <button wire:click="verDetalle({{ $row->id }})"
                                    class="bg-indigo-600 text-white px-3 py-1 rounded-lg text-sm hover:bg-indigo-700 transition">
                                    Ver detalle
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-4 whitespace-nowrap text-sm text-indigo-800 text-center">
                                No hay consultas registradas.
                            </td>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
