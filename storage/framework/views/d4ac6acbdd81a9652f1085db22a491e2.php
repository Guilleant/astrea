<div>
    <header class="relative max-h-[480px] w-full overflow-hidden my-[72px]">
        <div class="w-full bg-white">
            <video src="<?php echo e(asset('videos/header-index.mov')); ?>" autoplay loop muted playsinline defaultmuted
                class="w-full overflow-hidden rounded-tr-[90px] md:rounded-tr-[120px] lg:rounded-tr-[180px]"></video>
        </div>

        <div
            class="absolute inset-0 mb-12 md:4 flex flex-col md:flex-row items-center justify-center md:justify-between gap-y-12 md:gap-8 mx-3 md:mx-16 lg:mx-20 overflow-hidden">
            <div class="flex flex-col items-start gap-y-2 animate-header-text">
                <h1 class="text-2xl md:text-6xl font-bold my-4 text-white/80 max-w-80">
                    <span style="text-shadow: 0 0 20px rgba(0, 0, 0, 0.9);">¡Esto es</span>
                    <span class="text-black/90">Blue</span><span class="text-[#1ec1b1]">ly</span><span
                        style="text-shadow: 0 0 20px rgba(0, 0, 0, 0.9);">!</span>
                </h1>
                <p class="text-sm md:text-xl font-medium text-white/90"
                    style="text-shadow: 0 0 20px rgba(0, 0, 0, 0.9);">
                    Vive, Comparte, Innova</p>
            </div>
        </div>
        <div class="absolute bottom-0 right-0 max-h-40 max-w-96 z-10 hidden md:flex flex-col">
            <a href="<?php echo e(route('ciudades')); ?>" class="py-4 px-6 bg-[#1ec1b1] transition-colors hover:bg-[#1ec1b1]/90"
                style="border-radius: 40px 0 0 0">
                <h2
                    class="w-full h-full text-white font-bold text-sm md:text-xl lg:text-2xl text-right transition-transform hover:scale-105">
                    Nuestros colivings
                </h2>
            </a>
            <a href="<?php echo e(route('comunidad')); ?>" class="py-4 px-6 bg-white transition-colors hover:bg-white/90">
                <h2
                    class="w-full h-full text-[#1ec1b1] font-bold text-sm md:text-xl lg:text-2xl text-right transition-transform hover:scale-105">
                    Unete a una comunidad
                </h2>
            </a>
        </div>
    </header>

    <section class="flex flex-col items-center mb-20 lg:mb-48 mt-10 md:mt-32" id="ciudad-section">
        <h2
            class="text-xl md:text-4xl px-3 md:px-20 lg:px-32 text-[#1ec1b1] text-center mt-12 mb-4 font-bold animate-fadeInUp">
            Conoce nuestras ubicaciones
        </h2>
        <p class="text-sm md:text-2xl px-3 md:px-20 lg:px-32 text-[#1ec1b1]/80 font-base mb-4 animate-fadeInOpacity">
            Descubre todos los espacios y experiencias unicas que te ofrece Bluely en todo el territorio colombiano
        </p>

        <div class="grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-4 gap-12 lg:gap-x-4 lg:gap-y-16 justify-items-center">
            <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $ciudades; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ciudad): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('ciudad', ['id' => $ciudad['id']])); ?>"
                    class="relative w-[90%] max-w-72 overflow-hidden rounded-tr-[60px] md:rounded-tr-[90px] lg:rounded-tr-[120px] animate-fadeInOpacity transition-transform hover:scale-105">
                    <img src="<?php echo e($ciudad['imagen']); ?>" class="min-h-72 rounded-md object-cover" />

                    <div class="absolute bottom-0 p-4 bg-black bg-opacity-60 w-full">
                        <h3 class="text-white text-xl md:text-2xl font-bold text-center"><?php echo e($ciudad['nombre']); ?>

                        </h3>
                        <p class="text-white/90 text-xs md:text-sm truncate"><?php echo e($ciudad['descripcion']); ?></p>
                    </div>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
        </div>
    </section>

    <section
        class="flex flex-col items-center mb-20 lg:mb-32 rounded-tr-[90px] md:rounded-tr-[120px] lg:rounded-tr-[180px] overflow-hidden h-[700px]"
        style="background-image: url('<?php echo e(asset('img/servicio/header-servicio.avif')); ?>');">
        <h2
            class="text-4xl md:text-8xl text-white mt-auto ml-3 md:ml-20 lg:ml-32 self-start -mb-2 font-bold animate-fadeInScale">
            Contrata con Bluely
        </h2>

        <div class="flex flex-col items-center w-full">
            <a href="<?php echo e(route('inmuebles')); ?>"
                class="bg-[#1ec1b1] w-full py-6 md:py-10 px-3 md:px-20 lg:px-32 transition-all hover:brightness-105 hover:scale-105">
                <h4 class="text-white text-xl md:text-3xl">¿Tienes una casa grande que quieras arrendar?</h4>
                <p class="text-white/80 text-xs md:text-lg">Lorem ipsum dolor sit amet consectetur adipisicing elit.
                    Optio ipsa quos ut
                    magnam beatae, in sint ad
                    ullam nostrum dignissimos a sequi quam?</p>
            </a>
            <button data-modal-target="default-modal" data-modal-toggle="default-modal"
                class="bg-white w-full py-6 md:py-10 px-3 md:px-20 lg:px-32 transition-all hover:brightness-105 hover:scale-105">
                <h4 class="text-[#1ec1b1] text-xl md:text-3xl text-left">¿Eres dueño de una casa que quieres vender?
                </h4>
                <p class="text-[#1ec1b1]/80 text-xs md:text-lg">Lorem ipsum dolor sit amet consectetur adipisicing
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
                                    <?php if (isset($component)) { $__componentOriginalce0070e6ae017cca68172d0230e44821 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce0070e6ae017cca68172d0230e44821 = $attributes; } ?>
