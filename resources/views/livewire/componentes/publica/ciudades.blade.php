<div>

    <header class="relative w-full mb-56 lg:mb-80 flex flex-col items-center">
        <img class="aspect-video object-cover max-h-[480px] w-full sm:rounded-bl-[40px] md:rounded-bl-[90px] lg:rounded-bl-[180px]"
            src="{{ asset('img/habitaciones/sala-colores.jpg') }}" alt="salón de una casa con una mesa y varias sillas">
        <div class="absolute bottom-2/3 flex flex-col items-start gap-y-2 mx-32 animate-header-text">
            <form>
                <label for="city">Nuestros espacios</label>
                <div class="custom-select">
                    <select name="coliving_location" id="coliving_location" class="coliving_location"
                        onchange="javascript:handleSelect(this)">
                        <option>Choose a location</option>
                        <option value="madrid">Madrid</option>
                        <option value="lille">Lille</option>
                        <option value="valencia">Valencia</option>
                        <option value="barcelona">Barcelona</option>
                        <option value="paris">Paris</option>
                    </select>
                </div>
            </form>

        </div>

    <section class="flex flex-col-reverse md:flex-row items-center gap-8 lg:gap-8 mb-24 mx-8 md:mb-56 lg:mx-32 ">
        <img src="{{ asset('img/comunidad/comunidades-virtuales.webp') }}"
            class="w-full aspect-square max-w-96 rounded-md animate-fadeInUp" />
        <div class="animate-fadeInDown">
            <h2 class="text-2xl lg:text-4xl font-bold dark:text-white text-center md:text-left mb-4">Unete a una
                comunidad Dreamco</h1>

                <p class="text-base lg:text-xl dark:text-white opacity-80 mb-2">Lorem, ipsum dolor sit amet consectetur
                    adipisicing elit. Ducimus, eaque totam. Possimus vitae eligendi libero dolores nam aliquid,
                    accusantium consectetur maxime?</p>

                <p class="text-base lg:text-xl dark:text-white opacity-80 mb-2">Lorem ipsum dolor sit amet consectetur,
                    adipisicing elit. Vel qui quos animi ducimus sit ratione rerum!</p>
        </div>
    </section>


</div>

{{-- @assets
    <!-- Animaciones usando el viewport y el scroll (animation-timeline) -->
    <style>
        /* Animar elemento de abajo hacia arriba con la opacidad de 0 a 1 */
        @keyframes fadeInUp {
            0% {
                opacity: 0;
                transform: translateY(110px);
            }

            50% {
                opacity: 0.5;
                transform: translateY(50px);
            }

            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-header-text {
            animation: fadeInUp 1.6s ease-in-out;
        }

        .animate-fadeInUp {
            animation: fadeInUp linear both;
            animation-timeline: view();
            animation-range: entry 30% cover 50%;
        }

        @keyframes fadeInDown {
            0% {
                opacity: 0;
                transform: translateY(-110px);
            }

            50% {
                opacity: 0.5;
                transform: translateY(-50px);
            }

            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fadeInDown {
            animation: fadeInDown linear both;
            animation-timeline: view();
            animation-range: entry 30% cover 50%;
        }

        /* Animar la opacidad y el scale */
        @keyframes fadeInScale {
            0% {
                opacity: 0;
                transform: scale(0.4);
            }

            50% {
                opacity: 0.5;
                transform: scale(0.7);
            }

            100% {
                opacity: 1;
                transform: scale(1);
            }
        }

        .animate-fadeInScale {
            animation: fadeInScale linear both;
            animation-timeline: view();
            animation-range: entry 30% cover 50%;
        }

        /* Animar la opacidad con el scroll */
        @keyframes fadeInOpacity {
            0% {
                opacity: 0;
            }

            100% {
                opacity: 1;
            }
        }

        .animate-fadeInOpacity {
            animation: fadeInOpacity linear both;
            animation-timeline: view();
            animation-range: entry 30% cover 50%;
        }
    </style>
@endassets --}}
