<nav class="bg-blue-600 text-white px-6 py-3 shadow">
    <div class="flex justify-between items-center">

        <!-- Logo -->
        <div class="flex items-center gap-3">
            <img src="{{ asset('images/logo.png') }}" alt="POGES Logo" class="h-10">

            <span class="text-xl font-bold">
                POGES
            </span>
        </div>

        <!-- Links -->
        <div class="hidden md:flex items-center gap-6">

            <a href="/home" class="hover:underline {{ request()->is('home') ? 'font-bold underline' : '' }}">
                Accueil
            </a>

            <a href="/achats" class="hover:underline {{ request()->is('achats') ? 'font-bold underline' : '' }}">
                Achats
            </a>

            <a href="/commandes" class="hover:underline {{ request()->is('commandes') ? 'font-bold underline' : '' }}">
                Commandes
            </a>

            <a href="/ventes" class="hover:underline {{ request()->is('ventes') ? 'font-bold underline' : '' }}">
                Ventes
            </a>

        </div>

        <!-- User + Logout -->
        <div class="flex items-center gap-4">
            @auth
                <span class="text-sm hidden md:block">
                    👤 {{ Auth::user()->name }}
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="bg-white text-blue-600 px-3 py-1 rounded text-sm hover:bg-gray-100">
                        Logout
                    </button>
                </form>
            @endauth
        </div>

    </div>

    <!-- Mobile menu -->
    <div class="md:hidden mt-3 flex flex-col gap-2">
        <a href="/home" class="hover:underline {{ request()->is('home') ? 'font-bold underline' : '' }}">
            Accueil
        </a>

        <a href="/achats" class="hover:underline {{ request()->is('achats') ? 'font-bold underline' : '' }}">
            Achats
        </a>

        <a href="/commandes" class="hover:underline {{ request()->is('commandes') ? 'font-bold underline' : '' }}">
            Commandes
        </a>

        <a href="/ventes" class="hover:underline {{ request()->is('ventes') ? 'font-bold underline' : '' }}">
            Ventes
        </a>
    </div>

</nav>