<div>

    <header class="relative w-full  lg:mb-20 flex flex-col items-center">

        <img class="aspect-video object-cover max-h-[480px] w-full sm:rounded-bl-[40px] md:rounded-bl-[90px] lg:rounded-bl-[180px]"
            src="<?php echo e(asset('storage/img/habitaciones/sala-colores.jpg')); ?>"
            alt="salón de una casa con una mesa y varias sillas">

        <div class="absolute inset-0 m-auto flex flex-col items-center justify-center">

            <div class="custom-select">

                <?php if (isset($component)) { $__componentOriginald64144c2287634503c73cd4803d6e578 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginald64144c2287634503c73cd4803d6e578 = $attributes; } ?>
<?php $component = Mary\View\Components\Select::resolve(['options' => $listaCiudades] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('select'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Mary\View\Components\Select::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['wire:model.live' => 'ciudad']); ?>

                     <?php $__env->slot('prepend', null, []); ?> 

                        <?php if (isset($component)) { $__componentOriginalce0070e6ae017cca68172d0230e44821 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce0070e6ae017cca68172d0230e44821 = $attributes; } ?>
<?php $component = Mary\View\Components\Icon::resolve(['name' => 'o-map-pin','label' => 'Busca tu habitación ideal'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Mary\View\Components\Icon::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => ' px-2 h-5 text-[#1ec1b1]']); ?>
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

                     <?php $__env->endSlot(); ?>

                 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginald64144c2287634503c73cd4803d6e578)): ?>
<?php $attributes = $__attributesOriginald64144c2287634503c73cd4803d6e578; ?>
<?php unset($__attributesOriginald64144c2287634503c73cd4803d6e578); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald64144c2287634503c73cd4803d6e578)): ?>
<?php $component = $__componentOriginald64144c2287634503c73cd4803d6e578; ?>
<?php unset($__componentOriginald64144c2287634503c73cd4803d6e578); ?>
<?php endif; ?>

            </div>

        </div>
    </header>


    <section class="flex flex-col items-center mx-3 md:mx-20 lg:mx-32 pb-20 lg:pb-32">
        <h2 class="text-xl md:text-4xl text-[#1ec1b1] text-center mb-4 font-bold animate-fadeInDown">
            Nuestros mejores espacios
        </h2>
        <p class="text-sm md:text-2xl text-[#1ec1b1]/70 font-base mb-8 animate-fadeInDown">
            Descubre nuestros colivings mejor valorados por nuestros clientes, rankeados usando sistema de
            valoración.
        </p>

     
        <!--[if BLOCK]><![endif]--><?php if($ciudadSeleccionada): ?>

            <div
                class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-12 lg:gap-x-4 lg:gap-y-16 justify-items-center">

                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $habitacionesPorCiudad; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ciudad): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                 
                    <a href="<?php echo e(route('habitacion', $ciudad['hashed_id'])); ?>"
                        class="relative w-[90%] max-w-80 overflow-hidden rounded-tl-[90px] md:rounded-tl-[120px] lg:rounded-tl-[180px] rounded-br-[90px] md:rounded-br-[120px] lg:rounded-br-[120px] animate-fadeInOpacity transition-transform hover:scale-105"
                        style="border-radius: 0 0 90px 0">
                        <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $ciudad['galerias']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $imagen): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $imagen = explode(',', $imagen);
                                $imagen = str_replace('public/', '', $imagen[0]);
                            ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
                        <img src="<?php echo e(asset('storage/' . $imagen)); ?>" class="min-h-80 rounded-md object-cover" />
                        <div class="flex px-2 w-full absolute top-2 gap-2 items-center justify-between ">
                            <h3 class="text-white text-base font-bold ">
                                <?php echo e($ciudad['ciudad']); ?>

                            </h3>
                            <div class="flex gap-2 items-center ">

                                <span class="  text-white font-bold text-xl lowercase ">
                                    <?php echo e($ciudad['likes']); ?>

                                </span>
                                <?php if (isset($component)) { $__componentOriginalce0070e6ae017cca68172d0230e44821 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalce0070e6ae017cca68172d0230e44821 = $attributes; } ?>
<?php $component = Mary\View\Components\Icon::resolve(['name' => 'o-heart'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Mary\View\Components\Icon::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'inline w-10 h-10 ','style' => 'color: red; fill:red;']); ?>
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

                        <span class="absolute bottom-0 p-4 bg-black bg-opacity-60 w-full">
                            <strong class="text-white text-base"><?php echo e($ciudad['descripcion']); ?> </strong>
                        </span>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
            </div>
        
   
  
        <?php else: ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-12 lg:gap-x-4 lg:gap-y-16 justify-items-center">
                <!--[if BLOCK]><![endif]--><?php $__currentLoopData = $habitacionesPorCiudad; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ciudad): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a wire:click="cuidadId('<?php echo e($ciudad['id']); ?>')"
                        class="relative w-[90%] max-w-80 overflow-hidden rounded-tl-[90px] md:rounded-tl-[120px] lg:rounded-tl-[180px] rounded-br-[90px] md:rounded-br-[120px] lg:rounded-br-[120px] animate-fadeInOpacity transition-transform hover:scale-105 cursor-pointer"
                        style="border-radius: 90px 0 90px 0">
                        <img src=" <?php echo e(asset('storage/' . str_replace('public/', '', $ciudad['imagen']))); ?>"
                            class="min-h-80 rounded-md object-cover  " />
                        <span class="absolute bottom-0 p-4 bg-black bg-opacity-60 w-full">
                            <strong class="text-white"> <?php echo e($ciudad['ciudad_nombre']); ?> </strong>
                        </span>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><!--[if ENDBLOCK]><![endif]-->
            </div>

        <?php endif; ?><!--[if ENDBLOCK]><![endif]-->

    </section>

</div>

<?php /**PATH C:\xampp\htdocs\laravel\dreamco\resources\views/livewire/componentes/publica/ciudades.blade.php ENDPATH**/ ?>