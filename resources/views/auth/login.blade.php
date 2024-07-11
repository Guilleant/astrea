<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($title) ? $title . ' - ' . config('app.name') : config('app.name') }}</title>
    <style>
        .background-image {
            background-image: url('{{ asset('img/Coliving.webp') }}');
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
    @vite(['resources/css/app.css', 'resources/js/app.js'])


</head>

<body class="bg-gray-900 h-screen flex items-center justify-center background-image">
    <div class="background-opacity"></div>
    <div class="p-6 max-w-sm mx-auto bg-white dark:bg-gray-800 rounded-xl shadow-lg space-y-4">
        <div class="flex items-center space-x-4">
            <img class="h-12 w-12" src="{{ asset('img/logo-bluely.avif') }}" alt="bluely">
            <h1 class="text-xl font-bold text-gray-800 dark:text-gray-300">Ingresar a tu cuenta</h1>
        </div>
        <form class="space-y-4" action="{{ route('login') }}" method="POST">
            @method('POST')
            @csrf
            <div>
                <label for="email" class="block text-sm font-medium text-gray-800 dark:text-gray-300">Correo
                    Electrónico</label>
                <input type="email" id="email" name="email"
                    class="mt-1 p-2 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"
                    placeholder="name@company.com">
            </div>
            <div>
                <label for="password"
                    class="block text-sm font-medium text-gray-800 dark:text-gray-300">Contraseña</label>
                <input type="password" id="password" name="password"
                    class="mt-1 p-2 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
            </div>
            {{-- <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <input id="remember-me" type="checkbox" class="h-4 w-4 text-indigo-600 border-gray-300 rounded">
                    <label for="remember-me" class="ml-2 block text-sm text-gray-800 dark:text-gray-300">Remember
                        me</label>
                </div>
                <div class="text-sm">
                    <a href="#" class="font-medium text-indigo-600 hover:text-indigo-500">Forgot password?</a>
                </div>
            </div> --}}
            <div>
                <button type="submit"
                    class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Ingresar con tu cuenta
                </button>
            </div>
        </form>
        <p class="mt-2 text-center text-sm text-gray-600">
            {{-- <a href="{{ route('register', ['space' => 'externo', 'type' => 'Arrendatario']) }}"
                class="font-medium text-indigo-600 hover:text-indigo-500">¿Quieres arrendar?</a> --}}
            <a href="{{ route('register', ['space' => 'externo', 'type' => 'Pautar']) }}"
                class="font-medium text-indigo-600 hover:text-indigo-500">¿Quieres pautar?</a>
        </p>
    </div>
    {{-- <script src="https://cdn.jsdelivr.net/npm/flowbite@1.5.4/dist/flowbite.min.js"></script> --}}
</body>

</html>
