<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('posts.index') }}" class="p-2 rounded-xl bg-gray-100 text-gray-600 hover:bg-gray-200 transition" title="Volver al inicio">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div>
                <h2 class="font-bold text-xl text-gray-900 leading-tight">
                    Configuración de mi perfil
                </h2>
                <p class="text-xs text-gray-500 mt-0.5">Gestiona tus datos personales, tu contraseña y la seguridad de tu cuenta.</p>
            </div>
        </div>
    </x-slot>

    <div class="py-8 max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <!-- Tarjeta 1: Información del Perfil -->
        <div class="p-6 sm:p-8 bg-white shadow-sm rounded-2xl border border-gray-200">
            @include('profile.partials.update-profile-information-form')
        </div>

        <!-- Tarjeta 2: Actualizar Contraseña -->
        <div class="p-6 sm:p-8 bg-white shadow-sm rounded-2xl border border-gray-200">
            @include('profile.partials.update-password-form')
        </div>

        <!-- Tarjeta 3: Zona de Peligro (Eliminar Cuenta) -->
        <div class="p-6 sm:p-8 bg-white shadow-sm rounded-2xl border border-red-200">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</x-app-layout>
