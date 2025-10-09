            @if($mostrarLector)
                <iframe
                    src="{{ asset('pdfjs/web/viewer.html') }}?file={{ urlencode(Storage::url($libroSeleccionado->archivoLibro)) }}#toolbar=0&view=FitH&navpanes=0"
                    class="w-full h-full"
                    allowfullscreen
                    frameborder="0">
                </iframe>
            @endif
