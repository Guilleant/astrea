<div class="p-4">
    <h2 class="text-xl font-bold mb-4">Generar Certificado con DOMPDF</h2>
    <button wire:click="generarPdfSuelo(1)" class="px-4 py-2 bg-green-600 rounded">
        Generar PDF
    </button>

    @if (session('message'))
        <p class="mt-4 text-green-700">{{ session('message') }}</p>
    @endif
</div>

{{-- <script>
    window.addEventListener('open-pdf', event => {
        window.open(event.detail.url, '_blank');
    });
</script> --}}