<?php $component = Mary\View\Components\Icon::resolve(['name' => 'o-at-symbol'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Mary\View\Components\Icon::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'mx-0 md:mx-2 mb-1 bg-[#1ec1b1] text-white p-2 rounded-full self-start w-8 h-8']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce0070e6ae017cca68172d0230e44821)): ?>
<?php $attributes = $__attributesOriginalce0070e6ae017cca68172d0230e44821; ?>
<?php unset($__attributesOriginalce0070e6ae017cca68172d0230e44821); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce0070e6ae017cca68172d0230e44821)): ?>
<?php $component = $__componentOriginalce0070e6ae017cca68172d0230e44821; ?>
<?php unset($__componentOriginalce0070e6ae017cca68172d0230e44821); ?>
<?php endif; ?>
                                    <span>
                                        <strong>Correo: </strong>asesor@contacme.com
                                    </span>
                                </p>
                                <p class="text-[#1ec1b1]/80 flex flex-col md:flex-row items-center gap-x-2 self-start">
                                    <?php if (isset($component)) { $__componentOriginalce0070e6ae017cca68172d0230e44821 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce0070e6ae017cca68172d0230e44821 = $attributes; } ?>
<?php $component = Mary\View\Components\Icon::resolve(['name' => 'o-phone'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Mary\View\Components\Icon::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'mx-0 md:mx-2 mb-1 bg-[#1ec1b1] text-white p-2 rounded-full self-start w-8 h-8']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce0070e6ae017cca68172d0230e44821)): ?>
<?php $attributes = $__attributesOriginalce0070e6ae017cca68172d0230e44821; ?>
<?php unset($__attributesOriginalce0070e6ae017cca68172d0230e44821); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce0070e6ae017cca68172d0230e44821)): ?>
<?php $component = $__componentOriginalce0070e6ae017cca68172d0230e44821; ?>
<?php unset($__componentOriginalce0070e6ae017cca68172d0230e44821); ?>
<?php endif; ?>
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

    <section class="relative flex flex-col items-center px-3 pb-16 md:px-20 lg:px-32 mb-28 lg:mb-32 h-screen">
        <div class="absolute inset-0 bg-cover bg-center flex flex-col rounded-tr-[90px] md:rounded-tr-[120px] lg:rounded-tr-[180px]"
            style="background-image: url('<?php echo e(asset('img/comunidad/header-comunidad.webp')); ?>');">

            <div class="w-full absolute -bottom-24 md:mt-auto md:bottom-0 animate-fadeInUp">
                <h2 class="px-3 md:px-20 lg:px-32 text-4xl -mb-2 md:text-8xl font-bold text-[#1ec1b1]">
                    Comunidad
                </h2>
                <div
                    class="w-full flex flex-col md:flex-row items-center justify-between gap-12 px-6 md:px-20 lg:px-32 py-12 bg-white rounded-tr-[90px] md:rounded-tr-[120px] lg:rounded-tr-[180px]">
                    <div class="w-full max-w-96 aspect-video bg-[#1ec1b1] flex flex-col py-6 px-4 rounded-xl">
                        <h4 class="text-white text-sm md:text-xl font-bold mb-4 max-w-sm">
                            Satisfacción de la comunidad
                        </h4>
                        <div class="flex items-center">
                            <span class="text-white text-2xl md:text-3xl">4,2</span>
                            <?php if (isset($component)) { $__componentOriginalce0070e6ae017cca68172d0230e44821 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce0070e6ae017cca68172d0230e44821 = $attributes; } ?>
