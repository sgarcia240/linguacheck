<x-app-layout>
    <div x-data="{ deleteUrl: '', deleteName: '', showDeleteModal: false }">
        <x-slot name="header">
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
                <div>
                    <h2 class="font-bold text-2xl text-gray-900 leading-tight">
                        Gestión de usuarios
                    </h2>
                    <p class="text-sm text-gray-500 mt-0.5">
                        Administra las cuentas con acceso a LinguaCheck.
                    </p>
                </div>
                <a href="{{ route('users.create') }}" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-indigo-600 text-white text-sm font-semibold rounded-xl shadow-sm hover:bg-indigo-700 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/></svg>
                    Crear nuevo usuario
                </a>
            </div>
        </x-slot>

        <div class="py-8 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if(session('success'))
                <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl flex items-center gap-3 text-sm font-medium">
                    <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="p-4 bg-red-50 border border-red-200 text-red-800 rounded-xl flex items-center gap-3 text-sm font-medium">
                    <svg class="w-5 h-5 text-red-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ session('error') }}
                </div>
            @endif

            <!-- Lista de Usuarios -->
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm divide-y divide-gray-100">
                @foreach($users as $user)
                    <div class="p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-gray-50/60 transition">
                        <div class="flex items-center gap-4">
                            <div class="w-11 h-11 rounded-full {{ $user->id === auth()->id() ? 'bg-indigo-600 text-white' : 'bg-indigo-100 text-indigo-700' }} font-bold text-base flex items-center justify-center uppercase shrink-0">
                                {{ substr($user->name, 0, 1) }}
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <h3 class="font-bold text-gray-900">{{ $user->name }}</h3>
                                    @if($user->id === auth()->id())
                                        <span class="px-2.5 py-0.5 text-xs font-semibold rounded-full bg-indigo-50 text-indigo-700 border border-indigo-200">
                                            Tú (Admin)
                                        </span>
                                    @endif
                                </div>
                                <p class="text-sm text-gray-500">{{ $user->email }}</p>
                                <div class="mt-1.5 flex items-center gap-3 text-xs text-gray-400">
                                    <span>📝 {{ $user->posts_count }} {{ $user->posts_count === 1 ? 'texto' : 'textos' }}</span>
                                    <span>·</span>
                                    <span>✏️ {{ $user->corrections_count }} {{ $user->corrections_count === 1 ? 'corrección' : 'correcciones' }}</span>
                                    <span>·</span>
                                    <span>Alta {{ $user->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Botón Eliminar (solo para otros usuarios) -->
                        <div class="flex justify-end">
                            @if($user->id !== auth()->id())
                                <button type="button"
                                    @click="deleteUrl = '{{ route('users.destroy', $user) }}'; deleteName = @js($user->name); showDeleteModal = true"
                                    class="inline-flex items-center gap-1.5 px-4 py-2 bg-red-50 text-red-700 border border-red-200 text-xs font-semibold rounded-xl hover:bg-red-600 hover:text-white transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    Eliminar usuario
                                </button>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <div>
                {{ $users->links() }}
            </div>
        </div>

        <!-- Ventana Emergente (Modal) de Confirmación -->
        <template x-teleport="body">
            <div x-show="showDeleteModal"
                @keydown.escape.window="showDeleteModal = false"
                style="display: none;"
                class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">

                <div x-show="showDeleteModal"
                    x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                    x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                    @click="showDeleteModal = false"
                    class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity"></div>

                <div class="flex min-h-full items-center justify-center p-4 text-center">
                    <div x-show="showDeleteModal"
                        x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-4 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                        x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:scale-95"
                        class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl border border-gray-100 transition-all sm:my-8 sm:w-full sm:max-w-md p-6">

                        <div class="flex items-start gap-4">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-red-100 text-red-600">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                                </svg>
                            </div>

                            <div>
                                <h3 class="text-lg font-bold text-gray-900">
                                    ¿Eliminar este usuario?
                                </h3>
                                <p class="mt-2 text-sm text-gray-500 leading-relaxed">
                                    Vas a eliminar la cuenta de <strong class="text-gray-800" x-text="deleteName"></strong>. Sus textos y correcciones se conservarán en la plataforma como <em>"Usuario eliminado"</em>. Esta acción no se puede deshacer.
                                </p>
                            </div>
                        </div>

                        <div class="mt-6 flex flex-col-reverse sm:flex-row sm:justify-end gap-2.5">
                            <button type="button" @click="showDeleteModal = false"
                                class="w-full sm:w-auto inline-flex justify-center items-center px-4 py-2.5 rounded-xl border border-gray-300 bg-white text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">
                                Cancelar
                            </button>

                            <form :action="deleteUrl" method="POST" class="w-full sm:w-auto">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="w-full inline-flex justify-center items-center gap-1.5 px-4 py-2.5 rounded-xl bg-red-600 text-sm font-semibold text-white shadow-sm hover:bg-red-700 transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    Sí, eliminar usuario
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </template>
    </div>
</x-app-layout>