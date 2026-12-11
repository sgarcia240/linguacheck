<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
            <div>
                <h2 class="font-bold text-2xl text-gray-900 leading-tight">
                    {{ request('mine') ? 'Mis textos publicados' : 'Textos de la comunidad' }}
                </h2>
                <p class="text-sm text-gray-500 mt-0.5">
                    Haz clic sobre cualquier texto para leerlo completo, corregirlo o gestionar tus publicaciones.
                </p>
            </div>
            <a href="{{ route('posts.create') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-xl shadow-sm hover:bg-indigo-700 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Escribir nuevo texto
            </a>
        </div>
    </x-slot>

    <div class="py-8 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        @if(session('success'))
            <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl flex items-center gap-3 text-sm font-medium">
                <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ session('success') }}
            </div>
        @endif

        <!-- Guía rápida visual para usuarios noveles -->
        <div class="bg-gradient-to-r from-indigo-50 to-blue-50 border border-indigo-100 rounded-2xl p-4 sm:p-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div class="flex items-start gap-3">
                <span class="text-2xl">💡</span>
                <div class="text-sm text-indigo-950">
                    <p class="font-bold">¿Cómo funciona?</p>
                    <p class="text-indigo-800/80 mt-0.5">
                        1. Pulsa sobre cualquier tarjeta de abajo para <strong>entrar en el texto</strong>. &nbsp;·&nbsp;
                        2. Si es de otra persona, podrás <strong>corregirlo</strong>. &nbsp;·&nbsp;
                        3. Si es tuyo, podrás <strong>ver los cambios o eliminarlo</strong>.
                    </p>
                </div>
            </div>
        </div>

        <!-- Barra de filtros por idioma -->
        <div class="flex flex-wrap items-center justify-between gap-4 bg-white p-2 rounded-2xl border border-gray-200 shadow-sm">
            <div class="flex gap-1.5">
                <a href="{{ route('posts.index', request()->only('mine')) }}" class="px-4 py-2 rounded-xl text-sm font-medium transition {{ !request('lang') ? 'bg-indigo-600 text-white shadow-sm' : 'text-gray-600 hover:bg-gray-100' }}">
                    Todos los idiomas
                </a>
                <a href="{{ route('posts.index', array_merge(request()->only('mine'), ['lang' => 'en'])) }}" class="px-4 py-2 rounded-xl text-sm font-medium transition {{ request('lang') === 'en' ? 'bg-indigo-600 text-white shadow-sm' : 'text-gray-600 hover:bg-gray-100' }}">
                    🇬🇧 Inglés
                </a>
                <a href="{{ route('posts.index', array_merge(request()->only('mine'), ['lang' => 'es'])) }}" class="px-4 py-2 rounded-xl text-sm font-medium transition {{ request('lang') === 'es' ? 'bg-indigo-600 text-white shadow-sm' : 'text-gray-600 hover:bg-gray-100' }}">
                    🇪🇸 Español
                </a>
            </div>
            <span class="text-xs text-gray-400 px-3 hidden sm:inline">
                {{ $posts->total() }} {{ $posts->total() === 1 ? 'texto disponible' : 'textos disponibles' }}
            </span>
        </div>

        <!-- Lista de tarjetas 100% clicables -->
        <div class="grid gap-4">
            @forelse($posts as $post)
                <a href="{{ route('posts.show', $post) }}" class="block group bg-white p-6 rounded-2xl border border-gray-200 shadow-sm hover:shadow-md hover:border-indigo-400 hover:bg-indigo-50/10 transition duration-200 cursor-pointer">
                    <div class="flex flex-wrap justify-between items-center gap-3">
                        <div class="flex items-center gap-2.5">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-semibold rounded-full {{ $post->language === 'en' ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                                {{ $post->language === 'en' ? '🇬🇧 Inglés' : '🇪🇸 Español' }}
                            </span>

                            @if($post->corrections->count() > 0)
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-semibold rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    ✓ {{ $post->corrections->count() }} {{ $post->corrections->count() === 1 ? 'corrección' : 'correcciones' }}
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 text-xs font-medium rounded-full bg-gray-100 text-gray-600">
                                    Sin correcciones aún
                                </span>
                            @endif

                            @if(auth()->id() === $post->user_id)
                                <span class="px-2.5 py-1 text-xs font-semibold rounded-full bg-purple-50 text-purple-700 border border-purple-200">
                                    Tu texto
                                </span>
                            @endif
                        </div>

                        <span class="text-xs text-gray-400 group-hover:text-indigo-600 font-medium transition">
                            Pulsa para abrir →
                        </span>
                    </div>

                    <h3 class="mt-3 text-xl font-bold text-gray-900 group-hover:text-indigo-600 transition">
                        {{ $post->title }}
                    </h3>

                    <p class="mt-2 text-gray-600 text-sm line-clamp-2 leading-relaxed">
                        {{ $post->content }}
                    </p>

                    <div class="mt-5 pt-4 border-t border-gray-100 flex flex-wrap items-center justify-between gap-3">
                        <div class="flex items-center gap-2 text-xs text-gray-500">
                            <div class="w-6 h-6 rounded-full {{ $post->user ? 'bg-indigo-100 text-indigo-700' : 'bg-gray-200 text-gray-500' }} font-bold flex items-center justify-center uppercase">
                                {{ $post->user ? substr($post->user->name, 0, 1) : '?' }}
                            </div>
                            <span>Escrito por <strong>{{ $post->user?->name ?? 'Usuario eliminado' }}</strong> · {{ $post->created_at->diffForHumans() }}</span>
                        </div>

                        <!-- Botón visual que indica la acción dentro del post -->
                        <span class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold rounded-xl transition {{ auth()->id() === $post->user_id ? 'bg-gray-100 text-gray-700 group-hover:bg-gray-800 group-hover:text-white' : 'bg-indigo-600 text-white group-hover:bg-indigo-700 shadow-sm' }}">
                            @if(auth()->id() === $post->user_id)
                                👁️ Entrar para ver o eliminar
                            @else
                                ✏️ Entrar para corregir
                            @endif
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </span>
                    </div>
                </a>
            @empty
                <div class="p-12 bg-white rounded-2xl border border-dashed border-gray-300 text-center">
                    <p class="text-gray-500 font-medium">No hay textos para mostrar aquí.</p>
                    <a href="{{ route('posts.create') }}" class="mt-4 inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-xl hover:bg-indigo-700">
                        + Escribir mi primer texto
                    </a>
                </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $posts->withQueryString()->links() }}
        </div>
    </div>
</x-app-layout>