<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo e(isset($title) ? $title . ' - ' . config('app.name') : config('app.name')); ?></title>
    <style>
        .background-image {
            background-image: url('<?php echo e(asset('img/Coliving.webp')); ?>');
            background-size: cover;
            background-position: center;
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
        }

        .background-opacity {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: -1;
        }
    </style>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>


</head>

<body class="bg-gray-900 h-screen flex items-center justify-center background-image">
    <div class="background-opacity"></div>
    <div class="p-6 max-w-sm mx-auto bg-white dark:bg-gray-800 rounded-xl shadow-lg space-y-4">
        <div class="flex items-center space-x-4">
            <img class="h-12 w-12" src="<?php echo e(asset('img/logo-bluely.avif')); ?>" alt="bluely">
            <h1 class="text-xl font-bold text-gray-800 dark:text-gray-300">Olvidaste la contraseña</h1>
        </div>

        <div class="mb-4 text-sm text-gray-600">
            Escribe tu correo electrónico y te enviaremos un link para ingresar tu nueva contraseña.
        </div>

        <?php if(session('status')): ?>
            <div class="mb-4 font-medium text-sm text-green-600">
                <?php echo e(session('status')); ?>

            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('password.email')); ?>">
            <?php echo csrf_field(); ?>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-800 dark:text-gray-300">Correo
                    Electrónico</label>
                <input type="email" id="email" name="email"
                    class="mt-1 p-2 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"
                    placeholder="name@company.com">
            </div>

            <div class="flex items-center justify-end mt-4">
                <button type="submit">
                    <?php echo e(__('Email Password Reset Link')); ?>

                </button>
            </div>
        </form>
    </div>
</body>

</html>
<?php /**PATH F:\xampp\htdocs\dreamco\resources\views/auth/forgot-password.blade.php ENDPATH**/ ?>