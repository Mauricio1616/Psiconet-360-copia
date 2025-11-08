            @if ($mostrarLector)
                <iframe src="{{ asset('storage/' . $libroSeleccionado->archivoLibro) }}" class="w-full h-full"
                    frameborder="0" allowfullscreen>
                </iframe>
            @endif
