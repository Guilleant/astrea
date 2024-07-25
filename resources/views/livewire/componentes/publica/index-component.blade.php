<div>
    <header class="relative max-h-[430px] w-full flex flex-col overflow-hidden mb-10 md:mb-32 mt-[72px]">
        <div class="w-full bg-white">
            <video src="{{ asset('videos/header-index.mov') }}" autoplay loop muted playsinline defaultmuted
                class="w-full bg-top overflow-hidden rounded-tr-[90px] md:rounded-tr-[120px] lg:rounded-tr-[180px]"></video>
        </div>

        <div
            class="absolute inset-0 flex flex-col md:flex-row items-center justify-center md:justify-between gap-y-12 md:gap-8 mx-3 md:mx-16 lg:mx-20 overflow-hidden">
            <div class="flex flex-col items-start gap-y-2 animate-header-text">
                <h1 class="text-2xl md:text-6xl font-bold mt-4 md:mb-4 text-white/80 max-w-80">
                    <span style="text-shadow: 0 0 20px rgba(0, 0, 0, 0.9);">¡Esto es</span>
                    <span class="text-black/90">Blue</span><span class="text-[#1ec1b1]">ly</span><span
                        style="text-shadow: 0 0 20px rgba(0, 0, 0, 0.9);">!</span>
                </h1>
                <p class="text-sm md:text-xl font-medium text-white/90"
                    style="text-shadow: 0 0 20px rgba(0, 0, 0, 0.9);">
                    Vive, Comparte, Innova</p>
            </div>
        </div>
        <div class="absolute bottom-0 right-0 max-h-20 md:max-h-40 max-w-96 z-10 flex flex-col">
            <a href="{{ route('ciudades') }}"
                class="py-1 px-3 md:py-4 md:px-6 bg-[#1ec1b1] transition-colors hover:bg-[#1ec1b1]/90 rounded-tl-[40px]">
                <h2
                    class="w-full h-full text-white font-bold text-xs md:text-xl lg:text-2xl text-right transition-transform hover:scale-105">
                    Nuestros colivings
                </h2>
            </a>
            <a href="{{ route('comunidad') }}"
                class="py-1 px-3 md:py-4 md:px-6 bg-white transition-colors hover:bg-white/90">
                <h2
                    class="w-full h-full text-[#1ec1b1] font-bold text-xs md:text-xl lg:text-2xl text-right transition-transform hover:scale-105">
                    Únete a una comunidad
                </h2>
            </a>
        </div>
    </header>

    <section class="flex flex-col items-center mb-20 lg:mb-48 md:mt-32" id="ciudad-section">
        <header class="mx-3 md:mx-20 lg:mx-32 mt-12 mb-4 flex items-center gap-2 md:gap-6 animate-fadeInUp">
            <h2 class="text-xl md:text-4xl px-3 md:px-20 lg:px-32 text-[#1ec1b1] text-center font-bold">
                Principales ubicaciones
            </h2>
            <a href="{{ route('ciudades') }}"
                class="text-xs md:text-base bg-[#1ec1b1] text-white py-1 px-4 rounded-md">Ver todas</a>
        </header>
        <p class="text-sm md:text-2xl px-3 md:px-20 lg:px-32 text-[#1ec1b1]/80 font-base mb-4 animate-fadeInOpacity">
            Descubre todos los espacios y experiencias unicas que te ofrece Bluely en todo el territorio colombiano
        </p>

        <div class="grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-4 gap-12 lg:gap-x-4 lg:gap-y-16 justify-items-center">
            @foreach ($ciudades as $ciudad)
                <a href="{{ route('ciudad', ['id' => $ciudad['id']]) }}"
                    class="relative w-[90%] max-w-72 overflow-hidden rounded-tr-[60px] md:rounded-tr-[90px] lg:rounded-tr-[120px] animate-fadeInOpacity transition-transform hover:scale-105">

                    <img src="{{ $ciudad->galeria->count() > 0 ? asset($ciudad->galeria[0]->rutafoto) : asset('img/ciudad/default.avif') }}"
                        class="min-h-72 rounded-md object-cover" />

                    <div class="absolute bottom-0 p-4 bg-black bg-opacity-60 w-full">
                        <h3 class="text-white text-xl md:text-2xl font-bold text-center">
                            {{ $ciudad['nombre_municipio'] }}
                        </h3>
                        <p class="text-white/90 text-xs md:text-sm truncate">
                            {{ $ciudad->galeria->count() > 0
                                ? $ciudad->galeria[0]->descripcion
                                : 'Disfruta de los colivings de ' . $ciudad->nombre_municipio }}
                        </p>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    <section
