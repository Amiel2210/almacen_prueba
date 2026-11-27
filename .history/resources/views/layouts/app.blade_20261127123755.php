<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Sistema de Almacén</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-[#FAFAFA] text-gray-800">
    <header class="bg-[#D81B60] text-white shadow-md mb-6">
        <div class="max-w-7xl mx-auto px-4 py-3 flex justify-between items-center">
            <span class="font-bold tracking-wide">Sistema de Almacén</span>

            @auth
                <div class="flex items-center space-x-6 text-sm">
                    <nav class="space-x-4 font-medium">
                        <a href="{{ route('productos.index') }}" class="hover:underline">Productos</a>
                        <a href="{{ route('movimientos.index') }}" class="hover:underline">Movimientos</a>
                    </nav>

                    <div class="flex items-center space-x-3 border-l border-pink-300/50 pl-4">
                        <span class="font-semibold">{{ auth()->user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="px-3 py-1 bg-[#880E4F] hover:bg-pink-950 text-white rounded text-xs font-semibold transition cursor-pointer">
                                Salir
                            </button>
                        </form>
                    </div>
                </div>
            @endauth
        </div>
    </header>

    <div class="container mx-auto px-4">
        {{ $slot }}
    </div>
</body>
</html>ph