<?php $component = Mary\View\Components\Icon::resolve(['name' => 'o-star'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Mary\View\Components\Icon::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'size-4 md:size-8 font-bold text-white']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce0070e6ae017cca68172d0230e44821)): ?>
<?php $attributes = $__attributesOriginalce0070e6ae017cca68172d0230e44821; ?>
<?php unset($__attributesOriginalce0070e6ae017cca68172d0230e44821); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce0070e6ae017cca68172d0230e44821)): ?>
<?php $component = $__componentOriginalce0070e6ae017cca68172d0230e44821; ?>
<?php unset($__componentOriginalce0070e6ae017cca68172d0230e44821); ?>
<?php endif; ?>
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

                        <a href="<?php echo e(route('comunidad')); ?>"
                            class="py-3 px-5 bg-[#1ec1b1] text-white font-semibold rounded-lg hover:bg-opacity-90">
                            Mas información
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="flex flex-col items-center mx-3 md:mx-20 lg:mx-32 mb-20 lg:mb-32">
        <h2 class="text-xl md:text-4xl text-[#1ec1b1] text-center mt-12 mb-4 font-bold animate-fadeInDown">
            Nuestros mejores espacios
        </h2>
        <p class="text-sm md:text-2xl text-[#1ec1b1]/70 font-base mb-8 animate-fadeInDown">
            Descubre nuestros colivings mejor valorados por nuestros clientes, rankeados usando sistema de valoración
        </p>

        <!--Grid de espacios-->
        <div
            class="w-full grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-12 lg:gap-x-4 lg:gap-y-16 justify-items-center">
            <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $habitaciones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $habitacion): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('habitacion', ['id' => $habitacion['id']])); ?>"
                    class="relative w-[90%] max-w-80 overflow-hidden rounded-tl-[60px] md:rounded-tl-[90px] lg:rounded-tl-[120px] rounded-br-[60px] md:rounded-br-[90px] lg:rounded-br-[120px] animate-fadeInOpacity transition-transform hover:scale-105">
                    <img src="<?php echo e('storage/' . $habitacion->galeria[0]->rutafoto); ?>"
                        class="min-h-80 rounded-md object-cover" />

                    <h3 class="text-white text-xl md:text-2xl font-bold absolute top-2 right-2">
                        <?php echo e($habitacion['likes']); ?><?php if (isset($component)) { $__componentOriginalce0070e6ae017cca68172d0230e44821 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce0070e6ae017cca68172d0230e44821 = $attributes; } ?>