<<<<<<< Updated upstream
        class="flex flex-col items-center bg-cover bg-center mb-20 lg:mb-32 rounded-tr-[90px] md:rounded-tr-[120px] lg:rounded-tr-[180px] overflow-hidden h-[500px] md:h-[700px]"
=======
        class="flex flex-col items-center bg-cover bg-center my-20 lg:my-40 mb-32 rounded-tr-[90px] md:rounded-tr-[120px] lg:rounded-tr-[180px] h-[600px]"
>>>>>>> Stashed changes
        style="background-image: url('{{ asset('img/servicio/header-servicio.avif') }}');">
        <h2
            class="text-4xl md:text-8xl text-[#1ec1b1] mt-auto ml-3 md:ml-20 lg:ml-32 self-start -mb-2 font-bold z-20 animate-fadeInDown">
            Contrata con Bluely
        </h2>

        <div class="flex flex-col items-center w-full">
            <a href="{{ route('inmuebles') }}"
                class="bg-white w-full py-6 md:py-10 px-3 md:px-20 lg:px-32 transition-all hover:brightness-105 hover:scale-105">
                <h4 class="text-[#1ec1b1] text-lg md:text-2xl">¿Tienes una casa grande que quieras arrendar?</h4>
                <p class="text-[#1ec1b1]/80 text-xs md:text-base">Lorem ipsum dolor sit amet consectetur adipisicing
                    elit.
                    Optio ipsa quos ut
                    magnam beatae, in sint ad
                    ullam nostrum dignissimos a sequi quam?</p>
            </a>
            <button data-modal-target="default-modal" data-modal-toggle="default-modal"
                class="bg-[#1ec1b1] w-full py-6 md:py-10 px-3 md:px-20 lg:px-32 transition-all hover:brightness-105 hover:scale-105">
                <h4 class="text-white text-xl md:text-2xl text-left">¿Eres dueño de una casa que quieres vender?
                </h4>
                <p class="text-white/80 text-xs md:text-base text-left">Lorem ipsum dolor sit amet consectetur
                    adipisicing
                    elit.
                    Delectus sint
                    ipsam
                    nobis facere facilis
                    eveniet sapiente illo quae itaque eligendi.</p>
            </button>


            <!-- Main modal -->
            <div id="default-modal" tabindex="-1" aria-hidden="true"
                class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
                <div class="relative p-4 w-[90%] max-w-6xl max-h-full">
                    <!-- Modal content -->
                    <div class="relative bg-[#1ec1b1] rounded-lg shadow pb-8">
                        <!-- Modal header -->
                        <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t border-gray-200">
                            <h3 class="text-xl font-semibold text-white">
                                Bluely, Convive, Innova, Comparte.
                            </h3>
                            <button type="button"
                                class="text-white bg-transparent hover:bg-white hover:text-[#1ec1b1] rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center"
                                data-modal-hide="default-modal">
                                <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                    fill="none" viewBox="0 0 14 14">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                                </svg>
                                <span class="sr-only">Close modal</span>
                            </button>
                        </div>
                        <!-- Modal body -->
                        <div class="p-4 md:p-5 space-y-4 flex flex-col md:flex-row items-center gap-8 md:gap-14">
                            <div>
                                <p class="text-base leading-relaxed text-white/80">
                                    Si quieres vender tu casa, nosotros te la compramos con la mejor oferta del mercado.
                                </p>
                                <p class="text-base leading-relaxed text-white/80">
                                    Descubre la facilidad de vender tu casa con nosotros, contacta con uno de nuestros
                                    asesores ya!.
                                </p>
                            </div>

                            <article
                                class="flex flex-col items-center gap-y-4 w-[90%] max-w-96 lg:max-w-full mx-auto self-start bg-white border border-white/80 pt-4 pb-6 px-3 md:px-8 rounded-xl">
                                <div class="flex items-center gap-x-3">
                                    <img src="https://ui-avatars.com/api/?name=Asesor&background=1ec1b1&color=fff"
                                        class="size-8 md:size-12 rounded-full" alt="Foto de avatar asesor de Bluely">
                                    <h3 class="text-[#1ec1b1] text-2xl md:text-4xl font-bold">Asesor</h3>
                                </div>
                                <p class="text-[#1ec1b1]/80 flex flex-col md:flex-row items-center gap-x-2 self-start">
                                    <x-icon name="o-at-symbol"
                                        class="mx-0 md:mx-2 mb-1 bg-[#1ec1b1] text-white p-2 rounded-full self-start w-8 h-8" />
                                    <span>
                                        <strong>Correo: </strong>asesor@contacme.com
                                    </span>
                                </p>
                                <p class="text-[#1ec1b1]/80 flex flex-col md:flex-row items-center gap-x-2 self-start">
                                    <x-icon name="o-phone"
                                        class="mx-0 md:mx-2 mb-1 bg-[#1ec1b1] text-white p-2 rounded-full self-start w-8 h-8" />
                                    <span>
                                        <strong>WhatsApp: </strong>300 123 4567
                                    </span>
                                </p>
                            </article>
                        </div>
                    </div>
                </div>
            </div>


        </div>
    </section>

