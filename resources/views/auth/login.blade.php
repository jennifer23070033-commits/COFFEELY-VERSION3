<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso Cafetería | Coffeely</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-stone-200 text-zinc-900 antialiased">
    <div class="min-h-screen flex justify-center">
        <div class="w-full max-w-4xl bg-[#FAF8F5] border-x-[14px] border-[#8B4513] shadow-2xl flex flex-col justify-between p-6 sm:p-10 relative overflow-hidden">

            <!-- Barra superior -->
            <div class="flex justify-between items-center border-b-2 border-zinc-300 pb-3">
                <a href="{{ route('home') }}" class="text-sm font-bold text-[#8B4513] hover:text-amber-600 flex items-center gap-1">
                    ← Volver a Inicio
                </a>
                <span class="text-xs font-bold uppercase tracking-wider text-zinc-500">Acceso Personal</span>
            </div>

            <!-- Formulario centrado -->
            <div class="max-w-md w-full mx-auto bg-white border-2 border-zinc-400 rounded-2xl p-8 shadow-md my-auto">
                <div class="text-center mb-6">
                    <h1 class="text-5xl font-black text-amber-500 lowercase mb-1">coffeely</h1>
                    <p class="text-sm font-semibold text-[#8B3A2B]">Portal de Cafetería · Control de Pedidos</p>
                </div>

                <form method="POST" action="{{ route('login') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="email" class="block text-sm font-bold text-zinc-800 mb-1">Usuario:</label>
                        <input id="email" type="text" name="email" value="{{ old('email') }}" required autofocus
                               placeholder="Ej. cafeteria"
                               class="w-full px-4 py-2 rounded-full border-2 border-zinc-500 bg-[#FAF8F5] focus:border-orange-500 focus:outline-none">
                        @error('email')
                            <p class="text-red-600 text-xs mt-1 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-bold text-zinc-800 mb-1">Contraseña:</label>
                        <input id="password" type="password" name="password" required
                               placeholder="••••••••"
                               class="w-full px-4 py-2 rounded-full border-2 border-zinc-500 bg-[#FAF8F5] focus:border-orange-500 focus:outline-none">
                        @error('password')
                            <p class="text-red-600 text-xs mt-1 font-semibold">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="pt-2">
                        <button type="submit"
                                class="w-full py-3 bg-amber-400 hover:bg-amber-500 text-zinc-900 font-extrabold rounded-full text-base shadow transition cursor-pointer">
                            Entrar a Pedidos
                        </button>
                    </div>
                </form>
            </div>

            <p class="text-center text-xs text-zinc-400">COFFEELY · Instituto Tecnológico Superior de Motul</p>
        </div>
    </div>
</body>
</html>
