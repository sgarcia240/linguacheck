<nav x-data="{ open: false }" class="bg-white border-b border-gray-200 sticky top-0 z-30">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <!-- Izquierda: Nombre de la App y Menú Principal -->
            <div class="flex items-center gap-8">
                <!-- Logo propio (sin logo de Laravel) -->
                <a href="{{ route('posts.index') }}" class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-indigo-600 text-white flex items-center justify-center font-bold text-lg shadow-sm">
                        ✍️
                    </div>
                    <span class="font-bold text-lg text-gray-900 tracking-tight">LinguaCheck</span>
                </a>

                <!-- Enlaces del Menú Superior (Escritorio) -->
                <div class="hidden sm:flex sm:items-center sm:gap-2">
                    <a href="{{ route('posts.index') }}"
                        class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-sm font-semibold transition {{ request()->routeIs('posts.index') && !request('mine') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                        Explorar textos
                    </a>

                    <a href="{{ route('posts.index', ['mine' => 1]) }}"
                        class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-sm font-semibold transition {{ request('mine') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        Mis textos
                    </a>
                    <!-- Nuevo botón en el menú superior -->
                     @if(auth()->user()->email === 'sgarcia240@gmail.com')
                    <a href="{{ route('users.index') }}"
                        class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-sm font-semibold transition {{ request()->routeIs('users.*') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        Usuarios
                    </a>
                    @endif
                    
                </div>
            </div>

            <!-- Derecha: Perfil y Cerrar Sesión -->
            <div class="hidden sm:flex sm:items-center">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-2 px-3 py-2 border border-gray-200 text-sm font-medium rounded-xl text-gray-700 bg-gray-50 hover:bg-gray-100 transition">
                            <span class="w-6 h-6 rounded-full bg-indigo-600 text-white text-xs font-bold flex items-center justify-center uppercase">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </span>
                            <span>{{ Auth::user()->name }}</span>
                            <svg class="fill-current h-4 w-4 text-gray-400" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            ⚙️ Mi perfil
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();"
                                    class="text-red-600">
                                🚪 Cerrar sesión
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Botón menú móvil -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="p-2 rounded-xl text-gray-500 hover:text-gray-700 hover:bg-gray-100">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Menú desplegable en móvil -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden border-t border-gray-100 bg-white px-4 pt-2 pb-4 space-y-1">
        <a href="{{ route('posts.index') }}" class="block px-3 py-2 rounded-xl text-base font-medium {{ request()->routeIs('posts.index') && !request('mine') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-700' }}">
            📚 Explorar textos
        </a>
        <a href="{{ route('posts.index', ['mine' => 1]) }}" class="block px-3 py-2 rounded-xl text-base font-medium {{ request('mine') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-700' }}">
            👤 Mis textos
        </a>
        @if(auth()->user()->email === 'sgarcia240@gmail.com')
       <a href="{{ route('users.index') }}" class="block px-3 py-2 rounded-xl text-base font-medium text-gray-700">➕ Crear usuario</a>
       @endif
        <div class="pt-3 mt-3 border-t border-gray-100">
            <a href="{{ route('profile.edit') }}" class="block px-3 py-2 text-sm text-gray-600">⚙️ Mi perfil</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left px-3 py-2 text-sm text-red-600">🚪 Cerrar sesión</button>
            </form>
        </div>
    </div>
</nav>