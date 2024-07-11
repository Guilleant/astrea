<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo e(isset($title) ? $title . ' - ' . config('app.name') : config('app.name')); ?></title>
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    
    <link rel="stylesheet" href="https://unpkg.com/easymde/dist/easymde.min.css">
    <script src="https://unpkg.com/easymde/dist/easymde.min.js"></script>

    
    <script src="https://cdn.tiny.cloud/1/hpvyxk6z0j9660ho971v45jg1x9l6zlre26ixpo12uxh2xkq/tinymce/6/tinymce.min.js"
        referrerpolicy="origin"></script>

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>

<body class="flex items-center justify-center min-h-screen bg-gray-100">
    <div class="container mx-auto p-4">
        <div class="text-center">
            <h1 class="text-9xl font-bold">404</h1>
            <h2 class="text-2xl font-semibold mt-4">Página No Encontrada</h2>
            <p class="mt-2">Lo sentimos, pero la página que estás buscando no existe.</p>
            <a href="<?php echo e(url('/')); ?>" class="btn btn-primary mt-4">Regresar al Inicio</a>
        </div>
    </div>
</body>

</html>
<?php /**PATH C:\xampp\htdocs\laravel\dreamco\resources\views/errors/404.blade.php ENDPATH**/ ?>