<?php $component = Mary\View\Components\Icon::resolve(['name' => 'o-heart'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Mary\View\Components\Icon::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'size-2 md:size-6 -mt-1']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalce0070e6ae017cca68172d0230e44821)): ?>
<?php $attributes = $__attributesOriginalce0070e6ae017cca68172d0230e44821; ?>
<?php unset($__attributesOriginalce0070e6ae017cca68172d0230e44821); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalce0070e6ae017cca68172d0230e44821)): ?>
<?php $component = $__componentOriginalce0070e6ae017cca68172d0230e44821; ?>
<?php unset($__componentOriginalce0070e6ae017cca68172d0230e44821); ?>
<?php endif; ?></h3>

                    <span class="absolute bottom-0 py-4 px-6 bg-black bg-opacity-60 w-full">
                        <strong class="text-white"><?php echo e($habitacion->descripcion); ?></strong>
                    </span>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
        </div>
    </section>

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
            <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $beneficios; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $beneficio): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="flex items-center flex-col gap-y-1 w-[90%] max-w-80 animate-fadeInOpacity">
                    <h3 class="text-white font-bold text-base md:text-2xl"><?php echo e($beneficio['nombre']); ?></h3>
                    <p class="text-white/80 text-xs md:text-sm text-center">
                        <?php echo e($beneficio['descripcion']); ?>

                    </p>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
        </div>
    </section>

    <section
        class="flex flex-col items-center px-6 pb-16 md:px-20 lg:px-32 mb-20 lg:mb-32 bg-black/90 rounded-tr-[90px] md:rounded-tr-[120px] lg:rounded-tr-[180px] rounded-bl-[90px] md:rounded-bl-[120px] lg:rounded-bl-[180px]">
        <h2 class="text-2xl md:text-4xl dark:text-white text-center mt-12 mb-8 font-bold animate-fadeInScale">
            Preguntas frecuentes
        </h2>

        <div class="w-full animate-fadeInOpacity">
            <?php if (isset($component)) { $__componentOriginal311cab8dbe7160f94db28fc5cbeaddd8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal311cab8dbe7160f94db28fc5cbeaddd8 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.accordion-propio','data' => ['preguntasFrequentes' => $preguntasFrequentes]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('accordion-propio'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['preguntasFrequentes' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($preguntasFrequentes)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal311cab8dbe7160f94db28fc5cbeaddd8)): ?>
<?php $attributes = $__attributesOriginal311cab8dbe7160f94db28fc5cbeaddd8; ?>
<?php unset($__attributesOriginal311cab8dbe7160f94db28fc5cbeaddd8); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal311cab8dbe7160f94db28fc5cbeaddd8)): ?>
<?php $component = $__componentOriginal311cab8dbe7160f94db28fc5cbeaddd8; ?>
<?php unset($__componentOriginal311cab8dbe7160f94db28fc5cbeaddd8); ?>
<?php endif; ?>
        </div>
    </section>

    <section
        class="flex flex-col items-center px-3 md:px-20 lg:px-32 pb-20 lg:pb-32 bg-white rounded-tr-[90px] md:rounded-tr-[120px] lg:rounded-tr-[180px]">
        <h2 class="text-xl md:text-4xl text-[#1ec1b1] text-center mt-12 mb-8 font-bold animate-fadeInScale">
            ¿Qué dicen nuestros clientes?
        </h2>

        <!--Grid de testimonios-->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-12 lg:gap-x-4 lg:gap-y-10 justify-items-center">
            <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $resenas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $resena): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div
                    class="flex items-center flex-col gap-y-4 p-8 bg-[#1ec1b1] w-[90%] max-w-80 min-h-80 rounded-tl-[40px] md:rounded-tl-[60px] lg:rounded-tl-[90px] rounded-br-[40px] md:rounded-br-[60px] lg:rounded-br-[80px] animate-fadeInOpacity">
                    <p class="text-white text-sm md:text-base font-normal mt-6 mb-2"><?php echo e($resena['descripcion']); ?></p>

                    <div class="flex items-center justify-between mt-auto w-full">
                        <span class="self-start text-white/90"><?php echo e($resena['estrellas']); ?> ⭐</span>
                        <span class="self-end text-white/90"><?php echo e(substr($resena['created_at'], 0, -8)); ?></span>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
        </div>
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
                        <img src="<?php echo e(asset('img/fundador-dreamco.avif')); ?>"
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

                <?php if (isset($component)) { $__componentOriginal6bfd0631c6b8a47111403266db046f63 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal6bfd0631c6b8a47111403266db046f63 = $attributes; } ?>
