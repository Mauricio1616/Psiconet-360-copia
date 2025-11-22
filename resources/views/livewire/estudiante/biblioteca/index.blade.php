<div class="max-w-7xl mx-auto p-6">

    {{-- Título --}}
    <div class="text-center mb-8">
        <h2 class="text-3xl sm:text-4xl font-extrabold text-indigo-800 mb-2">📚 Biblioteca Digital</h2>
        <p class="text-gray-600 text-sm sm:text-base">
            Explora nuestros libros y recursos digitales. Encuentra lo que buscas fácilmente.
        </p>
    </div>

    <div class="flex flex-col sm:flex-row justify-center mb-8 gap-3">
        <button wire:click="resetearSelect"
            class="bg-red-600 text-stone-50 px-4 py-2 rounded-lg hover:bg-red-400 transition">
            <i class="fa-solid fa-trash-can"></i>
        </button>



        {{-- Filtro por Área --}}
        <div class="flex w-full sm:w-80 shadow-sm">
            <select wire:model="selectedArea" wire:change="filtrarLibros"
                class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                <option value="">Todas las áreas</option>
                @foreach ($areaLibros as $row)
                    <option value="{{ $row->areaLibro }}">{{ $row->areaLibro }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex w-full sm:w-80 shadow-sm">
            <select wire:model="selectedAsignatura" wire:change="filtrarLibros"
                class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                <option value="">Todas las Asignaturas</option>
                @foreach ($asignaturaLibros as $row)
                    <option value="{{ $row->asignaturaLibro }}">{{ $row->asignaturaLibro }}</option>
                @endforeach

            </select>
        </div>


        {{-- Buscador por texto --}}
        <div class="lg:mx-3 flex w-full sm:w-80 shadow-sm">
            <input type="text" wire:model.debounce.500ms="search"
                placeholder="Buscar por título, autor o categoría..."
                class="flex-1 px-4 py-2 border border-gray-300 border-r-0 rounded-l-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition" />

            {{-- Opcional: botón, pero ya no es necesario para filtrar --}} <button wire:click="buscar"
                class="bg-indigo-600 text-white px-4 py-2 rounded-r-lg hover:bg-indigo-700 transition"> Buscar </button>
        </div>
         @include('livewire.estudiante.biblioteca.create')
    </div>


    {{-- Galería responsiva --}}
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-6">
        @forelse ($libros as $libro)
            <div
                class="relative group cursor-pointer border-4 border-white rounded-xl shadow-xl overflow-hidden hover:shadow-lg transition ">
                {{-- Portada --}}
                @if ($libro->portadaLibro)
                    <img src="{{ asset('storage/' . $libro->portadaLibro) }}" alt="{{ $libro->tituloLibro }}"
                        class="w-full h-80 object-cover transition-transform duration-300 group-hover:scale-105">
                @else
                    <div class="w-full h-64 flex items-center justify-center bg-gray-200 text-gray-700 font-bold">
                        Sin Portada
                    </div>
                @endif

                {{-- Overlay hover --}}
                <div
                    class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-50
                            flex items-center justify-center opacity-0 group-hover:opacity-100
                            transition duration-300">
                    <button wire:click="abrirModal({{ $libro->id }})"
                        class="text-white text-lg font-bold px-4 py-2 rounded-lg bg-indigo-600 bg-opacity-80 hover:bg-indigo-700 transition">
                        Leer 👁
                    </button>
                </div>

                {{-- Título --}}
                <div
                    class="absolute bottom-0 left-0 right-0 bg-black bg-opacity-60 text-white
                            text-sm font-semibold p-2 text-center truncate">
                    {{ $libro->tituloLibro }}
                </div>
            </div>
        @empty
            <div class="col-span-full text-center text-gray-600 py-10">
                No hay libros disponibles.
            </div>
        @endforelse
    </div>

    {{-- Modal para ver libro --}}
    @include('livewire.estudiante.biblioteca.view')
</div>
