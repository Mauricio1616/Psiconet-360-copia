<div>
    <!-- Formulario de Atención al Estudiante – Fake Mejorado -->
    <div
        class="max-w-4xl mx-auto p-6 sm:p-8 lg:p-10 bg-gradient-to-r from-indigo-50 to-white rounded-3xl shadow-2xl space-y-8">
        <form wire:submit.prevent="create">
            <!-- Título -->
            <h1 class="text-2xl sm:text-3xl font-extrabold text-center text-indigo-800 tracking-wide">
                Formulario de Atención al Estudiante
            </h1>

            <!-- Nombre y registro en la misma fila -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-indigo-700 mb-0">Nombre y apellidos</label>
                    <input wire:model='nombreCompleto' type="text" placeholder="Ej. Ana García López" disabled
                        class="mt-1 block w-full rounded-xl border border-indigo-300 bg-white px-4 py-2 text-sm text-indigo-800 shadow-sm placeholder-indigo-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all duration-200" />
                </div>

                <div>
                    <label class="block text-sm font-medium text-indigo-700 mb-0">Registro universitario</label>
                    <input wire:model='registroUniversitario' type="text" disabled placeholder="Ej. 20200745"
                        class="mt-1 block w-full rounded-xl border border-indigo-300 bg-white px-4 py-2 text-sm text-indigo-800 shadow-sm placeholder-indigo-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all duration-200  " />


                </div>
            </div>

            <!-- Teléfono -->
            <div>
                <label class="block text-sm font-medium text-indigo-700 mb-0">WhatsApp</label>
                <input wire:model='numWhatsapp' disabled type="tel" placeholder="Ej. 62385555"
                    class="mt-1 block w-full rounded-xl border border-indigo-300 bg-white px-4 py-2 text-sm text-indigo-800 shadow-sm placeholder-indigo-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all duration-200" />
            </div>

            <!-- Semestre -->
            <div>
                <label class="block text-sm font-medium text-indigo-700 mb-0">Semestre actual</label>
                <select wire:model='semestreActual'
                    class="mt-1 block w-full rounded-xl border border-indigo-300 bg-white px-4 py-2 text-sm text-indigo-800 shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all duration-200 @error('semestreActual') border-red-500 focus:border-red-500 focus:ring-red-200

                    @enderror">
                    <option selected disabled>Seleccione</option>
                    <option>1er semestre</option>
                    <option>2do semestre</option>
                    <option>3er semestre</option>
                    <option>4to semestre</option>
                    <option>5to semestre</option>
                    <option>6to semestre</option>
                    <option>7mo semestre</option>
                    <option>8vo semestre</option>
                    <option>9no semestre</option>
                    <option>10mo semestre</option>
                </select>
            </div>

            <!-- Categorización del motivo -->
            <!-- Categorización del motivo – cada campo en su propia fila -->
            <div>
                <label class="block text-sm font-medium text-indigo-700 mb-1">Categoría del motivo</label>
                <select wire:model="categoriaMotivo"
                    class="mt-1 block w-full rounded-xl border border-indigo-300 bg-white px-4 py-2 text-sm text-indigo-800 shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all duration-200 @error('categoriaMotivo') border-red-500 focus:border-red-500 focus:ring-red-200 @enderror">
                    <option value="" disabled selected>Seleccione categoría</option>
                    <option value="Beca">Beca</option>
                    <option value="Certificados">Certificados</option>
                    <option value="Materias / Horarios">Materias / Horarios</option>
                    <option value="Pagos / Financiero">Pagos / Financiero</option>
                    <option value="Otros">Otros</option>
                </select>
            </div>

            <div class="mt-4">
                <label class="block text-sm font-medium text-indigo-700 mb-1">Detalles del motivo</label>
                <textarea wire:model='detalleMotivo' rows="4" placeholder="Describa más detalles…"
                    class="mt-1 block w-full rounded-xl border border-indigo-300 bg-white px-4 py-2 text-sm text-indigo-800 shadow-sm placeholder-indigo-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all duration-200 @error('detalleMotivo') border-red-500 focus:border-red-500 focus:ring-red-200

                    @enderror"></textarea>
            </div>


            <!-- Aceptación -->
            <fieldset class="border border-indigo-200 rounded-xl p-4">
                <legend class="text-sm font-medium text-indigo-700 px-2">Confirmación</legend>
                <div class="space-y-3 mt-2">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input wire:model='estadoConsulta' type="checkbox"
                            class="rounded border-indigo-300 text-indigo-600 focus:ring-indigo-500 @error('estadoConsulta') border-red-500 focus:border-red-500 focus:ring-red-200

                    @enderror" />
                        <span class="text-sm text-indigo-800">Acepto que la información proporcionada es correcta y
                            envío mi
                            consulta</span>
                    </label>
                </div>
            </fieldset>

            <!-- Botón -->
            <div class="pt-2 text-center">
                <button type="submit"
                    class="w-full sm:w-auto inline-flex justify-center rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-lg hover:bg-indigo-700 hover:shadow-xl focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-all duration-200">
                    Enviar formulario
                </button>
            </div>
        </form>
    </div>


    <!-- Tabla Fake de Estados de Consultas – Con detalle y botón -->
    <div class="max-w-4xl mx-auto mt-10 bg-white rounded-3xl shadow-2xl p-6 sm:p-8 lg:p-10">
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
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-800">1er semestre</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-800">Beca</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-green-600">Atendida</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-800">
                            <button
                                class="bg-indigo-600 text-white px-3 py-1 rounded-lg text-sm hover:bg-indigo-700 transition">Ver
                                detalle</button>
                        </td>
                    </tr>
                    <tr class="hover:bg-indigo-50 transition-colors duration-200">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-800">2</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-800">20200812</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-800">2do semestre</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-800">Certificados</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-yellow-500">Pendiente</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-800">
                            <button
                                class="bg-indigo-600 text-white px-3 py-1 rounded-lg text-sm hover:bg-indigo-700 transition">Ver
                                detalle</button>
                        </td>
                    </tr>
                    <tr class="hover:bg-indigo-50 transition-colors duration-200">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-800">3</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-indigo-800">20200933</td>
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
<script>
    // Espera a que la página cargue
    window.addEventListener('load', () => {
        const preloader = document.getElementById('preloader');
        const mainContent = document.getElementById('mainContent');

        // Oculta preloader y muestra contenido
        preloader.style.display = 'none';
        mainContent.classList.remove('opacity-0');
    });

    // Opcional: mostrar preloader al enviar formulario
    const formButton = document.querySelector('button[type="submit"]');
    formButton.addEventListener('click', () => {
        document.getElementById('preloader').style.display = 'flex';
    });
</script>
