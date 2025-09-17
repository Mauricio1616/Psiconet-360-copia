<div class="space-y-6">
    <!-- Título -->
    <h1 class="text-2xl font-bold text-gray-800">Buscar Amigos</h1>
    <p class="text-gray-600">Encuentra personas y conecta con ellas.</p>

    <!-- Buscador -->
    <div class="relative">
        <input type="text" placeholder="Buscar por nombre, correo..."
               wire:model.live="buscar"
               class="w-full border rounded-xl px-4 py-2 pl-10 focus:ring-2 focus:ring-c-pri focus:outline-none">
        <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
    </div>

    <!-- Perfiles recomendados -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Card Amigo -->
        <div class="bg-white rounded-2xl shadow hover:shadow-lg transition overflow-hidden">
            <div class="p-4 flex flex-col items-center">
                <div class="w-20 h-20 rounded-full overflow-hidden border-4 border-c-pri shadow">
                    <img src="https://randomuser.me/api/portraits/men/45.jpg"
                         alt="Amigo"
                         class="w-full h-full object-cover">
                </div>
                <h3 class="mt-3 text-lg font-semibold text-gray-800">Carlos Gómez</h3>
                <p class="text-sm text-gray-500">5 amigos en común</p>
                <button
                    class="mt-4 w-full bg-c-pri text-white font-medium px-4 py-2 rounded-xl hover:bg-opacity-90 transition">
                    Agregar Amigo
                </button>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow hover:shadow-lg transition overflow-hidden">
            <div class="p-4 flex flex-col items-center">
                <div class="w-20 h-20 rounded-full overflow-hidden border-4 border-c-pri shadow">
                    <img src="https://randomuser.me/api/portraits/women/36.jpg"
                         alt="Amiga"
                         class="w-full h-full object-cover">
                </div>
                <h3 class="mt-3 text-lg font-semibold text-gray-800">Lucía Ramírez</h3>
                <p class="text-sm text-gray-500">3 amigos en común</p>
                <button
                    class="mt-4 w-full bg-c-pri text-white font-medium px-4 py-2 rounded-xl hover:bg-opacity-90 transition">
                    Agregar Amiga
                </button>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow hover:shadow-lg transition overflow-hidden">
            <div class="p-4 flex flex-col items-center">
                <div class="w-20 h-20 rounded-full overflow-hidden border-4 border-c-pri shadow">
                    <img src="https://randomuser.me/api/portraits/men/30.jpg"
                         alt="Amigo"
                         class="w-full h-full object-cover">
                </div>
                <h3 class="mt-3 text-lg font-semibold text-gray-800">Andrés López</h3>
                <p class="text-sm text-gray-500">7 amigos en común</p>
                <button
                    class="mt-4 w-full bg-c-pri text-white font-medium px-4 py-2 rounded-xl hover:bg-opacity-90 transition">
                    Agregar Amigo
                </button>
            </div>
        </div>
    </div>
</div>
