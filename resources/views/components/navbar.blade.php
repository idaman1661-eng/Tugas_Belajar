<header class="bg-red-600 shadow">
    <nav class="mx-auto max-w-5xl px-4 sm:px-6 flex items-center justify-between h-16">

        <a href="{{ url('/') }}" class="text-white font-bold text-lg tracking-tight">BeritaKu</a>

        <div class="flex items-center gap-6">
            <a href="{{ url('/') }}"
                class="text-sm font-medium {{ Request::is('/') ? 'text-yellow-300' : 'text-red-100 hover:text-white' }} transition">
                Home
            </a>
            <a href="{{ url('/about') }}"
                class="text-sm font-medium {{ Request::is('about') ? 'text-yellow-300' : 'text-red-100 hover:text-white' }} transition">
                About
            </a>
            <a href="{{ url('/contact') }}"
                class="text-sm font-medium {{ Request::is('contact') ? 'text-yellow-300' : 'text-red-100 hover:text-white' }} transition">
                Contact
            </a>
        </div>

        <div>
            @auth
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="text-sm font-medium text-red-300 hover:text-red-200 transition">
                        Logout
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}"
                    class="text-sm font-medium bg-white text-red-600 px-4 py-2 rounded-lg hover:bg-red-50 transition">
                    Login
                </a>
            @endauth
        </div>

    </nav>
</header>
