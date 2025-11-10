<!DOCTYPE html>
<html lang="en" class="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/flowbite@1.5.4/dist/flowbite.min.css" rel="stylesheet">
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
</head>

<body class="bg-gray-200 dark:bg-gray-900 h-screen flex items-center justify-center">
    <div class="background-image"></div>
    <div class="background-opacity"></div>
    <div
        class="p-6 w-full max-w-sm mx-auto bg-white dark:bg-gray-800 rounded-xl shadow-lg space-y-4 sm:max-w-md md:max-w-lg lg:max-w-xl xl:max-w-2xl">
        <div class="flex items-center space-x-4">
            <img class="h-12 w-12" src="https://flowbite.com/docs/images/logo.svg" alt="Flowbite logo">
            <h1 class="text-xl font-bold text-gray-900 dark:text-white">Sign in to your account</h1>
        </div>
        <form class="space-y-4" action="#">
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Your
                    email</label>
                <input type="email" id="email"
                    class="mt-1 p-2 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                    placeholder="name@company.com">
            </div>
            <div>
                <label for="password"
                    class="block text-sm font-medium text-gray-700 dark:text-gray-300">Password</label>
                <input type="password" id="password"
                    class="mt-1 p-2 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md dark:bg-gray-700 dark:border-gray-600 dark:text-white">
            </div>
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <input id="remember-me" type="checkbox"
                        class="h-4 w-4 text-indigo-600 border-gray-300 rounded dark:bg-gray-700 dark:border-gray-600 dark:text-indigo-500">
                    <label for="remember-me" class="ml-2 block text-sm text-gray-900 dark:text-gray-300">Remember
                        me</label>
                </div>
                <div class="text-sm">
                    <a href="#"
                        class="font-medium text-indigo-600 hover:text-indigo-500 dark:text-indigo-400">Forgot
                        password?</a>
                </div>
            </div>
            <div>
                <button type="submit"
                    class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-900">
                    Log in to your account
                </button>
            </div>
        </form>
        <p class="mt-2 text-center text-sm text-gray-600 dark:text-gray-400">
            <a href="#" class="font-medium text-indigo-600 hover:text-indigo-500 dark:text-indigo-400">Don't have
                an account?</a>
        </p>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/flowbite@1.5.4/dist/flowbite.min.js"></script>
</body>

</html>
