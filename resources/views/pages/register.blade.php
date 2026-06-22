@extends('layouts.app')

@section('title', 'Регистрация читателя')

@section('content')
    <div class="mx-auto max-w-md">
        <x-page-header title="Регистрация читателя" subtitle="Создайте учётную запись читателя библиотеки" />

        <x-card class="p-6 sm:p-8">
            {{-- auth.js перехватывает submit и шлёт POST /api/register --}}
            <form id="register-form" data-redirect="{{ route('dashboard') }}" class="space-y-4" novalidate>
                <div data-form-alert></div>

                <x-field name="name" label="Имя" required autocomplete="name" placeholder="Иван Иванов" />
                <x-field name="email" type="email" label="E-mail" required autocomplete="email" placeholder="ivan@mail.ru" />
                <x-field name="password" type="password" label="Пароль" required
                         autocomplete="new-password" minlength="8" help="Минимум 8 символов" />
                <x-field name="password_confirmation" type="password" label="Повторите пароль" required
                         autocomplete="new-password" />

                <x-button type="submit" class="w-full" icon="person_add">Зарегистрироваться</x-button>
            </form>

            <p class="mt-6 text-center text-sm text-on-surface-variant">
                Уже есть аккаунт?
                <a href="{{ route('login') }}" class="font-medium text-primary hover:underline">Войти</a>
            </p>
        </x-card>
    </div>
@endsection
