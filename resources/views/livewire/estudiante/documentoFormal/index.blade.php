<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    {{-- alert --}}
    @include('components.alert')
    {{-- modal --}}
    @include('livewire.estudiante.documentoFormal.viewPdf')
    @include('livewire.estudiante.documentoFormal.viewTextCompleto')
    {{-- Contenido principal --}}
    <div class="text-center mb-12 px-4 sm:px-0">
        <h2 class="text-3xl sm:text-4xl font-extrabold text-indigo-700 mb-4 drop-shadow-md">
            Repositorio de Documentos de Psicología
        </h2>
        <p class="text-gray-600 text-base sm:text-lg max-w-2xl mx-auto">
            Encuentra artículos, investigaciones, guías y material académico de psicología organizados para tu consulta.
            Explora recursos confiables que te ayudarán a profundizar en tus estudios y proyectos.
        </p>
    </div>




    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-4 gap-6">
        @forelse ($docs as $doc)
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden flex flex-col">

                {{-- Carátula 5:7 --}}
                <div wire:click="abrirModal({{ $doc->id }})" class="cursor-pointer block">
                    <div class="w-full aspect-[5/7]">
                        @if ($doc->caratulaDF)
                            <img src="{{ Storage::url($doc->caratulaDF) }}" alt="Carátula"
                                class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full bg-indigo-100 flex items-center justify-center">
                                <i class="fa-solid fa-file-pdf text-4xl text-indigo-600"></i>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Info básica --}}
                <div class="p-3 flex-1">
                    {{-- <h3 class="text-sm font-bold text-gray-800 truncate">{{ $doc->tituloDF }}</h3> --}}
                    <h3 class="text-sm font-bold text-gray-800">
                        @if (strlen($doc->tituloDF) > 40)
                            {{ substr($doc->tituloDF, 0, 40) }}…
                            <button wire:click="$set('verDetalleId', {{ $doc->id }})"
                                class="text-indigo-600 hover:underline ml-1">
                                Ver más
                            </button>
                        @else
                            {{ $doc->tituloDF }}
                        @endif
                    </h3>
                    <p class="text-xs text-gray-600 mt-1">{{ $doc->user->name }} {{ $doc->user->apellido }}</p>
                    <p class="text-xs text-gray-500">
                        <span
                            class="inline-flex items-center gap-1 mt-2 px-2 py-1 text-xs rounded-full
        @if ($doc->estadoDF === 'publicado') bg-green-100 text-green-700
        @elseif($doc->estadoDF === 'archivado') bg-gray-100 text-gray-700
        @else bg-yellow-100 text-yellow-700 @endif">

                            @if ($doc->estadoDF === 'publicado')
                                <i class="fa-solid fa-check-circle text-green-600"></i>
                            @endif

                            {{ ucfirst($doc->estadoDF) }}
                        </span>
                        {{ $doc->created_at->diffForHumans() }}
                    </p>


                </div>

                {{-- Pie Facebook: likes + comentarios --}}
                <div class="border-t border-gray-200 px-3 py-2">

                    {{-- Botón Me gusta --}}
                    <div class="flex items-center justify-between text-sm text-gray-600">
                        <button wire:click="toggleLike({{ $doc->id }})"
                            class="flex items-center gap-1 hover:text-indigo-600 transition">
                            <i
                                class="fa-regular fa-thumbs-up {{ $likes[$doc->id] ?? false ? 'fas text-indigo-600' : '' }}"></i>
                            Me gusta
                        </button>
                        <span>{{ $doc->likes_count }}10 Comentarios</span>
                    </div>
                </div>

            </div>
        @empty
            <div class="col-span-full text-center text-indigo-800">No hay documentos registrados.</div>
        @endforelse
    </div>

    @if (session()->has('msgComentario'))
        <div class="mt-4 text-center text-sm text-green-600">{{ session('msgComentario') }}</div>
    @endif
</div>
