<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Backoffice Blog</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-blue-900 min-h-screen flex flex-col items-center py-8">
    <div class="w-full max-w-5xl">
        <nav class="bg-blue-700 text-white p-4 rounded-t-2xl flex justify-between items-center">
            <h2 class="font-bold text-lg">Backoffice Blog</h2>
            <a href="/logout" class="bg-red-600 px-3 py-1 rounded hover:bg-red-700">Cerrar sesión</a>
        </nav>

        <div class="p-6 bg-gray-50 rounded-b-2xl shadow">
            @yield('content')
        </div>
    </div>
</body>
</html>
