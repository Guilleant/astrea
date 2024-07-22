<div>
    <header class="relative w-full my-[72px] flex flex-col items-center">
        <img class="aspect-video object-cover w-full h-[260px] md:h-[480px] rounded-br-[90px] md:rounded-br-[120px] lg:rounded-br-[180px]"
            src="{{ asset('img/comunidad/header-comunidad.webp') }}" alt="salón de una casa con una mesa y varias sillas">

        <div
            class="absolute bottom-10 md:bottom-1/3 flex flex-col items-start gap-y-2 mx-3 md:mx-32 animate-header-text">
            <h1 class="text-2xl lg:text-6xl font-bold lg:my-4 text-white flex-wrap"
                style="text-shadow: 0 0 20px rgba(0, 0, 0, 0.9);">Explora nuestras comunidades {{ env('APP_NAME') }}
            </h1>
            <p class="mb-4 text-sm lg:text-xl font-medium text-white/90 flex-wrap"
                style="text-shadow: 0 0 20px rgba(0, 0, 0, 0.9);">
                La mejor manera de convivir con otras personas</p>
        </div>
    </header>

    <section class="flex flex-col-reverse md:flex-row items-center gap-8 lg:gap-8 mb-24 mx-8 md:mb-56 lg:mx-32 ">
        <img src="{{ asset('img/comunidad/comunidades-virtuales.webp') }}"
            class="w-full aspect-square max-w-96 rounded-md animate-fadeInUp" />
        <div class="animate-fadeInDown">
            <h2 class="text-2xl lg:text-4xl font-bold text-[#1ec1b1] text-center md:text-left mb-4">Unete a una
                comunidad {{ env('APP_NAME') }}</h1>

                <p class="text-base lg:text-xl text-[#1ec1b1] opacity-80 mb-2">Lorem, ipsum dolor sit amet consectetur
                    adipisicing elit. Ducimus, eaque totam. Possimus vitae eligendi libero dolores nam aliquid,
                    accusantium consectetur maxime?</p>

                <p class="text-base lg:text-xl text-[#1ec1b1] opacity-80 mb-2">Lorem ipsum dolor sit amet consectetur,
                    adipisicing elit. Vel qui quos animi ducimus sit ratione rerum!</p>
        </div>
    </section>

    <section class="flex flex-col md:flex-row items-center gap-8 lg:gap-8 mb-24 mx-8 md:mb-56 lg:mx-32 ">
        <div class="animate-fadeInUp">
            <h2 class="text-2xl lg:text-4xl font-bold text-[#1ec1b1] text-center md:text-left mb-4">Coliving con los
                mejores servicios</h1>

                <p class="text-base lg:text-xl text-[#1ec1b1] opacity-80 mb-2">Lorem, ipsum dolor sit amet consectetur
                    adipisicing elit. Ducimus, eaque totam. Possimus vitae eligendi libero dolores nam aliquid,
                    accusantium consectetur maxime?</p>

                <p class="text-base lg:text-xl text-[#1ec1b1] opacity-80 mb-2">Lorem ipsum dolor sit amet consectetur,
                    adipisicing elit. Vel qui quos animi ducimus sit ratione rerum!</p>
        </div>
        <img src="{{ asset('img/comunidad/servicios.webp') }}"
            class="w-full aspect-square max-w-96 rounded-md animate-fadeInOpacity" />
    </section>

    <section class="flex flex-col-reverse md:flex-row items-center gap-8 lg:gap-8 mb-24 mx-8 md:mb-56 lg:mx-32 ">
        <img src="{{ asset('img/comunidad/teletrabajo.avif') }}"
            class="w-full aspect-square max-w-96 rounded-md animate-fadeInScale" />
        <div class="animate-fadeInDown">
            <h2 class="text-2xl lg:text-4xl font-bold text-[#1ec1b1] text-center md:text-left mb-4">Teletrabajo en
                coliving</h1>

                <p class="text-base lg:text-xl text-[#1ec1b1] opacity-80 mb-2">Lorem, ipsum dolor sit amet consectetur
                    adipisicing elit. Ducimus, eaque totam. Possimus vitae eligendi libero dolores nam aliquid,
                    accusantium consectetur maxime?</p>

                <p class="text-base lg:text-xl text-[#1ec1b1] opacity-80 mb-2">Lorem ipsum dolor sit amet consectetur,
                    adipisicing elit. Vel qui quos animi ducimus sit ratione rerum!</p>
        </div>
    </section>
</div>
