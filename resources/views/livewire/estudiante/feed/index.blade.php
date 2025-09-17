<div x-data="{ open: false }">
    <!-- Header del Feed -->
    <div class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="py-6">
                <h1 class="text-3xl font-bold text-gray-900">
                    ¡Bienvenido a Psiconet-360, {{ Auth::user()->name }}!
                </h1>
                <p class="mt-2 text-gray-600">
                    Aquí puedes ver las últimas actualizaciones
                </p>
            </div>
        </div>
    </div>

    <!-- Contenido del Feed -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

            <!-- Tarjeta de ejemplo 1 -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <svg class="h-8 w-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                                </path>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-lg font-medium text-gray-900">Recursos de Estudio</h3>
                            <p class="text-sm text-gray-500">Accede a materiales de psicología</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tarjeta de ejemplo 2 -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <svg class="h-8 w-8 text-green-500" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                                </path>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-lg font-medium text-gray-900">Comunidad</h3>
                            <p class="text-sm text-gray-500">Conecta con otros estudiantes</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tarjeta de ejemplo 3 -->
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <svg class="h-8 w-8 text-purple-500" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                                </path>
                            </svg>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-lg font-medium text-gray-900">Progreso</h3>
                            <p class="text-sm text-gray-500">Revisa tu avance académico</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Botón para abrir modal -->
        <div class="mt-8">
            <button @click="open = true"
                class="w-full bg-white shadow rounded-lg p-4 flex items-center space-x-3 hover:shadow-md transition">
                <div class="h-10 w-10 rounded-full bg-c-pri flex items-center justify-center text-white font-bold">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <span class="text-gray-600">¿Qué estás pensando, {{ Auth::user()->name }}?</span>
            </button>
        </div>

        <!-- Modal -->
  <div x-show="open" class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50">
    <div class="bg-white rounded-2xl shadow-lg w-full max-w-lg p-6 relative">
        <!-- Botón cerrar -->
        <button @click="open = false" class="absolute top-3 right-3 text-gray-400 hover:text-gray-600">
            ✕
        </button>

        <h2 class="text-xl font-bold text-gray-800 mb-4">Crear publicación</h2>

        <form wire:submit.prevent="crearPublicacion" class="space-y-4" x-data="{ vistaPrevia: null }">
            <!-- Campo de texto -->
            <textarea wire:model="contenido" rows="4"
                class="w-full border rounded-lg p-3 focus:ring-2 focus:ring-c-pri focus:outline-none"
                placeholder="¿Qué estás pensando, Wilder?"></textarea>

            <!-- Subir imagen -->
            <div>
                <label class="block text-gray-600 mb-2">Imagen (opcional)</label>

                <!-- Botón custom para subir -->
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center cursor-pointer hover:bg-gray-50 transition relative"
                     @click="$refs.imagenInput.click()">
                    <i class="fa-solid fa-image text-4xl text-c-pri mb-2"></i>
                    <p class="text-gray-500">Haz clic para subir una imagen</p>
                    <input type="file" wire:model="imagen" accept="image/*" x-ref="imagenInput" class="hidden"
                           @change="vistaPrevia = URL.createObjectURL($refs.imagenInput.files[0])">
                </div>

                <!-- Vista previa -->
                <template x-if="vistaPrevia">
                    <div class="mt-4 relative">
                        <img :src="vistaPrevia" alt="Vista previa"
                             class="w-full aspect-square object-cover rounded-lg shadow">
                        <!-- Botón para quitar imagen -->
                        <button type="button" @click="vistaPrevia = null; $refs.imagenInput.value = ''"
                                class="absolute top-2 right-2 bg-black bg-opacity-60 text-white rounded-full px-2 py-1 text-xs">
                            ✕
                        </button>
                    </div>
                </template>
            </div>

            <!-- Botón publicar -->
            <button type="submit"
                class="w-full bg-c-pri text-white font-semibold py-2 rounded-lg hover:bg-opacity-90 transition">
                Publicar
            </button>
        </form>
    </div>
</div>


        <!-- Feed de publicaciones -->
        <div class="mt-8 space-y-6">
            <!-- Post de texto -->
            <div class="bg-white shadow rounded-lg p-6">
                <div class="flex items-start space-x-3">
                    <div class="h-10 w-10 rounded-full bg-c-pri flex items-center justify-center text-white font-bold">
                        WP
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-900">Wilder Poma</p>
                        <p class="text-xs text-gray-500">Hace 10 min</p>
                        <div class="mt-2 text-gray-700">
                            <p>Este es un ejemplo de publicación en Psiconet-360 🚀</p>
                        </div>
                        <!-- Reacciones -->
                        <div class="flex items-center space-x-4 mt-4 text-sm text-gray-600">
                            <button class="hover:text-c-pri">👍 Me gusta</button>
                            <button class="hover:text-c-pri">💬 Comentar</button>
                            <button class="hover:text-red-500">🚩 Reportar</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Post con imagen 1:1 -->
            <div class="bg-white shadow rounded-lg p-6">
                <div class="flex items-start space-x-3">
                    <div class="h-10 w-10 rounded-full bg-c-pri flex items-center justify-center text-white font-bold">
                        PS
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-900">Psiconet 360</p>
                        <p class="text-xs text-gray-500">Hace 1 hora</p>
                        <div class="mt-2 text-gray-700">
                            <p>¡Nuevo material de estudio disponible sobre Psicología Cognitiva! 📚</p>
                        </div>
                        <!-- Imagen cuadrada -->
                        <div class="mt-3 relative w-full aspect-square overflow-hidden rounded-lg shadow">
                            <img src="https://pymstatic.com/2086/conversions/eros-y-psique-wide_webp.webp"
                                alt="Post" class="w-full h-full object-cover">
                        </div>
                        <!-- Reacciones -->
                        <div class="flex items-center space-x-4 mt-4 text-sm text-gray-600">
                            <button class="hover:text-c-pri">👍 Me gusta</button>
                            <button class="hover:text-c-pri">💬 Comentar</button>
                            <button class="hover:text-red-500">🚩 Reportar</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
