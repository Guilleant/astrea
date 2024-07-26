<div>
    <header
        class="w-full flex mb-10 md:mb-32 bg-cover bg-center h-[260px] md:h-[360px] rounded-bl-[90px] md:rounded-bl-[120px] lg:rounded-bl-[180px] mt-[72px]"
        style="background-image: url({{ asset('img/servicio/header-servicio.avif') }});">

        <div class="my-auto mx-3 md:mx-20 lg:mx-32 flex flex-col items-start gap-y-2 animate-header-text">
            <h1 class="text-2xl md:text-6xl font-bold my-4 text-white max-w-xl"
                style="text-shadow: 0 0 20px rgba(0, 0, 0, 0.9);">
                Explora nuestros servicios
            </h1>
            <p class="text-sm md:text-xl font-medium text-white/90 max-w-[620px]"
                style="text-shadow: 0 0 20px rgba(0, 0, 0, 0.9);">
                Descubre todos los beneficios que Bluely ofrece para mejorar tu estadía en nuestros colivings.
            </p>
        </div>
    </header>

    {{-- <section
        class="flex flex-col items-center bg-top my-20 lg:my-40 rounded-tr-[90px] md:rounded-tr-[120px] lg:rounded-tr-[180px] overflow-hidden h-[800px]"
        style="background-image: url('{{ asset('img/comunidad/header-comunidad.webp') }}');">
        <h2
            class="text-4xl md:text-8xl text-white mt-auto ml-3 md:ml-20 lg:ml-32 self-start -mb-2 lg:-mb-4 font-bold animate-fadeInScale">
            Convive en comunidad
        </h2>

        <div
            class="flex flex-col md:flex-row items-center justify-between px-3 md:px-20 lg:px-32 py-10 w-full bg-[#1ec1b1]">
            <div class="py-6 md:py-10 max-w-96">
                <h4 class="text-white text-xl md:text-3xl">Has parte de una comunidad para disfrutar el doble</h4>
                <p class="text-white/80 text-xs md:text-lg mb-4">Lorem ipsum dolor sit amet consectetur adipisicing
                    elit.
                    Optio ipsa quos ut
                    magnam beatae, in sint ad
                    ullam nostrum dignissimos a sequi quam?</p>
                <a href="{{ route('comunidad') }}"
                    class="bg-white text-[#1ec1b1] px-4 py-2 rounded-lg transition-colors hover:bg-white/90">
                    Mas información
                </a>
            </div>
            <x-carrusel :carruselOptions="$carruselOptionsComunidad" maxWidthClass="max-w-[400px]" lazyLoad=""
                roundedClass="rounded-tr-[90px] md:rounded-tr-[120pxx] lg:rounded-tr-[180px]" />
        </div>
    </section> --}}

    <x-section-with-image backgroundImage="img/comunidad/header-comunidad.webp" title="Convive en comunidad"
        titleClasess="text-white self-start" class="h-[800px]">
        <div
            class="flex flex-col md:flex-row items-center justify-between px-3 md:px-20 lg:px-32 py-10 w-full bg-[#1ec1b1]">
            <div class="py-6 md:py-10 max-w-96">
                <h4 class="text-white text-xl md:text-3xl">Has parte de una comunidad para disfrutar el doble</h4>
                <p class="text-white/80 text-xs md:text-lg mb-4">Lorem ipsum dolor sit amet consectetur adipisicing
                    elit.
                    Optio ipsa quos ut
                    magnam beatae, in sint ad
                    ullam nostrum dignissimos a sequi quam?</p>
                <a href="{{ route('comunidad') }}"
                    class="bg-white text-[#1ec1b1] px-4 py-2 rounded-lg transition-colors hover:bg-white/90">
                    Mas información
                </a>
            </div>
            <x-carrusel :carruselOptions="$carruselOptionsComunidad" maxWidthClass="max-w-[400px]" lazyLoad=""
                roundedClass="rounded-tr-[90px] md:rounded-tr-[120pxx] lg:rounded-tr-[180px]" />
        </div>
    </x-section-with-image>

    <section class="flex flex-col items-center mb-20 lg:mb-32">
        <h2
            class="text-4xl md:text-8xl text-[#1ec1b1] mt-auto mr-3 md:mr-20 lg:mr-32 self-end -mb-2 font-bold animate-fadeInScale">
            Puntuaciónes
        </h2>

        <div
            class="flex flex-col items-center gap-y-8 w-full bg-white rounded-tl-[90px] md:rounded-tl-[120px] lg:rounded-tl-[180px]">
            <div
                class="flex flex-col md:flex-row items-center justify-between gap-4 py-10 w-full px-3 md:px-20 lg:px-32">
                <div class="text-[#1ec1b1] px-4 max-w-[460px] animate-fadeInUp">
                    <h3 class="text-sm md:text-xl font-bold mb-2">Puedes puntuar los inmuebles</h3>
                    <p class="text-xs md:text-base font-normal text-opacity-80">Lorem ipsum dolor sit amet consectetur
                        adipisicing elit. Aperiam fuga sit quia deserunt debitis
                        exercitationem asperiores rem. Dolores earum maiores fugiat, maxime sunt magni.</p>
                </div>

                <img src="{{ asset('img/servicio/puntuacion-arrendador.avif') }}"
                    class="rounded-lg object-cover aspect-video w-[90%] max-w-[420px] animate-fadeInOpacity"
                    alt="hombre con un marcador con el numero 1 de puntuacion">
            </div>

            <div
                class="flex flex-col-reverse md:flex-row items-center justify-between gap-4 py-10 w-full px-3 md:px-20 lg:px-32 bg-[#1ec1b1] rounded-tr-[90px] md:rounded-tr-[120px] lg:rounded-tr-[180px]">
                <img src="{{ asset('img/servicio/puntuaciones.avif') }}"
                    class="rounded-lg object-cover aspect-video w-[90%] max-w-[420px] animate-fadeInOpacity"
                    alt="hombre con un marcador con el numero 1 de puntuacion">

                <div class="text-white px-4 max-w-[460px] animate-fadeInUp">
                    <h3 class="text-sm md:text-xl font-bold mb-2">Puedes puntuar los arrendadores</h3>
                    <p class="text-xs md:text-base font-normal text-opacity-80">Puedes dejar tu valoracion sobre los
                        servicios de los arrendadores de nuestros colivings y ver
                        las valoraciones de los demas</p>
                </div>
            </div>
        </div>
    </section>

    <section class="flex flex-col items-center mb-20 lg:mb-32">
        <h2
            class="text-4xl md:text-8xl text-[#1ec1b1] mt-auto ml-3 md:ml-20 lg:ml-32 self-start -mb-2 font-bold animate-fadeInOpacity">
            PQRS
        </h2>

        <div
            class="flex flex-col items-center gap-y-8 w-full bg-white rounded-tr-[90px] md:rounded-tr-[120px] lg:rounded-tr-[180px]">
            <div
                class="flex flex-col md:flex-row items-center justify-between gap-4 py-4 w-full px-3 md:px-20 lg:px-32">
                <div class="text-[#1ec1b1] max-w-[460px] animate-fadeInUp">
                    <h3 class="text-sm md:text-xl font-bold mb-2">Deja tus quejas</h3>
                    <p class="text-xs md:text-base font-normal text-opacity-80">Cuentanos tus quejas y sugerencias sobre
                        problemas relacionados con nuestros servicios e inmuebles a traves de nuestros medios de quejas
                        y sugerencias</p>
                </div>

                <img src="{{ asset('img/servicio/pqrs.avif') }}"
                    class="rounded-lg object-contain aspect-video w-[90%] max-w-[420px] animate-fadeInOpacity"
                    alt="hombre con un marcador con el numero 1 de puntuacion">
            </div>

            <div
                class="flex flex-col-reverse md:flex-row items-center justify-between gap-4 pt-12 pb-14 w-full px-3 md:px-20 lg:px-32 bg-[#1ec1b1] rounded-tl-[90px] md:rounded-tl-[120px] lg:rounded-tl-[180px]">
                {{-- <img src="{{ asset('img/servicio/faq.avif') }}"
                    class="rounded-lg object-cover object-top aspect-video w-[90%] max-w-[420px] animate-fadeInOpacity"
                    alt="hombre con un marcador con el numero 1 de puntuacion"> --}}
                <x-accordion-propio :preguntasFrequentes="$preguntasFrequentes" />

                <div class="text-white px-4 max-w-[460px] mb-auto animate-fadeInDown">
                    <h3 class="text-sm md:text-xl font-bold mb-2">Resuelve tus dudas con las preguntas frequentes</h3>
                    <p class="text-xs md:text-base font-normal text-opacity-80">Lorem ipsum dolor sit amet consectetur
                        adipisicing elit. Eaque deleniti voluptatibus error cumque dolorem adipisci quaerat quis iste
                        sed beatae dolores, id aut qui laborum!</p>
                </div>
            </div>
        </div>
    </section>

    <section
        class="flex flex-col items-center bg-center my-20 lg:my-40 rounded-tr-[90px] md:rounded-tr-[120px] lg:rounded-tr-[180px] overflow-hidden h-[1060px] md:h-[1160px] lg:h-[960px]"
        style="background-image: url('{{ asset('img/servicio/man-card.jpg') }}');">
        <h2
            class="text-4xl md:text-8xl text-white mt-32 ml-3 md:ml-20 lg:ml-32 self-start -mb-2 font-bold animate-fadeInScale">
            Pagos
        </h2>

        <div
            class="flex flex-col items-center gap-y-8 w-full h-full bg-white rounded-tr-[90px] md:rounded-tr-[120px] lg:rounded-tr-[180px]">

            <div
                class="flex flex-col md:flex-row items-center justify-between md:gap-6 px-3 md:px-20 lg:px-32 py-10 w-full bg-[#1ec1b1] rounded-tr-[90px] md:rounded-tr-[120px] lg:rounded-tr-[180px]">
                <div class="py-6 md:py-10 max-w-96">
                    <h4 class="text-white text-sm md:text-xl font-bold mb-2">Realiza tus pagos de forma segura</h4>
                    <p class="text-white text-xs md:text-lg mb-4">Lorem ipsum dolor sit amet consectetur adipisicing
                        elit.
                        Optio ipsa quos ut
                        magnam beatae, in sint ad
                        ullam nostrum dignissimos a sequi quam?</p>
                </div>

                <img src="{{ asset('img/servicio/pagos.webp') }}"
                    class="rounded-lg object-cover aspect-video w-[90%] max-w-[420px] animate-fadeInOpacity"
                    alt="imagen ilustrativa de dos ordenadores y dos manos con una tarjeta y bolsa de compras">
            </div>

            <div
                class="flex flex-col md:flex-row items-center gap-4 md:gap-10 px-3 md:px-20 lg:px-32 py-4 w-full bg-white rounded-tl-[90px] md:rounded-tl-[120px] lg:rounded-tl-[180px]">
                <div class="flex flex-col items-center gap-8">
                    <img src="{{ asset('img/servicio/contrato-virtual.avif') }}" alt="Imagen superior"
                        class="aspect-video max-h-64 object-cover rounded-lg transition-transform duration-600 ease-in-out hover:scale-105">

                    <img src="{{ asset('img/servicio/olvida-uso-papel.webp') }}" alt="Imagen inferior"
                        class="hidden md:block aspect-video max-h-64 object-cover rounded-lg transition-transform duration-600 ease-in-out hover:scale-105">
                </div>

                <div class="py-6 md:py-10 text-[#1ec1b1]">
                    <h4 class="text-sm md:text-xl font-bold mb-2">Contratos totalmente virtualizados</h4>
                    <p class="text-xs md:text-lg mb-4 text-opacity-80">Todos los contratos y papeleos se hacen de forma
                        virtual a traves de la plataforma, con los mejores estandares de seguridad y con la mejor
                        experiencia de usuario</p>
                    <p class="text-xs md:text-lg mb-4 text-opacity-80">
                        Olvidate de los papeles y tener que guardar tus documentos en un sitio fisico seguro, hazlo todo
                        desde nuestra plataforma
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="flex flex-col items-center pb-32 bg-white">
        <img src="{{ asset('img/servicio/seccion-accesibilidad.avif') }}"
            class="w-full max-h-96 object-cover rounded-br-[90px] md:rounded-br-[120pxx] lg:rounded-br-[180px]"
            alt="grupo de amigos jugando en un reunion con cervezas sobre una mesa" loading="lazy">

        <div class="animate-fadeInUp w-full">
            <h2
                class="text-4xl md:text-8xl text-[#1ec1b1] mt-10 mb-2 ml-3 md:ml-20 lg:ml-32 self-start font-bold animate-fadeInUp">
                Accesibilidad
            </h2>

            <div class="w-full flex flex-col md:flex-row items-center justify-between px-3 md:px-20 lg:px-32">
                <div class="text-[#1ec1b1] max-w-[460px] mb-4 animate-fadeInLeft">
                    <h3 class="text-sm md:text-xl font-bold mb-2">Zonas comunes</h3>
                    <p class="text-xs md:text-base font-normal text-opacity-80">Lorem ipsum dolor sit amet consectetur
                        adipisicing elit. Aperiam fuga sit quia deserunt debitis
                        exercitationem asperiores rem. Dolores earum maiores fugiat, maxime sunt magni.</p>

                    <h3 class="text-sm md:text-xl font-bold mt-4 mb-2">Huella de carbono</h3>
                    <p class="text-xs md:text-base font-normal text-opacity-80">Lorem ipsum dolor sit amet consectetur
                        adipisicing elit. Aperiam fuga sit quia deserunt debitis
                        exercitationem asperiores rem. Dolores earum maiores fugiat, maxime sunt magni.</p>
                </div>
                <x-carrusel :carruselOptions="$carruselOptionsAccesibilidad" maxWidthClass="max-w-[480px]" lazyLoad=""
                    roundedClass="rounded-br-[90px] md:rounded-br-[120pxx] lg:rounded-br-[180px]" />
            </div>
        </div>
    </section>
</div>
