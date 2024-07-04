<div>
    <header class="relative w-full">
        <img class="aspect-video object-cover w-full h-[260px] md:h-[480px] -z-20 rounded-br-[90px] md:rounded-br-[120px] lg:rounded-br-[180px]"
            src="{{ asset('img/servicio/header-servicio.avif') }}" alt="salón de una casa con una mesa y varias sillas">

        <div
            class="absolute inset-0 mt-4 flex flex-col md:flex-row items-center justify-center md:justify-between gap-y-12 md:gap-8 mx-3 md:mx-16 lg:mx-20 overflow-hidden">
            <div class="flex flex-col items-start gap-y-2 animate-header-text">
                <h1 class="text-2xl md:text-6xl font-bold my-4 text-white max-w-80"
                    style="text-shadow: 0 0 20px rgba(0, 0, 0, 0.9);">
                    Contrata con Bluely
                </h1>
                <p class="text-sm md:text-xl font-medium text-white/90 max-w-[620px]"
                    style="text-shadow: 0 0 20px rgba(0, 0, 0, 0.9);">
                    Descubre todos los beneficios que Bluely ofrece para hacer crecer tu patrimonio.
                </p>
            </div>
        </div>
    </header>

    <section
        class="flex flex-col items-center px-3 md:px-20 lg:px-32 mt-20 lg:mt-48 bg-white pb-8 md:pb-14 rounded-tr-[90px] md:rounded-tr-[120px] lg:rounded-tr-[180px]">
        <h2 class="text-xl md:text-4xl text-[#1ec1b1] text-center mt-12 mb-4 font-bold animate-fadeInUp">
            ¿Por qué contratar con Bluely?
        </h2>
        <p class="text-sm md:text-2xl text-[#1ec1b1]/80 font-base mb-4 animate-fadeInUp">
            Explora todos los beneficios que te brindamos al contratar con nosotros.
        </p>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-16 mt-8">
            <div class="flex flex-col items-center max-w-80 gap-4 animate-fadeInUp">
                <h3 class="text-lg md:text-xl font-bold text-[#1ec1b1] flex items-center gap-x-2"><x-icon
                        name="o-shopping-bag" class="w-6 h-6" /><span>Inversión sin preocupaciones</span></h3>
                <p class="text-sm md:text-base text-[#1ec1b1]/80">
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Officia labore nihil possimus mollitia
                    perspiciatis, voluptas sint sit dolorum fugit aspernatur aliquid, itaque voluptatem.
                </p>
                <p class="text-sm md:text-base text-[#1ec1b1]/80">
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Impedit, ea voluptatem labore asperiores
                    ipsa nam enim placeat repellat libero dolor!
                </p>
            </div>

            <div class="flex flex-col items-center max-w-80 gap-4 animate-fadeInUp">
                <h3 class="text-lg md:text-xl font-bold text-[#1ec1b1] flex items-center gap-x-2"><x-icon
                        name="o-currency-dollar" class="w-6 h-6" /><span>Maximización de ganancias</span></h3>
                <p class="text-sm md:text-base text-[#1ec1b1]/80">
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Officia labore nihil possimus mollitia
                    perspiciatis, voluptas sint sit dolorum fugit aspernatur aliquid, itaque voluptatem.
                </p>
                <p class="text-sm md:text-base text-[#1ec1b1]/80">
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Impedit, ea voluptatem labore asperiores
                    ipsa nam enim placeat repellat libero dolor!
                </p>
            </div>
            <div class="flex flex-col items-center max-w-80 gap-4 animate-fadeInUp">
                <h3 class="text-lg md:text-xl font-bold text-[#1ec1b1] flex items-center gap-x-2"><x-icon
                        name="o-chat-bubble-left-right" class="w-6 h-6" /><span>Asesoramiento profesional</span></h3>
                <p class="text-sm md:text-base text-[#1ec1b1]/80">
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Officia labore nihil possimus mollitia
                    perspiciatis, voluptas sint sit dolorum fugit aspernatur aliquid, itaque voluptatem.
                </p>
                <p class="text-sm md:text-base text-[#1ec1b1]/80">
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Impedit, ea voluptatem labore asperiores
                    ipsa nam enim placeat repellat libero dolor!
                </p>
            </div>
    </section>

    @if ($serviceId == 1)
        <section class="border border-x-0 border-y-white bg-[#1ec1b1] cursor-pointer mb-20 md:mb-32 overflow-hidden">

            <!-- Calendly link widget begin -->
            <link href="https://assets.calendly.com/assets/external/widget.css" rel="stylesheet">
            <script src="https://assets.calendly.com/assets/external/widget.js" type="text/javascript" async></script>
            <a href=""
                onclick="Calendly.initPopupWidget({url: 'https://calendly.com/jhobahego23/30min'});return false;"
                class="w-full flex items-center justify-between py-12 px-3 lg:px-32 transition-transform hover:scale-105">
                <div>
                    <h3 class="text-left text-lg md:text-xl font-bold text-white">Agendar una llamada</h3>
                    <p class="text-sm md:text-base text-white/80">Agenda una llamada para ser atendido por
                        nuestro equipo especializado</p>
                </div>
                <div class="bg-white rounded-full p-6 lg:p-8"><x-icon name="o-phone-arrow-up-right"
                        class="text-[#1ec1b1] w-8 lg:w-12 h-8 lg:h-12" /></div>
            </a>
            <!-- Calendly link widget end -->

        </section>
    @else
        <section
            class="flex flex-col md:flex-row items-center gap-8 md:gap-14 border border-x-0 border-y-white p-3 md:p-20 lg:p-32 bg-[#1ec1b1] overflow-hidden">
            <div class="w-[90%] max-w-[480px] animate-fadeInUp">
                <h3 class="text-white text-2xl md:text-4xl font-bold">Bluely, Convive, Innova, Comparte</h3>
                <p class="text-white/80 font-normal text-xs md:text-base mb-4">
                    Si quieres vender tu casa, nosotros te la compramos con la mejor oferta del mercado.
                </p>
                <p class="text-white/80 font-normal text-xs md:text-base mb-4">
                    Descubre la facilidad de vender tu casa con nosotros, contacta con uno de nuestros asesores ya!.
                </p>
            </div>
            <article
                class="flex flex-col items-center gap-y-4 w-[90%] max-w-96 lg:max-w-full mx-auto self-start bg-white border border-white/80 pt-4 pb-6 px-8 rounded-xl transition-transform hover:scale-105">
                <div class="flex items-center gap-x-3">
                    <img src="https://ui-avatars.com/api/?name=Asesor&background=1ec1b1&color=fff"
                        class="size-6 md:size-12 rounded-full" alt="Foto de avatar asesor de Bluely">
                    <h3 class="text-[#1ec1b1] text-2xl md:text-4xl font-bold">Asesor</h3>
                </div>
                <p class="text-[#1ec1b1]/80 flex items-center gap-x-2 self-start"><x-icon name="o-at-symbol"
                        class="mx-2 mb-1 bg-[#1ec1b1] text-white p-2 rounded-full size-5 md:size-10" /> <strong>Correo:
                    </strong>asesor@contacme.com</p>
                <p class="text-[#1ec1b1]/80 flex items-center gap-x-2 self-start"><x-icon name="o-phone"
                        class="mx-2 mb-1 bg-[#1ec1b1] text-white p-2 rounded-full size-5 md:size-10" /><strong>WhatsApp:
                    </strong>300 123 4567
                </p>
            </article>
        </section>
    @endif
</div>
