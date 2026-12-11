#!/usr/bin/env bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan migrate --force

# Crear usuario administrador inicial si no existe
php artisan tinker --execute="\App\Models\User::firstOrCreate(['email' => env('ADMIN_EMAIL', 'admin@linguacheck.com')], ['name' => env('ADMIN_NAME', 'Administrador'), 'password' => bcrypt(env('ADMIN_PASSWORD', 'Cambiar1234!'))]);"

apache2-foreground