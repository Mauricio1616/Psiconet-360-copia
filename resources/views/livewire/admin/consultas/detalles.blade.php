<!-- detalles (modal) -->
<div id="detailModal"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-black bg-opacity-50"
     role="dialog" aria-modal="true">
  <div class="bg-white rounded-2xl shadow-xl w-11/12 max-w-2xl p-6 relative" role="document" tabindex="-1">
    <button type="button" id="closeModal" class="absolute top-4 right-4 text-gray-500 hover:text-gray-800" aria-label="Cerrar">
      <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
      </svg>
    </button>

    <h3 class="text-lg font-bold text-indigo-800 mb-4">Detalle de la consulta</h3>
    <div id="modalBody" class="text-sm text-gray-700 space-y-2"></div>

    <div class="mt-6 flex justify-end">
      <button type="button" class="btnCerrar bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
        Cerrar
      </button>
    </div>
  </div>
</div>

<!-- script: inicialización robusta -->
<script>
(function () {
  function initModal() {
    const modal = document.getElementById('detailModal');
    if (!modal) {
      console.warn('[modal] Elemento #detailModal no encontrado.');
      return;
    }
    const modalBody = document.getElementById('modalBody');

    function abrirDesdeFila(row) {
      const tds = row.querySelectorAll('td');
      const cod = tds[1]?.textContent?.trim() ?? '';
      const nom = tds[2]?.textContent?.trim() ?? '';
      const sem = tds[3]?.textContent?.trim() ?? '';
      const mot = tds[4]?.textContent?.trim() ?? '';
      const est = tds[5]?.textContent?.trim() ?? '';

      modalBody.innerHTML = `
        <p><strong>Código:</strong> ${cod}</p>
        <p><strong>Nombre:</strong> ${nom}</p>
        <p><strong>Semestre:</strong> ${sem}</p>
        <p><strong>Motivo:</strong> ${mot}</p>
        <p><strong>Estado:</strong> ${est}</p>
      `;

      modal.classList.remove('hidden');
      modal.classList.add('flex');
      // evitar scroll de fondo
      document.documentElement.style.overflow = 'hidden';
      // poner foco en el dialog para accesibilidad
      const dialog = modal.querySelector('[role="document"]') || modal;
      if (dialog) dialog.focus();
    }

    function cerrar() {
      modal.classList.add('hidden');
      modal.classList.remove('flex');
      document.documentElement.style.overflow = '';
    }

    // Delegación de click (captura botones .btnDetalle, cierre, overlay)
    document.addEventListener('click', function (e) {
      const btnDetalle = e.target.closest('.btnDetalle');
      if (btnDetalle) {
        e.preventDefault();
        const tr = btnDetalle.closest('tr');
        if (!tr) {
          console.warn('[modal] No se encontró <tr> padre para el botón detalle.');
          return;
        }
        abrirDesdeFila(tr);
        return;
      }

      if (e.target.closest('#closeModal') || e.target.closest('.btnCerrar')) {
        cerrar();
        return;
      }

      // clic exactamente en el overlay (fondo)
      if (e.target === modal) {
        cerrar();
        return;
      }
    });

    // Cerrar con ESC
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
        cerrar();
      }
    });
  }

  // Inicializar tanto si usas Livewire como si no
  if (window.Livewire) {
    document.addEventListener('livewire:load', initModal);
    // también re-inicializamos tras cada actualización de Livewire (por si acaso)
    document.addEventListener('livewire:update', initModal);
  }
  document.addEventListener('DOMContentLoaded', initModal);
})();
</script>