<?php $component = Mary\View\Components\Form::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('form'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Mary\View\Components\Form::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:submit.prevent' => 'contactar','class' => 'flex flex-col items-center gap-y-4 w-[90%] max-w-96 lg:max-w-full self-start bg-white border border-white/80 pt-4 pb-6 px-8 rounded-xl animate-fadeInUp']); ?>
                    <?php if (isset($component)) { $__componentOriginal0fd94c0c5ce0b2e35f931aac4afb81ac = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal0fd94c0c5ce0b2e35f931aac4afb81ac = $attributes; } ?>
<?php $component = Mary\View\Components\Errors::resolve(['title' => 'Ha habido un error','description' => 'Error al contactar con nosotros, intentelo mas tarde!','icon' => 'o-face-frown'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('errors'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Mary\View\Components\Errors::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal0fd94c0c5ce0b2e35f931aac4afb81ac)): ?>
<?php $attributes = $__attributesOriginal0fd94c0c5ce0b2e35f931aac4afb81ac; ?>
<?php unset($__attributesOriginal0fd94c0c5ce0b2e35f931aac4afb81ac); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal0fd94c0c5ce0b2e35f931aac4afb81ac)): ?>
<?php $component = $__componentOriginal0fd94c0c5ce0b2e35f931aac4afb81ac; ?>
<?php unset($__componentOriginal0fd94c0c5ce0b2e35f931aac4afb81ac); ?>
<?php endif; ?>

                    <?php if (isset($component)) { $__componentOriginalf51438a7488970badd535e5f203e0c1b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf51438a7488970badd535e5f203e0c1b = $attributes; } ?>
<?php $component = Mary\View\Components\Input::resolve(['label' => 'Nombre:'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Mary\View\Components\Input::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'py-2 px-4 bg-white border border-[#1ec1b1] focus:border-[#1ec1b1] focus:outline-[#1ec1b1] rounded-md w-full','wire:model' => 'form.nombre']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf51438a7488970badd535e5f203e0c1b)): ?>
<?php $attributes = $__attributesOriginalf51438a7488970badd535e5f203e0c1b; ?>
<?php unset($__attributesOriginalf51438a7488970badd535e5f203e0c1b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf51438a7488970badd535e5f203e0c1b)): ?>
<?php $component = $__componentOriginalf51438a7488970badd535e5f203e0c1b; ?>
<?php unset($__componentOriginalf51438a7488970badd535e5f203e0c1b); ?>
<?php endif; ?>

                    <?php if (isset($component)) { $__componentOriginalf51438a7488970badd535e5f203e0c1b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf51438a7488970badd535e5f203e0c1b = $attributes; } ?>
