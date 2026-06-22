<footer class="mt-auto bg-surface-container border-t border-outline-variant">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
            <div>
                <p class="flex items-center gap-2 font-medium text-on-surface">
                    <span class="material-icons text-primary" style="font-size:20px">local_library</span>
                    Система управления библиотекой
                </p>
                <p class="mt-1 text-sm text-on-surface-variant">
                    Курсовой проект — веб-интерфейс библиотечного фонда.
                </p>
            </div>

            <nav aria-label="Навигация в подвале" class="flex flex-wrap gap-x-6 gap-y-2 text-sm">
                <a href="{{ route('catalog') }}" class="text-on-surface-variant transition hover:text-primary">Каталог</a>
                <a href="{{ route('readers') }}" class="text-on-surface-variant transition hover:text-primary">Читатели</a>
                <a href="{{ route('loans') }}" class="text-on-surface-variant transition hover:text-primary">Выдачи</a>
                <a href="{{ route('reservations') }}" class="text-on-surface-variant transition hover:text-primary">Бронирования</a>
            </nav>
        </div>

        <p class="mt-6 border-t border-outline-variant pt-6 text-center text-xs text-on-surface-variant">
            © {{ date('Y') }} LibrarySystem · Laravel + Blade + TailwindCSS + Material Design
        </p>
    </div>
</footer>
