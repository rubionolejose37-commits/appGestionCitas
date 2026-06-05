<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>SANAR + - Registrarse</title>
        
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    </head>
    <body class="bg-gray-100 font-sans antialiased min-h-screen flex flex-col justify-between">

        <header class="w-full bg-white shadow-sm px-6 py-4 flex justify-between items-center">
            <div class="text-xl font-bold text-emerald-600 tracking-wider">SANAR +</div>
            <a href="/" class="text-sm font-semibold text-gray-700 hover:text-emerald-600 transition">Volver al inicio</a>
        </header>

        <main class="flex-1 flex flex-col items-center justify-center text-white px-6 py-12 bg-emerald-500" style="background-color: #55bfa3; border-radius: 0 0 60px 60px;">
            
            <div class="bg-white rounded-3xl shadow-2xl max-w-md w-full overflow-hidden text-gray-800 p-8">
                <h3 class="text-2xl font-bold text-center mb-2 text-emerald-600 tracking-wide">Crear Cuenta</h3>
                <p class="text-gray-500 text-center text-xs mb-6">Regístrate para obtener credenciales de acceso al sistema SANAR +.</p>
                
                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf
                    
                    <div>
                        <label for="name" class="block text-xs font-semibold uppercase tracking-wider mb-1 text-gray-600">Nombre Completo</label>
                        <input id="name" type="text" name="name" 
                               class="w-full p-3 rounded-xl bg-gray-50 border @error('name') border-red-500 focus:ring-red-400 @else border-gray-200 focus:ring-emerald-400 @enderror text-gray-800 shadow-sm focus:outline-none focus:ring-2 font-medium" 
                               required placeholder="Tu nombre" value="{{ old('name') }}" autocomplete="name" autofocus>
                        @error('name')
                            <span class="text-red-500 text-xs mt-1 block font-medium">⚠️ {{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-semibold uppercase tracking-wider mb-1 text-gray-600">Correo Electrónico</label>
                        <input id="email" type="email" name="email" 
                               class="w-full p-3 rounded-xl bg-gray-50 border @error('email') border-red-500 focus:ring-red-400 @else border-gray-200 focus:ring-emerald-400 @enderror text-gray-800 shadow-sm focus:outline-none focus:ring-2 font-medium" 
                               required placeholder="ejemplo@sanar.com" value="{{ old('email') }}" autocomplete="email">
                        @error('email')
                            <span class="text-red-500 text-xs mt-1 block font-medium">⚠️ {{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-semibold uppercase tracking-wider mb-1 text-gray-600">Contraseña</label>
                        <input id="password" type="password" name="password" 
                               class="w-full p-3 rounded-xl bg-gray-50 border @error('password') border-red-500 focus:ring-red-400 @else border-gray-200 focus:ring-emerald-400 @enderror text-gray-800 shadow-sm focus:outline-none focus:ring-2 font-medium" 
                               required placeholder="Mínimo 8 caracteres" autocomplete="new-password">
                        @error('password')
                            <span class="text-red-500 text-xs mt-1 block font-medium">⚠️ {{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div>
                        <label for="password-confirm" class="block text-xs font-semibold uppercase tracking-wider mb-1 text-gray-600">Confirmar Contraseña</label>
                        <input id="password-confirm" type="password" name="password_confirmation" 
                               class="w-full p-3 rounded-xl bg-gray-50 border border-gray-200 text-gray-800 shadow-sm focus:outline-none focus:ring-2 focus:ring-emerald-400 font-medium" 
                               required placeholder="Repite tu contraseña" autocomplete="new-password">
                    </div>

                    <button type="submit" class="w-full bg-emerald-500 text-white font-bold py-3 rounded-xl shadow-lg hover:bg-emerald-600 transform hover:-translate-y-0.5 transition duration-200 mt-4">
                        REGISTRARSE E INICIAR
                    </button>
                </form>
            </div>

        </main>

        <footer class="w-full text-center py-4 text-xs text-gray-400 bg-gray-50"></footer>
    </body>
</html>