<header class="w-full bg-white">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-2">
            @php
                $logo = App\Models\SiteSetting::where('key', 'logo')->value('value');
                $loginIcon = App\Models\SiteSetting::where('key', 'login_icon')->value('value');
            @endphp

            @if ($logo)
                <img 
                    src="{{ asset('storage/' . $logo) }}" 
                    alt="Logo" 
                    class="h-16 w-auto max-w-[180px] rounded object-contain md:h-20 md:max-w-[240px]"
                >
            @else
                <div class="flex items-center gap-2">
                    <div class="flex h-10 w-10 items-center justify-center rounded bg-rose-50 text-rose-600">
                        <svg viewBox="0 0 24 24" class="h-7 w-7" fill="currentColor">
                            <path d="M12 3c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zm0 3c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1zm-6.5 3C5.12 9 4 10.12 4 11.5S5.12 14 6.5 14 9 12.88 9 11.5 7.88 9 6.5 9zm0 4c-.83 0-1.5-.67-1.5-1.5S5.67 10 6.5 10s1.5.67 1.5 1.5S7.33 13 6.5 13zm13 0c-.83 0-1.5-.67-1.5-1.5S18.67 10 19.5 10s1.5.67 1.5 1.5-.67 1.5-1.5 1.5zm0-4c-1.38 0-2.5 1.12-2.5 2.5s1.12 2.5 2.5 2.5 2.5-1.12 2.5-2.5-1.12-2.5-2.5-2.5zM12 11c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3zm0 4c-.55 0-1-.45-1-1s.45-1 1-1 1 .45 1 1-.45 1-1 1z" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-rose-600">SkillConnect</h1>
                    </div>
                </div>
            @endif
        </div>

        <nav class="hidden items-center gap-8 md:flex" id="mainNav">
            <a href="{{ route('home') }}" class="relative text-sm font-medium transition-colors hover:text-rose-600 text-rose-600">
                Home
                <span class="absolute -bottom-1 left-0 h-0.5 w-full rounded-full bg-rose-600"></span>
            </a>
            <a href="#programs" class="text-sm font-medium transition-colors hover:text-rose-600 text-gray-700">Programs</a>
            <a href="#courses" class="text-sm font-medium transition-colors hover:text-rose-600 text-gray-700">Courses</a>
            <a href="#volunteer" class="text-sm font-medium transition-colors hover:text-rose-600 text-gray-700">Volunteer</a>
            <a href="#contact" class="text-sm font-medium transition-colors hover:text-rose-600 text-gray-700">Contact</a>
        </nav>

        <div class="hidden md:block">
            @auth
                <div class="flex items-center gap-4">
                    <a href="{{ route('dashboard.index') }}" class="text-sm font-medium text-gray-700 hover:text-rose-600">
                        Dashboard
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex items-center gap-2 rounded-full bg-rose-600 px-6 py-2 text-sm font-medium text-white shadow hover:bg-rose-700">
                            Logout
                        </button>
                    </form>
                </div>
            @else
                <button onclick="openAuthModal()" class="flex items-center gap-2 rounded-full bg-rose-600 px-6 py-2 text-sm font-medium text-white shadow hover:bg-rose-700">
                    @if ($loginIcon)
                        <img src="{{ asset('storage/' . $loginIcon) }}" alt="Login" class="h-4 w-4 object-contain">
                    @else
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 013 3m3 0a6 6 0 01-7.029 5.964c-.256-.064-.486-.128-.691-.18A6.001 6.001 0 0112 12a6.001 6.001 0 01-5.279-4.916c-.205.052-.435.116-.691.18A6 6 0 105.25 8.25" />
                        </svg>
                    @endif
                    Login
                </button>
            @endauth
        </div>

        <button class="md:hidden" id="mobileMenuBtn" aria-label="Toggle menu">
            <svg class="h-6 w-6 text-gray-700" id="menuIcon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
            </svg>

            <svg class="h-6 w-6 text-gray-700 hidden" id="closeIcon" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <div class="border-t border-gray-100 px-4 py-4 md:hidden hidden" id="mobileMenu">
        <nav class="flex flex-col gap-4">
            <a href="{{ route('home') }}" class="text-sm font-medium text-rose-600">Home</a>
            <a href="#programs" class="text-sm font-medium text-gray-700">Programs</a>
            <a href="#courses" class="text-sm font-medium text-gray-700">Courses</a>
            <a href="#volunteer" class="text-sm font-medium text-gray-700">Volunteer</a>
            <a href="#contact" class="text-sm font-medium text-gray-700">Contact</a>

            @auth
                <a href="{{ route('dashboard.index') }}" class="text-sm font-medium text-rose-600">
                    Dashboard
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-full bg-rose-600 px-6 py-2 text-sm font-medium text-white">
                        Logout
                    </button>
                </form>
            @else
                <button onclick="openAuthModal()" class="flex w-full items-center justify-center gap-2 rounded-full bg-rose-600 px-6 py-2 text-sm font-medium text-white">
                    @if ($loginIcon)
                        <img src="{{ asset('storage/' . $loginIcon) }}" alt="Login" class="h-4 w-4 object-contain">
                    @else
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 013 3m3 0a6 6 0 01-7.029 5.964c-.256-.064-.486-.128-.691-.18A6.001 6.001 0 0112 12a6.001 6.001 0 01-5.279-4.916c-.205.052-.435.116-.691.18A6 6 0 105.25 8.25" />
                        </svg>
                    @endif
                    Login
                </button>
            @endauth
        </nav>
    </div>
</header>