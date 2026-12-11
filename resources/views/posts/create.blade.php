<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('posts.index') }}" class="p-2 rounded-xl bg-gray-100 text-gray-600 hover:bg-gray-200 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <h2 class="font-bold text-xl text-gray-900 leading-tight">
                Escribir nuevo texto
            </h2>
        </div>
    </x-slot>

    <div class="py-8 max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="p-6 sm:p-8 bg-white shadow-sm rounded-2xl border border-gray-200">
            <form action="{{ route('posts.store') }}" method="POST" class="space-y-6" x-data="{ lang: '{{ old('language', 'en') }}' }">
                @csrf

                <!-- Selector visual de idioma con botones -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">1. ¿En qué idioma vas a escribir?</label>
                    <input type="hidden" name="language" :value="lang">
                    <div class="grid grid-cols-2 gap-3">
                        <button type="button" @click="lang = 'en'"
                            :class="lang === 'en' ? 'border-indigo-600 bg-indigo-50 text-indigo-800 ring-2 ring-indigo-600/20' : 'border-gray-200 bg-white text-gray-700 hover:bg-gray-50'"
                            class="flex items-center justify-center gap-2 p-3.5 rounded-xl border font-semibold text-sm transition">
                            <span class="text-lg">🇬🇧</span> Inglés (English)
                        </button>
                        <button type="button" @click="lang = 'es'"
                            :class="lang === 'es' ? 'border-indigo-600 bg-indigo-50 text-indigo-800 ring-2 ring-indigo-600/20' : 'border-gray-200 bg-white text-gray-700 hover:bg-gray-50'"
                            class="flex items-center justify-center gap-2 p-3.5 rounded-xl border font-semibold text-sm transition">
                            <span class="text-lg">🇪🇸</span> Español (Spanish)
                        </button>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">2. Ponle un título breve</label>
                    <input type="text" name="title" value="{{ old('title') }}" placeholder="Ej: Mi rutina diaria / My daily routine" required
                        class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    @error('title') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">3. Escribe tu texto aquí</label>
                    <textarea name="content" rows="8" placeholder="Escribe libremente. Otros usuarios te ayudarán a mejorar la gramática y naturalidad..." required
                        class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 leading-relaxed">{{ old('content') }}</textarea>
                    @error('content') <p class="text-red-600 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="pt-2 flex items-center justify-end gap-3 border-t border-gray-100">
                    <a href="{{ route('posts.index') }}" class="px-5 py-2.5 text-sm font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 rounded-xl transition">
                        Cancelar
                    </a>
                    <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-xl shadow-sm hover:bg-indigo-700 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Publicar texto
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>