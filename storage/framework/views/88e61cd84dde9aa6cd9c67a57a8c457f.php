<div>
    <header class="relative w-full mb-10 md:mb-20">
        <img class="aspect-video object-cover w-full h-[260px] md:h-[480px] rounded-bl-[90px] md:rounded-bl-[120px] lg:rounded-bl-[180px]"
            src="<?php echo e(asset($ciudad['ruta_imagen'])); ?>" alt="salón de una casa con una mesa y varias sillas">

        <div
            class="absolute inset-0 flex flex-col md:flex-row items-center justify-center md:justify-between gap-y-12 md:gap-8 mx-3 md:mx-16 lg:mx-20 overflow-hidden">
            <div class="flex flex-col items-start gap-y-2 animate-header-text">
                <h1 class="text-2xl md:text-6xl font-bold mb-2 md:my-4 text-white max-w-96"
                    style="text-shadow: 0 0 20px rgba(0, 0, 0, 0.9);">Habitaciones en <?php echo e($ciudad['nombre']); ?>

                </h1>
                <p class="text-sm md:text-xl font-medium text-white/80 w-full md:max-w-[620px]"
                    style="text-shadow: 0 0 20px rgba(0, 0, 0, 0.9);"><?php echo e($ciudad['descripcion']); ?></p>
            </div>
        </div>
    </header>

    <section class="flex flex-col items-center mx-3 md:mx-20 lg:mx-32 mb-20 lg:mb-48 mt-10 md:mt-32">
        <h2 class="text-xl md:text-4xl text-blue text-[#1ec1b1] text-center mt-12 mb-4 font-bold animate-fadeInUp">
            Colivings en <?php echo e($ciudad['nombre']); ?>

        </h2>
        <p class="text-sm md:text-2xl text-[#1ec1b1]/80 font-base mb-4 animate-fadeInUp">
            Descubre todos los espacios y experiencias unicas en nuestros colivings en <?php echo e($ciudad['nombre']); ?>

        </p>

        <div class="w-full grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 justify-items-center gap-4 my-4">
            <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $ciudad['habitaciones']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $habitacion): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div
                    class="w-full flex flex-col overflow-hidden min-h-80 max-w-72 sm:max-w-full rounded-tr-[60px] md:rounded-tr-[80px] lg:rounded-tr[100px] animate-fadeInOpacity">
                    <img src="<?php echo e(asset('img/ciudad/habitacion-1.avif')); ?>" loading="lazy"
                        class="w-full h-full object-cover object-center" alt="<?php echo e($habitacion['nombre']); ?>">

                    <div class="px-4 pt-2 pb-6 bg-white text-[#1ec1b1]">
                        <h3 class="text-lg font-semibold sm:text-xl"><?php echo e($habitacion['nombre']); ?></h3>
                        <p class="text-xs sm:text-sm mb-4"><?php echo e($habitacion['descripcion']); ?></p>

                        <a class="btn-sm text-xs sm:text-sm text-white py-2 px-3 rounded-md bg-[#1ec1b1] mt-auto transition hover:brightness-110"
                            href="<?php echo e(route($habitacion['ruta_redireccion'], ['id' => $habitacion['id']])); ?>">Ver mas</a>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
        </div>
    </section>

    <section class="flex flex-col items-center mb-20 lg:mb-32 w-full">
        <h2 class="text-xl md:text-4xl text-[#1ec1b1] text-center mt-12 mb-8 font-bold animate-fadeInScale">
            Actividades de la comunidad de colivings en <?php echo e($ciudad['nombre']); ?>

        </h2>
        <div class="relative flex flex-col-reverse md:flex-row items-center gap-8 px-6 lg:px-32 w-full h-screen">
            <div class="absolute inset-0 bg-cover bg-center flex flex-col rounded-tr-[90px] md:rounded-tr-[120px] lg:rounded-tr-[180px]"
                style="background-image: url('<?php echo e(asset('img/ciudad/actividades/actividad-1.jpg')); ?>');">
    
                <div class="w-full absolute -bottom-24 md:mt-auto md:bottom-0 animate-fadeInUp">
                    <h2 class="px-3 md:px-20 lg:px-32 text-4xl -mb-2 md:text-8xl font-bold text-[#1ec1b1]">
                        Titulo de actividad
                    </h2>
    
                    <div
                        class="w-full flex flex-col md:flex-row items-center justify-between gap-12 px-6 md:px-20 lg:px-32 pt-12 pb-24 bg-white rounded-tr-[90px] md:rounded-tr-[120px] lg:rounded-tr-[180px]">
                        <div class="animate-fadeInDown">
                            <p class="text-sm md:text-lg text-[#1ec1b1]/80 font-base mb-4">Lorem ipsum dolor sit amet consectetur adipisicing elit. Exercitationem cupiditate ea praesentium soluta! Illo est esse necessitatibus aliquam! Velit earum officiis blanditiis quaerat facere.</p>
                            <p class="text-sm md:text-lg text-[#1ec1b1]/80 font-base">Lorem ipsum dolor sit amet
                                consectetur adipisicing elit. Atque molestias voluptatibus animi ea eaque!</p>
                        </div>
    
                        <div class="flex items-center gap-x-2 max-w-[400px] animate-fadeInUp">
                            <img src="<?php echo e(asset('img/ciudad/actividades/actividad-2.webp')); ?>" alt=""
                                class="aspect-square overflow-hidden w-full max-w-[50%]">
    
                            <img src="<?php echo e(asset('img/ciudad/actividades/actividad-3.avif')); ?>" alt=""
                                class="aspect-square overflow-hidden w-full max-w-[50%]">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="relative flex flex-col-reverse mt-24 md:mt-0 md:flex-row items-center gap-8 bg-white px-6 lg:px-32 w-full h-screen">
            <div class="absolute inset-0 bg-cover bg-center flex flex-col rounded-tl-[90px] md:rounded-tl-[120px] lg:rounded-tl-[180px]"
                style="background-image: url('<?php echo e(asset('img/ciudad/actividades/actividad-3.avif')); ?>');">
    
                <div class="w-full absolute -bottom-24 md:mt-auto md:bottom-0 animate-fadeInUp">
                    <h2 class="px-3 md:px-20 lg:px-32 text-4xl -mb-2 md:text-8xl font-bold text-white text-right">
                        Titulo de actividad
                    </h2>
    
                    <div
                        class="w-full flex flex-col md:flex-row items-center justify-between gap-12 px-6 md:px-20 lg:px-32 py-12 pb-24 bg-[#1ec1b1] rounded-tl-[90px] md:rounded-tl-[120px] lg:rounded-tl-[180px]">
                        
                        <div class="flex items-center gap-x-2 max-w-[400px] animate-fadeInUp">
                            <img src="<?php echo e(asset('img/ciudad/actividades/actividad-2.webp')); ?>" alt=""
                                class="aspect-square overflow-hidden w-full max-w-[50%]">
    
                            <img src="<?php echo e(asset('img/ciudad/actividades/actividad-1.jpg')); ?>" alt=""
                                class="aspect-square overflow-hidden w-full max-w-[50%]">
                        </div>

                        <div class="animate-fadeInDown">
                            <p class="text-sm md:text-lg text-white/80 font-base mb-4">Lorem ipsum dolor sit amet consectetur adipisicing elit. Exercitationem cupiditate ea praesentium soluta! Illo est esse necessitatibus aliquam! Velit earum officiis blanditiis quaerat facere.</p>
                            <p class="text-sm md:text-lg text-white/80 font-base">Lorem ipsum dolor sit amet
                                consectetur adipisicing elit. Atque molestias voluptatibus animi ea eaque!</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section
        class="flex flex-col items-center px-3 mt-40 md:mt-0 md:px-20 lg:px-32 pb-20 lg:pb-32 bg-white rounded-tr-[90px] md:rounded-tr-[120px] lg:rounded-tr-[180px]">
        <h2 class="text-xl md:text-4xl text-[#1ec1b1] text-center mt-12 mb-8 font-bold animate-fadeInScale">
            Valoraciones de estos colivings
        </h2>

        <!--Grid de testimonios-->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-12 lg:gap-x-4 lg:gap-y-10 justify-items-center">
            <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $resenas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $resena): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div
                    class="flex items-center flex-col gap-y-4 p-8 bg-[#1ec1b1] w-[90%] max-w-80 min-h-80 rounded-tl-[40px] md:rounded-tl-[60px] lg:rounded-tl-[90px] rounded-br-[40px] md:rounded-br-[60px] lg:rounded-br-[80px] animate-fadeInOpacity">
                    <header class="flex items-start self-start gap-x-8 mb-2">
                        <img src="<?php echo e($resena['autor']['avatar']); ?>" class="w-12 h-12 rounded-full object-cover" />
                        <h3 class="text-white font-bold text-xl md:text-2xl"><?php echo e($resena['autor']['nombre']); ?></h3>
                    </header>
                    <p class="text-white text-sm md:text-base font-normal"><?php echo e($resena['descripcion']); ?></p>

                    <div class="flex items-center justify-between mt-auto w-full">
                        <span class="self-start text-white/90"><?php echo e($resena['estrellas']); ?> ⭐</span>
                        <span class="self-end text-white/90"><?php echo e($resena['fecha']); ?></span>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
        </div>
    </section>
</div>
<?php /**PATH C:\xampp\htdocs\laravel\dreamco\resources\views/livewire/componentes/publica/ciudad-component.blade.php ENDPATH**/ ?>