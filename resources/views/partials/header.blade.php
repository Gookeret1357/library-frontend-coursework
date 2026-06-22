<header class="sticky top-0 z-40 bg-surface-container md-elevation-1">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between gap-4">

            {{-- Logo / brand --}}
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 shrink-0">
                <span class="grid h-10 w-10 place-items-center rounded-full bg-primary text-on-primary">
                    <span class="material-icons" style="font-size:22px">local_library</span>
                </span>
                <span class="text-lg font-medium tracking-tight text-on-surface">Библиотека</span>
            </a>

            {{-- Desktop navigation --}}
            <nav class="hidden md:flex items-center gap-1" aria-label="Основная навигация">
                <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" icon="dashboard">Главная</x-nav-link>
                <x-nav-link :href="route('catalog')" :active="request()->routeIs('catalog')" icon="menu_book">Каталог</x-nav-link>
                <x-nav-link :href="route('readers')" :active="request()->routeIs('readers')" icon="group">Читатели</x-nav-link>
                <x-nav-link :href="route('loans')" :active="request()->routeIs('loans')" icon="import_contacts">Выдачи</x-nav-link>
                <x-nav-link :href="route('reservations')" :active="request()->routeIs('reservations')" icon="bookmark">Брони</x-nav-link>
            </nav>

            {{-- Desktop auth actions (account.js swaps these when logged in) --}}
            <div id="auth-actions" class="hidden md:flex items-center gap-2">
                <x-button :href="route('login')" variant="text" size="sm" icon="login">Войти</x-button>
                <x-button :href="route('register')" size="sm" icon="person_add">Регистрация</x-button>
            </div>

            {{-- Mobile menu toggle --}}
            <button type="button"
                    id="mobile-menu-button"
                    class="md-ripple md-state md:hidden grid h-10 w-10 place-items-center rounded-full text-on-surface-variant"
                    aria-controls="mobile-menu"
                    aria-expanded="false"
                    aria-label="Открыть меню">
                <span class="material-icons">menu</span>
            </button>
        </div>
    </div>

    {{-- Mobile menu panel --}}
    <nav id="mobile-menu" class="md:hidden hidden border-t border-outline-variant bg-surface-container" aria-label="Мобильная навигация">
        <div class="space-y-1 px-4 py-3">
            <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" icon="dashboard" block>Главная</x-nav-link>
            <x-nav-link :href="route('catalog')" :active="request()->routeIs('catalog')" icon="menu_book" block>Каталог</x-nav-link>
            <x-nav-link :href="route('readers')" :active="request()->routeIs('readers')" icon="group" block>Читатели</x-nav-link>
            <x-nav-link :href="route('loans')" :active="request()->routeIs('loans')" icon="import_contacts" block>Выдачи</x-nav-link>
            <x-nav-link :href="route('reservations')" :active="request()->routeIs('reservations')" icon="bookmark" block>Брони</x-nav-link>
            <div class="flex gap-2 pt-2">
                <x-button :href="route('login')" variant="outlined" size="sm" class="flex-1">Войти</x-button>
                <x-button :href="route('register')" size="sm" class="flex-1">Регистрация</x-button>
            </div>
        </div>
    </nav>
</header>
