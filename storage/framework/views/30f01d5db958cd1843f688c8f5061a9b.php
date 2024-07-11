<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />

    <!-- Css para animaciones y transiciones -->
    <link rel="stylesheet" href="<?php echo e(asset('css/global.css')); ?>">

    <title><?php echo e(isset($title) ? $title . ' - ' . config('app.name') : config('app.name')); ?></title>

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>

</head>

<body class="antialiased bg-white/90">
    <header>
        <nav class="bg-white border-gray-200 fixed top-0 right-0 left-0 z-50">
            <div class="max-w-screen-xl flex flex-wrap items-center justify-between mx-auto p-3 md:px-14">
                <a href="<?php echo e(route('inicio')); ?>" class="flex items-center space-x-3 rtl:space-x-reverse">
                    <img src="<?php echo e(asset('img/logo-bluely.avif')); ?>" class="h-12" alt="Logo de Bluely" />
                </a>
                <button data-collapse-toggle="navbar-dropdown" type="button"
                    class="inline-flex items-center p-2 w-10 h-10 justify-center text-sm text-[#1ec1b1] rounded-lg md:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-[#1ec1b1]"
                    aria-controls="navbar-dropdown" aria-expanded="false">
                    <span class="sr-only">Open main menu</span>
                    <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                        viewBox="0 0 17 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M1 1h15M1 7h15M1 13h15" />
                    </svg>
                </button>
                <div class="hidden w-full md:block md:w-auto" id="navbar-dropdown">
                    <ul
                        class="flex flex-col font-medium p-4 md:p-0 mt-4 border border-gray-100 rounded-lg bg-gray-50 md:space-x-8 rtl:space-x-reverse md:flex-row md:mt-0 md:border-0 md:bg-white">
                        <li>
                            <a href="<?php echo e(route('nosotros')); ?>"
                                class="block py-2 px-3 text-[#1EC1B1] rounded hover:bg-gray-100 md:bg-transparent"
                                aria-current="page">Nosotros</a>
                        </li>
                        <li>
                            <a href="<?php echo e(asset('comunidad')); ?>"
                                class="block py-2 px-3 text-[#1EC1B1] rounded hover:bg-gray-100 md:bg-transparent">Comunidad</a>
                        </li>
                        <li>
                            <a href="<?php echo e(route('servicio')); ?>"
                                class="block py-2 px-3 text-[#1EC1B1] rounded hover:bg-gray-100 md:bg-transparent">Servicios</a>
                        </li>
                        <li>
                            <button id="dropdownNavbarLink" data-dropdown-toggle="dropdownNavbarSession"
                                class="flex items-center justify-between w-full py-2 px-3 text-[#1EC1B1] rounded hover:bg-gray-100 md:border-0 md:w-auto">Opciones
                                de sesión
                                <svg class="w-2.5 h-2.5 ms-2.5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                    fill="none" viewBox="0 0 10 6">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" d="m1 1 4 4 4-4" />
                                </svg>
                            </button>
                            <div id="dropdownNavbarSession"
                                class="z-10 hidden font-normal bg-white divide-y divide-gray-100 rounded-lg shadow w-44">
                                <?php if(!Auth::user()): ?>
                                    <ul class="py-2 text-sm text-[#1EC1B1]" aria-labelledby="dropdownLargeButton">
                                        
                                        <li>
                                            <a href="<?php echo e(route('register', ['space' => 'Externo', 'type' => 'Pautar'])); ?>"
                                                class="block px-4 py-2 hover:bg-gray-100">Registrarse para pautar</a>
                                        </li>
                                        <li>
                                            <a href="<?php echo e(route('login')); ?>"
                                                class="block px-4 py-2 hover:bg-gray-100">Iniciar
                                                sesión</a>
                                        </li>
                                    </ul>
                                <?php else: ?>
                                    <ul class="py-2 text-sm text-[#1EC1B1]" aria-labelledby="dropdownLargeButton">
                                        <li>
                                            <div class="flex">
                                                <div class="grow">
                                                    <?php echo e(Auth::user()->name); ?>

                                                </div>
                                                <div class="flex-none">
                                                    <?php if (isset($component)) { $__componentOriginal602b228a887fab12f0012a3179e5b533 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal602b228a887fab12f0012a3179e5b533 = $attributes; } ?>
<?php $component = Mary\View\Components\Button::resolve(['icon' => 'o-power','tooltipLeft' => 'logoff','noWireNavigate' => true,'link' => '/logout'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('button'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Mary\View\Components\Button::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'btn-circle btn-ghost btn-xs']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal602b228a887fab12f0012a3179e5b533)): ?>
<?php $attributes = $__attributesOriginal602b228a887fab12f0012a3179e5b533; ?>
<?php unset($__attributesOriginal602b228a887fab12f0012a3179e5b533); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal602b228a887fab12f0012a3179e5b533)): ?>
<?php $component = $__componentOriginal602b228a887fab12f0012a3179e5b533; ?>
<?php unset($__componentOriginal602b228a887fab12f0012a3179e5b533); ?>
<?php endif; ?>
                                                </div>
                                            </div>
                                        </li>
                                    </ul>
                                <?php endif; ?>
                            </div>
                        </li>
                        <li class="mt-2">
                            <?php if (isset($component)) { $__componentOriginal96fdff35e0ddfd31ddf96c499b591184 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal96fdff35e0ddfd31ddf96c499b591184 = $attributes; } ?>
<?php $component = Mary\View\Components\ThemeToggle::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('theme-toggle'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Mary\View\Components\ThemeToggle::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal96fdff35e0ddfd31ddf96c499b591184)): ?>
<?php $attributes = $__attributesOriginal96fdff35e0ddfd31ddf96c499b591184; ?>
<?php unset($__attributesOriginal96fdff35e0ddfd31ddf96c499b591184); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal96fdff35e0ddfd31ddf96c499b591184)): ?>
<?php $component = $__componentOriginal96fdff35e0ddfd31ddf96c499b591184; ?>
<?php unset($__componentOriginal96fdff35e0ddfd31ddf96c499b591184); ?>
<?php endif; ?>
                        </li>
                    </ul>

                </div>

            </div>
        </nav>
    </header>

    <main>

        <?php echo e($slot); ?>


    </main>

    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts(); ?>

</body>
<?php if (isset($component)) { $__componentOriginal2aca76be1376419dfd37220f36011753 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal2aca76be1376419dfd37220f36011753 = $attributes; } ?>
<?php $component = Mary\View\Components\Toast::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('toast'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Mary\View\Components\Toast::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal2aca76be1376419dfd37220f36011753)): ?>
<?php $attributes = $__attributesOriginal2aca76be1376419dfd37220f36011753; ?>
<?php unset($__attributesOriginal2aca76be1376419dfd37220f36011753); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal2aca76be1376419dfd37220f36011753)): ?>
<?php $component = $__componentOriginal2aca76be1376419dfd37220f36011753; ?>
<?php unset($__componentOriginal2aca76be1376419dfd37220f36011753); ?>
<?php endif; ?>

</html>
<?php /**PATH C:\xampp\htdocs\laravel\dreamco\resources\views/components/layouts/publica.blade.php ENDPATH**/ ?>