<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <a href="{{ route('posts.index') }}" class="p-2 rounded-xl bg-gray-100 text-gray-600 hover:bg-gray-200 transition" title="Volver al listado">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </a>
                <div>
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full {{ $post->language === 'en' ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                            {{ $post->language === 'en' ? '🇬🇧 Inglés' : '🇪🇸 Español' }}
                        </span>
                       <span class="text-xs text-gray-500">Por <strong>{{ $post->user?->name ?? 'Usuario eliminado' }}</strong> · {{ $post->created_at->diffForHumans() }}</span>
                    </div>
                    <h2 class="font-bold text-xl text-gray-900 mt-1">
                        {{ $post->title }}
                    </h2>
                </div>
            </div>

            <!-- Botón Eliminar Texto en la cabecera -->
            @if(auth()->id() === $post->user_id)
                <button type="button"
                    onclick="window.dispatchEvent(new CustomEvent('open-delete-modal'))"
                    class="inline-flex items-center gap-1.5 px-4 py-2 bg-red-50 text-red-700 border border-red-200 text-xs font-semibold rounded-xl hover:bg-red-600 hover:text-white transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                    Eliminar texto
                </button>
            @endif
        </div>
    </x-slot>

    <div class="py-8 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8"
         x-data="{ showDeleteModal: false }"
         @open-delete-modal.window="showDeleteModal = true">

        @if(session('success'))
            <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl flex items-center gap-3 text-sm font-medium">
                <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ session('success') }}
            </div>
        @endif

        <!-- Tarjeta Principal del Texto -->
        <div class="p-6 sm:p-8 bg-white shadow-sm rounded-2xl border border-gray-200" x-data="{ view: '{{ $post->corrections->isNotEmpty() ? 'tracked' : 'original' }}', copied: false }">
            @if($post->corrections->isNotEmpty())
                <div class="flex flex-wrap items-center justify-between gap-3 mb-5 pb-4 border-b border-gray-100">
                    <div class="flex flex-wrap gap-2">
                        <button type="button" @click="view = 'tracked'"
                            :class="view === 'tracked' ? 'bg-indigo-600 text-white shadow-sm' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition">
                            ✨ Ver cambios sobre el texto
                        </button>
                        <button type="button" @click="view = 'clean'"
                            :class="view === 'clean' ? 'bg-indigo-600 text-white shadow-sm' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition">
                            📄 Texto final limpio
                        </button>
                        <button type="button" @click="view = 'original'"
                            :class="view === 'original' ? 'bg-indigo-600 text-white shadow-sm' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold transition">
                            📝 Original sin corregir
                        </button>
                    </div>

                    <div x-show="view === 'tracked'" class="flex items-center gap-3 text-xs text-gray-500">
                        <span class="inline-flex items-center gap-1"><span class="px-1.5 py-0.5 bg-red-100 text-red-700 line-through rounded">rojo</span> = eliminar</span>
                        <span class="inline-flex items-center gap-1"><span class="px-1.5 py-0.5 bg-green-100 text-green-700 font-semibold rounded">verde</span> = añadir</span>
                    </div>
                </div>
            @endif

            @php $latestCorrection = $post->corrections->first(); @endphp

            @if($latestCorrection)
                <!-- Vista 1: Cambios superpuestos en el texto -->
                <div x-show="view === 'tracked'" class="diff-container text-gray-800 text-base leading-relaxed">
                    {!! $latestCorrection->diff_html !!}
                </div>

                <!-- Vista 2: Resultado final limpio -->
                <div x-show="view === 'clean'" style="display: none;">
                    <div class="text-gray-800 text-base whitespace-pre-line leading-relaxed bg-emerald-50/40 p-4 rounded-xl border border-emerald-100">{{ $latestCorrection->corrected_content }}</div>
                    <div class="mt-4 flex justify-end">
                        <button type="button"
                            @click="navigator.clipboard.writeText(@js($latestCorrection->corrected_content)); copied = true; setTimeout(() => copied = false, 2000)"
                            class="inline-flex items-center gap-2 px-4 py-2 text-xs font-semibold bg-gray-900 hover:bg-gray-800 text-white rounded-xl transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                            <span x-show="!copied">Copiar texto corregido</span>
                            <span x-show="copied" class="text-emerald-300">¡Copiado al portapapeles!</span>
                        </button>
                    </div>
                </div>
            @endif

            <!-- Vista 3: Original intacto -->
            <div x-show="view === 'original'" @if($latestCorrection) style="display: none;" @endif class="text-gray-800 text-base whitespace-pre-line leading-relaxed">
                {{ $post->content }}
            </div>
        </div>

        <!-- Formulario para Corregir (si no eres el autor) -->
        @if(auth()->id() !== $post->user_id)
            <div class="p-6 sm:p-8 bg-indigo-50/60 rounded-2xl border border-indigo-200" x-data="{ originalText: @js($post->content) }">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-lg font-bold text-indigo-950 flex items-center gap-2">
                        ✏️ Ayuda corrigiendo este texto
                    </h3>
                    <button type="button" @click="$refs.editor.value = originalText" class="text-xs font-medium text-indigo-600 hover:underline">
                        Restaurar texto original
                    </button>
                </div>
                <p class="text-xs text-indigo-800/80 mb-4">
                    Escribe directamente sobre el cuadro de abajo cambiando las palabras incorrectas. Nosotros resaltaremos tus cambios automáticamente.
                </p>

                <form action="{{ route('corrections.store', $post) }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <textarea x-ref="editor" name="corrected_content" rows="6" required
                            class="w-full rounded-xl border-indigo-200 bg-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500 leading-relaxed">{{ old('corrected_content', $post->content) }}</textarea>
                        @error('corrected_content') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-indigo-950 mb-1">
                            Explicación o consejo (opcional):
                        </label>
                        <textarea name="general_comment" rows="2" placeholder="Ej: En inglés suena más natural decir 'at night' en lugar de 'in the night'..."
                            class="w-full rounded-xl border-indigo-200 bg-white shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">{{ old('general_comment') }}</textarea>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-xl shadow-sm hover:bg-indigo-700 transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                            Enviar corrección
                        </button>
                    </div>
                </form>
            </div>
        @endif

        <!-- Historial Detallado de Todas las Correcciones -->
        <div class="space-y-4">
            <h3 class="text-lg font-bold text-gray-900">
                Historial de correcciones ({{ $post->corrections->count() }})
            </h3>

            @forelse($post->corrections as $correction)
                <div class="p-6 bg-white shadow-sm rounded-2xl border border-gray-200">
                    <div class="flex items-center gap-2 text-xs text-gray-500 mb-4">
                        <div class="w-6 h-6 rounded-full {{ $correction->user ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-200 text-gray-500' }} font-bold flex items-center justify-center uppercase">
                            {{ $correction->user ? substr($correction->user->name, 0, 1) : '?' }}
                        </div>
                        <span>Corregido por <strong>{{ $correction->user?->name ?? 'Usuario eliminado' }}</strong> · {{ $correction->created_at->diffForHumans() }}</span>
                    </div>

                    <div class="p-4 bg-gray-50 rounded-xl border border-gray-200 diff-container">
                        {!! $correction->diff_html !!}
                    </div>

                    @if($correction->general_comment)
                        <div class="mt-4 p-3.5 bg-blue-50/70 border border-blue-100 text-blue-900 rounded-xl text-sm flex gap-2.5">
                            <span class="shrink-0">💡</span>
                            <div><strong>Nota del corrector:</strong> {{ $correction->general_comment }}</div>
                        </div>
                    @endif
                </div>
            @empty
                <div class="p-8 bg-white rounded-2xl border border-dashed border-gray-300 text-center text-sm text-gray-500">
                    Nadie ha corregido este texto todavía. ¡Comparte el enlace o espera a que un compañero lo revise!
                </div>
            @endforelse
        </div>

        <!-- VENTANA EMERGENTE (MODAL) DE AVISO PARA ELIMINAR -->
        @if(auth()->id() === $post->user_id)
            <template x-teleport="body">
                <div x-show="showDeleteModal"
                    @keydown.escape.window="showDeleteModal = false"
                    style="display: none;"
                    class="fixed inset-0 z-50 overflow-y-auto"
                    aria-labelledby="modal-title" role="dialog" aria-modal="true">

                    <!-- Fondo oscuro difuminado -->
                    <div x-show="showDeleteModal"
                        x-transition:enter="ease-out duration-200"
                        x-transition:enter-start="opacity-0"
                        x-transition:enter-end="opacity-100"
                        x-transition:leave="ease-in duration-150"
                        x-transition:leave-start="opacity-100"
                        x-transition:leave-end="opacity-0"
                        @click="showDeleteModal = false"
                        class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity"></div>

                    <!-- Caja central del aviso -->
                    <div class="flex min-h-full items-center justify-center p-4 text-center">
                        <div x-show="showDeleteModal"
                            x-transition:enter="ease-out duration-200"
                            x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                            x-transition:leave="ease-in duration-150"
                            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                            x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                            class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl border border-gray-100 transition-all sm:my-8 sm:w-full sm:max-w-md p-6">

                            <div class="flex items-start gap-4">
                                <div class="mx-auto flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-red-100 text-red-600">
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                                    </svg>
                                </div>

                                <div class="mt-0.5">
                                    <h3 class="text-lg font-bold text-gray-900" id="modal-title">
                                        ¿Eliminar este texto?
                                    </h3>
                                    <p class="mt-2 text-sm text-gray-500 leading-relaxed">
                                        Estás a punto de borrar <strong class="text-gray-700">"{{ $post->title }}"</strong> junto con todas sus correcciones ({{ $post->corrections->count() }}). Esta acción no se puede deshacer.
                                    </p>
                                </div>
                            </div>

                            <div class="mt-6 flex flex-col-reverse sm:flex-row sm:justify-end gap-2.5">
                                <button type="button"
                                    @click="showDeleteModal = false"
                                    class="w-full sm:w-auto inline-flex justify-center items-center px-4 py-2.5 rounded-xl border border-gray-300 bg-white text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">
                                    Cancelar
                                </button>

                                <form action="{{ route('posts.destroy', $post) }}" method="POST" class="w-full sm:w-auto">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="w-full inline-flex justify-center items-center gap-1.5 px-4 py-2.5 rounded-xl bg-red-600 text-sm font-semibold text-white shadow-sm hover:bg-red-700 transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        Sí, eliminar texto
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
        @endif
    </div>
</x-app-layout>