<?php $component = Mary\View\Components\Input::resolve(['label' => 'Correo:'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Mary\View\Components\Input::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'py-2 px-4 bg-white border border-[#1ec1b1] focus:border-[#1ec1b1] focus:outline-[#1ec1b1] rounded-md w-full','wire:model' => 'form.correo']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf51438a7488970badd535e5f203e0c1b)): ?>
<?php $attributes = $__attributesOriginalf51438a7488970badd535e5f203e0c1b; ?>
<?php unset($__attributesOriginalf51438a7488970badd535e5f203e0c1b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf51438a7488970badd535e5f203e0c1b)): ?>
<?php $component = $__componentOriginalf51438a7488970badd535e5f203e0c1b; ?>
<?php unset($__componentOriginalf51438a7488970badd535e5f203e0c1b); ?>
<?php endif; ?>

                    <?php if (isset($component)) { $__componentOriginalf51438a7488970badd535e5f203e0c1b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf51438a7488970badd535e5f203e0c1b = $attributes; } ?>
<?php $component = Mary\View\Components\Input::resolve(['label' => 'Teléfono'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Mary\View\Components\Input::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'py-2 px-4 bg-white border border-[#1ec1b1] focus:border-[#1ec1b1] focus:outline-[#1ec1b1] rounded-md w-full','wire:model' => 'form.telefono']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf51438a7488970badd535e5f203e0c1b)): ?>
<?php $attributes = $__attributesOriginalf51438a7488970badd535e5f203e0c1b; ?>
<?php unset($__attributesOriginalf51438a7488970badd535e5f203e0c1b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf51438a7488970badd535e5f203e0c1b)): ?>
<?php $component = $__componentOriginalf51438a7488970badd535e5f203e0c1b; ?>
<?php unset($__componentOriginalf51438a7488970badd535e5f203e0c1b); ?>
<?php endif; ?>

                    <?php if (isset($component)) { $__componentOriginaleda28cbc945270b2059ee861cf34a6bc = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaleda28cbc945270b2059ee861cf34a6bc = $attributes; } ?>
<?php $component = Mary\View\Components\Textarea::resolve(['label' => 'Mensaje','hint' => 'Mandanos un mensaje con la inquietud'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('textarea'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Mary\View\Components\Textarea::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['placeholder' => 'Me gustaria contratar sus serv...','class' => 'bg-white border border-[#1ec1b1] focus:border-[#1ec1b1] focus:outline-[#1ec1b1]','rows' => '3','wire:model' => 'form.mensaje']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginaleda28cbc945270b2059ee861cf34a6bc)): ?>
<?php $attributes = $__attributesOriginaleda28cbc945270b2059ee861cf34a6bc; ?>
<?php unset($__attributesOriginaleda28cbc945270b2059ee861cf34a6bc); ?>
<?php endif; ?>
<?php if (isset($__componentOriginaleda28cbc945270b2059ee861cf34a6bc)): ?>
<?php $component = $__componentOriginaleda28cbc945270b2059ee861cf34a6bc; ?>
<?php unset($__componentOriginaleda28cbc945270b2059ee861cf34a6bc); ?>
<?php endif; ?>

                    <button type="submit"
                        class="bg-[#1ec1b1] text-white py-2 px-4 rounded-lg font-bold transition hover:brightness-110">
                        Contactar
                    </button>
                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal6bfd0631c6b8a47111403266db046f63)): ?>
<?php $attributes = $__attributesOriginal6bfd0631c6b8a47111403266db046f63; ?>
<?php unset($__attributesOriginal6bfd0631c6b8a47111403266db046f63); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal6bfd0631c6b8a47111403266db046f63)): ?>
<?php $component = $__componentOriginal6bfd0631c6b8a47111403266db046f63; ?>
<?php unset($__componentOriginal6bfd0631c6b8a47111403266db046f63); ?>
<?php endif; ?>
            </section>
        </div>
    </section>
</div>
<?php /**PATH C:\xampp\htdocs\laravel\dreamco\resources\views/livewire/componentes/publica/index-component.blade.php ENDPATH**/ ?>