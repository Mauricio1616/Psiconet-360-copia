<div>
    <!-- Header del Feed -->
    <div class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="py-6">
                <h1 class="text-3xl font-bold text-gray-900">
                    ¡Bienvenido al Feed, {{ Auth::user()->name }}!
                </h1>
                <p class="mt-2 text-gray-600">
                    Aquí puedes ver las últimas actualizaciones y contenido de Psiconet 360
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
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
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
                            <svg class="h-8 w-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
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
                            <svg class="h-8 w-8 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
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

        <!-- Feed de posts/actividades recientes -->
        <div class="mt-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Actividad Reciente</h2>
            <div class="space-y-6">
                <div class="bg-white shadow rounded-lg p-6">
                    <div class="flex items-start space-x-3">
                        <div class="flex-shrink-0">
                            <div class="h-10 w-10 rounded-full bg-blue-500 flex items-center justify-center">
                                <span class="text-white font-medium">PS</span>
                            </div>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-medium text-gray-900">
                                Psiconet 360
                            </p>
                            <p class="text-sm text-gray-500">
                                Hace 2 horas
                            </p>
                            <div class="mt-2 text-sm text-gray-700">
                                <p>¡Nuevo material de estudio disponible sobre Psicología Cognitiva! 📚</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white shadow rounded-lg p-6">
                    <div class="flex items-start space-x-3">
                        <div class="flex-shrink-0">
                            <div class="h-10 w-10 rounded-full bg-green-500 flex items-center justify-center">
                                <span class="text-white font-medium">EV</span>
                            </div>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-medium text-gray-900">
                                Eventos
                            </p>
                            <p class="text-sm text-gray-500">
                                Hace 1 día
                            </p>
                            <div class="mt-2 text-sm text-gray-700">
                                <p>Recordatorio: Seminario virtual mañana a las 3:00 PM 🎥</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white shadow rounded-lg p-6">
                    <div class="flex items-start space-x-3">
                        <div class="flex-shrink-0">
                            <div class="h-10 w-10 rounded-full bg-green-500 flex items-center justify-center">
                                <span class="text-white font-medium">EV</span>
                            </div>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-medium text-gray-900">
                                Eventos
                            </p>
                            <p class="text-sm text-gray-500">
                                Hace 1 día
                            </p>
                            <div class="mt-2 text-sm text-gray-700">
                                <p>Recordatorio: Seminario virtual mañana a las 3:00 PM 🎥</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-white shadow rounded-lg p-6">
                    <div class="flex items-start space-x-3">
                        <div class="flex-shrink-0">
                            <div class="h-10 w-10 rounded-full bg-green-500 flex items-center justify-center">
                                <span class="text-white font-medium">EV</span>
                            </div>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-medium text-gray-900">
                                Eventos
                            </p>
                            <p class="text-sm text-gray-500">
                                Hace 1 día
                            </p>
                            <div class="mt-2 text-sm text-gray-700">
                                <p>Recordatorio: Seminario virtual mañana a las 3:00 PM 🎥</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-white shadow rounded-lg p-6">
                    <div class="flex items-start space-x-3">
                        <div class="flex-shrink-0">
                            <div class="h-10 w-10 rounded-full bg-green-500 flex items-center justify-center">
                                <span class="text-white font-medium">EV</span>
                            </div>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-medium text-gray-900">
                                Eventos
                            </p>
                            <p class="text-sm text-gray-500">
                                Hace 1 día
                            </p>
                            <div class="mt-2 text-sm text-gray-700">
                                <p>Recordatorio: Seminario virtual mañana a las 3:00 PM 🎥</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-white shadow rounded-lg p-6">
                    <div class="flex items-start space-x-3">
                        <div class="flex-shrink-0">
                            <div class="h-10 w-10 rounded-full bg-green-500 flex items-center justify-center">
                                <span class="text-white font-medium">EV</span>
                            </div>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-medium text-gray-900">
                                Eventos
                            </p>
                            <p class="text-sm text-gray-500">
                                Hace 1 día
                            </p>
                            <div class="mt-2 text-sm text-gray-700">
                                <p>Recordatorio: Seminario virtual mañana a las 3:00 PM 🎥</p>
                            </div>
                        </div>
                    </div>
                </div>


            </div>
        </div>
    </div>
</div>
