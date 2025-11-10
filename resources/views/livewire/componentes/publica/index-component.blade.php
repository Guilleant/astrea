@push('externas')
    <script type="module" src="https://cdn.jsdelivr.net/npm/@justinribeiro/lite-youtube@1/lite-youtube.min.js"></script>
@endpush

<div>
    <header class="relative w-full flex flex-col overflow-hidden mb-10 md:mb-32 mt-[72px] index-header">
        <div class="w-full bg-white">
            <video src="{{ asset('videos/header-index.mp4') }}" autoplay loop muted playsinline defaultmuted
                class="w-full bg-top overflow-hidden rounded-tr-[90px] md:rounded-tr-[120px] lg:rounded-tr-[180px]"></video>
        </div>
    </header>
</div>
