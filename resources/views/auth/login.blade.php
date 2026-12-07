<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @vite('resources/css/app.css')
    <title>Login form</title>
</head>
<body>

<main class="bg-gray-50 max-w-md flex flex-col mx-auto mt-24 my-8 border border-gray-300 rounded p-4">
    <h1 class="text-xl">Macartedigitale.be</h1>
    <p>Connexion</p>
    <div class="bg-white w-full max-w-sm shrink-0 rounded-lg shadow-2xl">
        <div class="p-6">
            <form method="POST" action="{{ route('login') }}"
                  class="flex flex-col mx-auto mt-8 p-4 space-y-4 ">
                @csrf
                <div class="w-full flex flex-col space-y-2">
                    <label for="email" class="text-gray-500">Email:</label>
                    <input type="email" id="email" name="email"
                           class="border border-gray-200 focus:border-gray-700 p-2 rounded-md" required autofocus>
                </div>
                <div class="w-full flex flex-col space-y-2">
                    <label for="password" class="text-gray-500">Password:</label>
                    <input type="password" id="password" name="password"
                           class="border border-gray-200 focus:border-gray-700 p-2 rounded-md" required>
                </div>
                <div class="w-full flex flex-col space-y-2">
                    <button type="submit" class="bg-gray-700 text-gray-50 p-2 rounded-md">Login</button>
                </div>
            </form>
        </div>
    </div>
</main>
</body>
</html>
