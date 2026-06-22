@extends('layouts.app')

@section('title', 'Вход')

@section('content')
    <div class="mx-auto max-w-md">
        <x-page-header title="Вход" subtitle="Войдите в систему управления библиотекой" />

        <x-card class="p-6 sm:p-8">
            {{-- auth.js перехватывает submit и шлёт POST /api/login --}}
            <form id="login-form" data-redirect="{{ route('dashboard') }}" class="space-y-4" novalidate>
                <div data-form-alert></div>

                <x-field name="email" type="email" label="E-mail" required autocomplete="email" placeholder="admin@library.com" />
                <x-field name="password" type="password" label="Пароль" required autocomplete="current-password" />

                <x-button type="submit" class="w-full" icon="login">Войти</x-button>
            </form>

            <div class="mt-6 rounded-xl bg-surface-container px-4 py-3 text-xs text-on-surface-variant">
                <p class="flex items-center gap-1.5 font-medium text-on-surface">
                    <span class="material-icons text-primary" style="font-size:16px">info</span> Демо-доступ библиотекаря
                </p>
                <p class="mt-1">E-mail: <code class="rounded bg-surface px-1 py-0.5">admin@library.com</code></p>
                <p>Пароль: <code class="rounded bg-surface px-1 py-0.5">password</code></p>
            </div>

            <p class="mt-4 text-center text-sm text-on-surface-variant">
                Нет аккаунта?
                <a href="{{ route('register') }}" class="font-medium text-primary hover:underline">Зарегистрироваться</a>
            </p>
        </x-card>
    </div>
@endsection
