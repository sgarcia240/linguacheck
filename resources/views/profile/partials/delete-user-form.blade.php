<section x-data="{ confirmingUserDeletion: {{ $errors->userDeletion->isNotEmpty() ? 'true' : 'false' }} }">
    <header class="flex items-start gap-3 pb-4 border-b border-red-100">
        <div class="w-10 h-10 rounded-xl bg-red-50 text-red-600 flex items-center justify-center shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        </div>
        <div>
            <h2 class="text-lg font-bold text-gray-900">
                Eliminar cuenta
            </h2>
            <p class="mt-0.5 text-xs text-gray-500 leading-relaxed">
                Una vez que elimines tu cuenta, todos tus textos, correcciones y datos se borrarán de forma permanente.
            </p>
        </div>
    </header>

    <div class="mt-5">
        <button type="button" @click="confirmingUserDeletion = true"
            class="inline-flex items-center gap-2 px-4 py-2.5 bg-red-50 text-red-700 border border-red-200 text-xs font-semibold rounded-xl hover:bg-red-600 hover:text-white transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
            Eliminar mi cuenta permanentemente
        </button>
    </div>

    <!-- Modal de confirmación -->
    <template x-teleport="body">
        <div x-show="confirmingUserDeletion"
            @keydown.escape.window="confirmingUserDeletion = false"
            style="display: none;"
            class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">

            <div x-show="confirmingUserDeletion"
                x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                @click="confirmingUserDeletion = false"
                class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity"></div>

            <div class="flex min-h-full items-center justify-center p-4 text-center">
                <div x-show="confirmingUserDeletion"
                    x-transition:enter="ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-4 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:scale-95"
                    class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl border border-gray-100 transition-all sm:my-8 sm:w-full sm:max-w-md p-6">

                    <form method="post" action="{{ route('profile.destroy') }}">
                        @csrf
                        @method('delete')

                        <div class="flex items-start gap-4">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-red-100 text-red-600">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                                </svg>
                            </div>

                            <div>
                                <h3 class="text-lg font-bold text-gray-900">
                                    ¿Seguro que quieres eliminar tu cuenta?
                                </h3>
                                <p class="mt-2 text-sm text-gray-500 leading-relaxed">
                                    Esta acción es irreversible. Introduce tu contraseña actual para confirmar que deseas borrar tu cuenta y todos tus textos.
                                </p>
                            </div>
                        </div>

                        <div class="mt-4">
                            <label for="delete_account_password" class="sr-only">Contraseña</label>
                            <input id="delete_account_password" name="password" type="password" placeholder="Introduce tu contraseña"
                                class="block w-full rounded-xl border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500 text-sm">
                            <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-1.5" />
                        </div>

                        <div class="mt-6 flex flex-col-reverse sm:flex-row sm:justify-end gap-2.5">
                            <button type="button" @click="confirmingUserDeletion = false"
                                class="w-full sm:w-auto inline-flex justify-center items-center px-4 py-2.5 rounded-xl border border-gray-300 bg-white text-sm font-semibold text-gray-700 hover:bg-gray-50 transition">
                                Cancelar
                            </button>

                            <button type="submit"
                                class="w-full sm:w-auto inline-flex justify-center items-center gap-1.5 px-4 py-2.5 rounded-xl bg-red-600 text-sm font-semibold text-white shadow-sm hover:bg-red-700 transition">
                                Sí, eliminar cuenta
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </template>
</section>