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
    <div class="p-6 max-w-lg mx-auto bg-white dark:bg-gray-800 rounded-xl shadow-lg space-y-4">
        <div class="flex items-center space-x-4">
            <img class="h-12 w-12" src="{{ asset('img/logo-bluely.avif') }}" alt="bluely">
            <h1 class="text-xl font-bold text-gray-800 dark:text-gray-300">Registrar tu cuenta</h1>
        </div>

        {{-- <div class="card"> --}}
        {{-- <div class="card-body register-card-body"> --}}
        {{-- <p class="login-box-msg">Register a new membership</p> --}}

        <form method="post" action="{{ route('register') }}">
            @csrf
            @method('POST')

            @isset($space)
                <input type="hidden" name="space" value="{{ $space }}">
            @endisset
            @isset($type)
                <input type="hidden" name="type" value="{{ $type }}">
            @endisset


            <div>
                <label for="name" class="block text-sm font-medium text-gray-800 dark:text-gray-300"> Nombre</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}"
                    class="mt-1 p-2 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">

                @error('name')
                    <span class="error invalid-feedback">{{ $message }}</span>
                @enderror

            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-800 dark:text-gray-300"> Correo
                    Electrónico</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                    class="mt-1 p-2 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"
                    placeholder="name@company.com">
                @error('email')
                    <span class="error invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-800 dark:text-gray-300">
                    Contraseña</label>
                <input type="password" id="password" name="password"
                    class="mt-1 p-2 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                @error('password')
                    <span class="error invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-gray-800 dark:text-gray-300">
                    Repetir contraseña</label>
                <input type="password" id="password_confirmation" name="password_confirmation"
                    class="mt-1 p-2 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"
                    placeholder="Repetir contraseña">
                @error('password_confirmation')
                    <span class="error invalid-feedback">{{ $message }}</span>
                @enderror
            </div>

            <div class="row mt-4">
                {{-- <div class="col-8">
                    <div class="icheck-primary">
                        <input type="checkbox" id="agreeTerms" name="terms" value="agree">
                        <label for="agreeTerms">
                            I agree to the <a href="#">terms</a>
                        </label>
                    </div>
                </div> --}}
                <!-- /.col -->
                <div class="col-4">
                    <button type="submit" class="btn btn-primary btn-block">Register</button>
                </div>
                <!-- /.col -->
            </div>
        </form>

        <a href="{{ route('login') }}" class="text-center">Ya tengo una cuenta</a>
        {{-- </div> --}}
        <!-- /.form-box -->
        {{-- </div><!-- /.card --> --}}
    </div>
    {{-- <script src="https://cdn.jsdelivr.net/npm/flowbite@1.5.4/dist/flowbite.min.js"></script> --}}
</body>

</html>