<<<<<<< Updated upstream
    <section class="relative flex flex-col items-center px-3 pb-16 md:px-20 lg:px-32 mb-32 h-[600px] md:h-[700px]">
        <div class="absolute inset-0 bg-cover bg-center flex flex-col rounded-tr-[90px] md:rounded-tr-[120px] lg:rounded-tr-[180px]"
            style="background-image: url('{{ asset('img/comunidad/header-comunidad.webp') }}');">
=======
    <section
        class="flex flex-col items-center bg-cover bg-center my-20 lg:my-40 mb-32 rounded-tr-[90px] md:rounded-tr-[120px] lg:rounded-tr-[180px] h-[700px]"
        style="background-image: url('{{ asset('img/comunidad/header-comunidad.webp') }}');">
>>>>>>> Stashed changes

        <h2
            class="text-4xl md:text-8xl text-[#1ec1b1] mt-auto ml-3 md:ml-20 lg:ml-32 self-start -mb-2 font-bold z-20 animate-fadeInDown">
            Comunidad
        </h2>
        <div
            class="w-full flex flex-col md:flex-row items-center justify-between gap-12 px-6 md:px-20 lg:px-32 py-12 bg-white rounded-tr-[90px] md:rounded-tr-[120px] lg:rounded-tr-[180px] animate-fadeInUp">
            <div class="w-full max-w-96 aspect-video bg-[#1ec1b1] flex flex-col py-6 px-4 rounded-xl">
                <h4 class="text-white text-sm md:text-xl font-bold mb-4 max-w-sm">
                    Satisfacción de la comunidad
                </h4>
                <div class="flex items-center">
                    <span class="text-white text-2xl md:text-3xl">4,2</span>
                    <x-icon name="o-star" class="size-4 md:size-8 font-bold text-white" />
                </div>
            </div>
            <div>
                <h4 class="text-[#1ec1b1] text-sm md:text-xl font-bold mb-4 max-w-sm">
                    Conoce a nuestra comunidad y descubre las experiencias que han vivido en Bluely
                </h4>
                <p class="text-[#1ec1b1]/90 text-xs md:text-base font-base mb-8 max-w-sm">
                    Lorem ipsum dolor, sit amet consectetur adipisicing elit. Veniam quia consequatur, provident
                    placeat, deleniti aliquam ea in laborum animi totam incidunt omnis nam ut. Ducimus, animi.
                    Vero provident nihil odit.
                </p>

                <a href="{{ route('comunidad') }}"
                    class="py-3 px-5 bg-[#1ec1b1] text-white font-semibold rounded-lg hover:bg-opacity-90">
                    Mas información
                </a>
            </div>
        </div>
    </section>

    @if ($hasHabitaciones)
        <section class="flex flex-col items-center mx-3 md:mx-20 lg:mx-32 mb-20 lg:mb-32">
            <header
                class="flex items-center mx-3 md:mx-20 lg:mx-32 mt-12 mb-4 gap-2 md:gap-6 md:gap-x-10 animate-fadeInDown">
                <h2 class="text-xl md:text-4xl text-[#1ec1b1] text-center font-bold">
                    Nuestros mejores espacios
                </h2>
                <a href="{{ route('ciudades') }}"
                    class="text-xs md:text-base bg-[#1ec1b1] text-white py-1 px-4 rounded-md">Ver todas</a>
            </header>
            <p class="text-sm md:text-2xl text-[#1ec1b1]/70 font-base mb-8 animate-fadeInDown">
                Descubre nuestros colivings mejor valorados por nuestros clientes, rankeados usando sistema de
                valoración
            </p>

            <!--Grid de espacios-->
            <div
                class="w-full grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-12 lg:gap-x-4 lg:gap-y-16 justify-items-center">
                @foreach ($habitaciones as $habitacion)
                    <a href="{{ route('habitacion', ['id' => $habitacion['id']]) }}"
                        class="relative w-[90%] max-w-80 overflow-hidden rounded-tl-[60px] md:rounded-tl-[90px] lg:rounded-tl-[120px] rounded-br-[60px] md:rounded-br-[90px] lg:rounded-br-[120px] animate-fadeInOpacity transition-transform hover:scale-105">
                        <img src="{{ asset('storage/' . str_replace('public/', '', $habitacion->galeria[0]->rutafoto)) }}"
                            class="min-h-80 rounded-md object-cover" />

                        <h3 class="text-white text-xl md:text-2xl font-bold absolute top-2 right-2">
                            {{ $habitacion['likes'] }}<x-icon class="size-2 md:size-6 -mt-1" name="o-heart" /></h3>

                        <span class="absolute bottom-0 py-4 px-6 md:px-12 bg-black bg-opacity-60 w-full">
                            <strong class="text-white">{{ $habitacion->descripcion }}</strong>
                        </span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <section
        class="flex flex-col items-center px-3 pb-16 md:px-20 lg:px-32 mb-32 lg:mb-32 bg-[#1ec1b1] rounded-tl-[90px] md:rounded-tl-[120px] lg:rounded-tl-[180px]">
        <h2 class="text-xl md:text-4xl text-white text-center mt-12 mb-4 font-bold animate-fadeInScale">
            ¿Por qué elegir Bluely?
        </h2>
        <p class="text-sm md:text-2xl text-white/80 font-base mb-12 md:mb-16 animate-fadeInScale">
            Descubre que nos hace especial por sobre las alternativas tradicionales y disfruta de las mejores
            experiencias con Bluely
        </p>

        <!--Grid de beneficios-->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-12 lg:gap-x-4 lg:gap-y-16 justify-items-center">
            @foreach ($beneficios as $beneficio)
                <div class="flex items-center flex-col gap-y-1 w-[90%] max-w-80 animate-fadeInOpacity">
                    <h3 class="text-white font-bold text-base md:text-2xl">{{ $beneficio['nombre'] }}</h3>
                    <p class="text-white/80 text-xs md:text-sm text-center">
                        {{ $beneficio['descripcion'] }}
                    </p>
                </div>
            @endforeach
        </div>
    </section>

    <section
        class="flex flex-col items-center px-6 pb-16 md:px-20 lg:px-32 mb-20 lg:mb-32 bg-black/90 rounded-tr-[90px] md:rounded-tr-[120px] lg:rounded-tr-[180px] rounded-bl-[90px] md:rounded-bl-[120px] lg:rounded-bl-[180px]">
        <h2
            class="text-2xl md:text-4xl text-white dark:text-white text-center mt-12 mb-8 font-bold animate-fadeInScale">
            Preguntas frecuentes
        </h2>

        <div class="w-full animate-fadeInOpacity">
            <x-accordion-propio :preguntasFrequentes="$preguntasFrequentes" />
        </div>
    </section>

    <section
        class="flex flex-col items-center px-3 md:px-20 lg:px-32 pb-20 lg:pb-32 bg-white rounded-tr-[90px] md:rounded-tr-[120px] lg:rounded-tr-[180px]">
        <h2 class="text-xl md:text-4xl text-[#1ec1b1] text-center mt-12 mb-8 font-bold animate-fadeInScale">
            ¿Qué dicen nuestros clientes?
        </h2>

        @if ($resenas->count() > 0)
            <!--Grid de testimonios-->
            <div
                class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-12 lg:gap-x-4 lg:gap-y-10 justify-items-center">
                @foreach ($resenas as $resena)
                    <div
                        class="flex items-center flex-col gap-y-4 p-8 bg-[#1ec1b1] w-[90%] max-w-80 min-h-80 rounded-tl-[40px] md:rounded-tl-[60px] lg:rounded-tl-[90px] rounded-br-[40px] md:rounded-br-[60px] lg:rounded-br-[80px] animate-fadeInOpacity">
                        <p class="text-white text-sm md:text-base font-normal mt-6 mb-2">{{ $resena['descripcion'] }}
                        </p>

                        <div class="flex items-center justify-between mt-auto w-full">
                            <span class="self-start text-white/90">{{ $resena['estrellas'] }} ⭐</span>
                            <span class="self-end text-white/90">{{ substr($resena['created_at'], 0, -8) }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <article class="bg-[#1ec1b1] text-white rounded-xl px-8 py-10 mx-auto col-span-3">
                <h3 class="text-xl md:text-2xl font-bold mb-1">No hay reseñas actualmente</h3>
                <p class="text-base md:text-lg font-base text-opacity-80">Sigue explorando nuestro pagina, no te
                    arrepentiras...</p>
            </article>
        @endif
    </section>

    <section class="flex flex-col items-center bg-white">
        <div
            class="w-full bg-black/90 px-3 pb-12 md:px-20 lg:px-32 rounded-tr-[90px] md:rounded-tr-[120px] lg:rounded-tr-[180px]">
            <h2 class="text-xl md:text-4xl text-white text-center mt-12 mb-8 font-bold animate-fadeInDown">
                ¿Listo para vivir la experiencia Bluely?
            </h2>
            <p class="text-center text-sm md:text-xl text-white/80 font-base mb-8 md:mb-16 animate-fadeInDown">
                Contacta con nosotros
            </p>

            <section class="grid grid-cols-1 lg:grid-cols-2 items-center gap-x-12 w-full justify-items-center">
                <div class="flex flex-col sm:flex-row items-center gap-2 sm:gap-6 lg:gap-10 mb-3">
                    <header class="self-start animate-fadeInOpacity">
                        <img src="{{ asset('img/fundador-dreamco.avif') }}"
                            alt="foto de jhon victor vidal fundador de Bluely" class="w-20 lg:w-32 mb-2">
                        <h3 class="text-white text-xs md:text-xl font-bold">Jhon Victor Vidal</h3>
                    </header>
                    <div class="max-w-72 animate-fadeInUp">
                        <p class="text-white/80 font-normal text-xs md:text-base mb-4">
                            En Bluely, nos esforzamos por ofrecer experiencias únicas y transformadoras para nuestros
                            residentes.
                        </p>
                        <p class="text-white/80 font-normal text-xs md:text-base mb-4">
                            Si estás buscando un lugar donde puedas desarrollarte, conectar con otros y vivir una
                            experiencia verdaderamente enriquecedora.
                        </p>
                    </div>
                </div>

                <x-form wire:submit.prevent="contactar"
                    class="flex flex-col items-center gap-y-4 w-[90%] max-w-96 lg:max-w-full self-start bg-white border border-white/80 pt-4 pb-6 px-8 rounded-xl animate-fadeInUp">
                    {{-- <x-errors title="Ha habido un error"
                        description="Error al contactar con nosotros, intentelo mas tarde!" icon="o-face-frown" /> --}}

                    <x-input label="Nombre:"
                        class="py-2 px-4 bg-white border border-[#1ec1b1] focus:border-[#1ec1b1] focus:outline-[#1ec1b1] rounded-md w-full"
                        wire:model="form.nombre" />

                    <x-input label="Correo:"
                        class="py-2 px-4 bg-white border border-[#1ec1b1] focus:border-[#1ec1b1] focus:outline-[#1ec1b1] rounded-md w-full"
                        wire:model="form.correo" />

                    <x-input label="Teléfono"
                        class="py-2 px-4 bg-white border border-[#1ec1b1] focus:border-[#1ec1b1] focus:outline-[#1ec1b1] rounded-md w-full"
                        wire:model="form.telefono" />

                    <x-textarea label="Mensaje" placeholder="Me gustaria contratar sus serv..."
                        class="bg-white border border-[#1ec1b1] focus:border-[#1ec1b1] focus:outline-[#1ec1b1]"
                        rows="3" hint="Mandanos un mensaje con la inquietud" wire:model="form.mensaje" />

                    <button type="submit"
                        class="bg-[#1ec1b1] text-white py-2 px-4 rounded-lg font-bold transition hover:brightness-110">
                        Contactar
                    </button>
                </x-form>
            </section>
        </div>
    </section>
</div>
