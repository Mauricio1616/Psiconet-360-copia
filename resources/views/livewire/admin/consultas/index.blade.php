<div>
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
                    <tr class="hover:bg-indigo-50 transition-colors duration-200">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-800">1</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-800">20200745</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-800">Maria Angela</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-800">1er semestre</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-800">Beca</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-green-600">Atendida</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-800">
                            <!-- Botones -->
                            <button
                                class="btnDetalle bg-indigo-600 text-white px-3 py-1 rounded-lg text-sm hover:bg-indigo-700 transition">
                                Ver detalle
                            </button>
                        </td>
                    </tr>
                    <tr class="hover:bg-indigo-50 transition-colors duration-200">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-800">2</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-800">20200812</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-800">Maria Angela</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-800">2do semestre</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-800">Certificados</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-yellow-500">Pendiente</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-800">
                           <!-- Botones -->
<button class="btnDetalle bg-indigo-600 text-white px-3 py-1 rounded-lg text-sm hover:bg-indigo-700 transition">
  Ver detalle
</button>
                        </td>
                    </tr>
                    <tr class="hover:bg-indigo-50 transition-colors duration-200">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-800">3</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-800">20200933</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-800">Maria Angela</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-800">3er semestre</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-800">Materias / Horarios</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-red-500">Rechazada</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-800">
                            <button
                                class="bg-indigo-600 text-white px-3 py-1 rounded-lg text-sm hover:bg-indigo-700 transition">Ver
                                detalle</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
