@php
    $link = 'block rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 hover:text-white';
@endphp

<nav class="bg-gray-900 text-white">
    <div class="mx-auto flex w-full max-w-6xl flex-wrap items-center justify-between gap-3 px-4 py-3 sm:px-6 md:flex-nowrap lg:px-8">
        <a href="{{ url('/') }}" class="text-xl font-bold tracking-tight">Training Institute</a>

        <button type="button" id="nav-toggle" aria-controls="nav-menu" aria-expanded="false" aria-label="Toggle navigation"
                class="inline-flex cursor-pointer items-center justify-center rounded-md p-2 text-gray-300 hover:bg-gray-700 hover:text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-white md:hidden">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>

        <div id="nav-menu" class="max-md:hidden flex w-full flex-col gap-1 md:w-auto md:flex-row md:items-center md:gap-2">
            @auth
                <a href="{{ route('courses.index') }}"
                   class="{{ $link }} {{ request()->routeIs('courses.*') ? 'bg-gray-700 text-white' : 'text-gray-300' }}">
                    Courses
                </a>
                <a href="{{ route('students.index') }}"
                   class="{{ $link }} {{ request()->routeIs('students.*') ? 'bg-gray-700 text-white' : 'text-gray-300' }}">
                    Students
                </a>
                <form action="{{ route('logout') }}" method="POST" class="flex">
                    @csrf
                    <button type="submit"
                            class="{{ $link }} w-full cursor-pointer text-left text-gray-300 md:w-auto">
                        Log Out
                    </button>
                </form>
            @endauth

            @guest
                <a href="{{ route('register') }}"
                   class="{{ $link }} {{ request()->routeIs('register') ? 'bg-gray-700 text-white' : 'text-gray-300' }}">
                    Register
                </a>
                <a href="{{ route('login') }}"
                   class="{{ $link }} {{ request()->routeIs('login') ? 'bg-gray-700 text-white' : 'text-gray-300' }}">
                    Login
                </a>
            @endguest
        </div>
    </div>

    <script>
        (function () {
            const toggle = document.getElementById('nav-toggle');
            const menu = document.getElementById('nav-menu');

            toggle.addEventListener('click', function () {
                // classList.toggle returns true when the class is now present (menu hidden)
                const hidden = menu.classList.toggle('max-md:hidden');
                toggle.setAttribute('aria-expanded', String(!hidden));
            });
        })();
    </script>
</nav>
