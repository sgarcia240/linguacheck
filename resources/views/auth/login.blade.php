<x-guest-layout>
    <div class="min-h-screen flex">
        <!-- Columna Izquierda: Panel Visual y Vista Previa (Visible en pantallas medianas y grandes) -->
        <div class="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-indigo-600 via-indigo-700 to-purple-800 text-white p-12 flex-col justify-between relative overflow-hidden">
            <!-- Círculos decorativos de fondo -->
            <div class="absolute -top-24 -left-24 w-96 h-96 bg-white/10 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-purple-400/20 rounded-full blur-3xl"></div>

            <!-- Marca superior -->
            <div class="relative z-10 flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-white/15 backdrop-blur-sm border border-white/20 flex items-center justify-center text-xl shadow-sm">
                    ✍️
                </div>
                <span class="font-extrabold text-2xl tracking-tight">LinguaCheck</span>
            </div>

            <!-- Mensaje central y tarjeta de demostración -->
            <div class="relative z-10 max-w-md space-y-6">
                <h1 class="text-4xl font-extrabold leading-tight">
                    Perfecciona tu escritura con correcciones reales.
                </h1>
                <p class="text-indigo-100 text-base leading-relaxed">
                    Comparte tus textos en inglés o español y recibe sugerencias claras línea por línea de otros miembros de la comunidad.
                </p>

                <!-- Tarjeta simulada de ejemplo visual -->
                <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl p-5 shadow-xl space-y-3">
                    <div class="flex items-center justify-between text-xs text-indigo-200">
                        <span class="font-semibold uppercase tracking-wider">Ejemplo de corrección</span>
                        <span class="px-2 py-0.5 rounded-full bg-emerald-400/20 text-emerald-200 border border-emerald-300/30">🇬🇧 Inglés</span>
                    </div>
                    <p class="text-sm leading-relaxed text-white">
                        "Yesterday I <span class="bg-red-500/40 text-red-100 line-through px-1.5 py-0.5 rounded">go</span> <span class="bg-emerald-500/40 text-emerald-100 font-semibold px-1.5 py-0.5 rounded">went</span> to the cinema and saw a <span class="bg-red-500/40 text-red-100 line-through px-1.5 py-0.5 rounded">film very good</span> <span class="bg-emerald-500/40 text-emerald-100 font-semibold px-1.5 py-0.5 rounded">great movie</span>."
                    </p>
                </div>
            </div>

            <!-- Pie de página -->
            <div class="relative z-10 text-xs text-indigo-200">
                Acceso privado · Comunidad de aprendizaje colaborativo
            </div>
        </div>

        <!-- Columna Derecha: Formulario de Acceso -->
        <div class="w-full lg:w-1/2 flex flex-col justify-center items-center p-6 sm:p-12 bg-gray-50/50">
            <div class="w-full max-w-md space-y-8">
                <!-- Logo visible solo en móvil/tablet -->
                <div class="lg:hidden flex items-center gap-2.5">
                    <div class="w-10 h-10 rounded-xl bg-indigo-600 text-white flex items-center justify-center text-xl shadow-sm">
                        ✍️
                    </div>
                    <span class="font-extrabold text-2xl text-gray-900 tracking-tight">LinguaCheck</span>
                </div>

                <!-- Encabezado -->
                <div>
                    <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">
                        Bienvenido de nuevo
                    </h2>
                    <p class="text-sm text-gray-500 mt-2">
                        Introduce tus credenciales para acceder a tu espacio de trabajo.
                    </p>
                </div>

                <!-- Estado de la sesión -->
                <x-auth-session-status class="mb-4" :status="session('status')" />

                <!-- Formulario -->
                <form method="POST" action="{{ route('login') }}" class="space-y-5" x-data="{ showPassword: false }">
                    @csrf

                    <!-- Correo electrónico con icono -->
                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Correo electrónico
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"/></svg>
                            </div>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                                placeholder="nombre@ejemplo.com"
                                class="pl-11 block w-full rounded-xl border-gray-300 bg-white py-3 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition">
                        </div>
                        <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
                    </div>

                    <!-- Contraseña con icono y botón mostrar/ocultar -->
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="password" class="block text-sm font-semibold text-gray-700">
                                Contraseña
                            </label>
                            @if (Route::has('password.request'))
                                <a class="text-xs font-semibold text-indigo-600 hover:text-indigo-800 transition" href="{{ route('password.request') }}">
                                    ¿Has olvidado tu contraseña?
                                </a>
                            @endif
                        </div>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            </div>
                            <input id="password" :type="showPassword ? 'text' : 'password'" name="password" required autocomplete="current-password"
                                placeholder="Introduce tu contraseña"
                                class="pl-11 pr-11 block w-full rounded-xl border-gray-300 bg-white py-3 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition">
                            <button type="button" @click="showPassword = !showPassword" title="Mostrar u ocultar contraseña"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-gray-600">
                                <svg x-show="!showPassword" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <svg x-show="showPassword" style="display: none;" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                            </button>
                        </div>
                        <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
                    </div>

                    <!-- Recordarme -->
                    <div class="flex items-center">
                        <label for="remember_me" class="inline-flex items-center cursor-pointer">
                            <input id="remember_me" type="checkbox" name="remember"
                                class="rounded-md border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                            <span class="ms-2 text-sm text-gray-600">Mantener mi sesión iniciada</span>
                        </label>
                    </div>

                    <!-- Botón principal -->
                    <div class="pt-2">
                        <button type="submit" class="w-full inline-flex justify-center items-center gap-2 px-6 py-3.5 bg-indigo-600 text-white text-sm font-bold rounded-xl shadow-md shadow-indigo-600/20 hover:bg-indigo-700 hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition">
                            Iniciar sesión
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </button>
                    </div>
                </form>

                <!-- Aviso discreto de acceso cerrado -->
                <div class="pt-6 border-t border-gray-200/80 text-center">
                    <p class="text-xs text-gray-400">
                        El registro público está desactivado. Si necesitas una cuenta, solicítala al administrador.
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>