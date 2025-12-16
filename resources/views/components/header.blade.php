<nav class="bg-gray-900 border-b border-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">

            {{-- LOGO --}}
            <div class="flex items-center gap-4">
                <a href="{{ url('/') }}" class="flex items-center gap-3">
                    <img
                        src="{{ asset('images/logo.png') }}"
                        alt="LenSymphony"
                        class="h-9 w-auto"
                    >
                    <span class="text-white font-extrabold text-xl tracking-tight hidden sm:inline">
                        Len<span class="text-indigo-500">Symphony</span>
                    </span>
                </a>
            </div>

            {{-- NAVIGATION + RECHERCHE --}}
            <div class="hidden md:flex items-center gap-6 flex-1 ml-6">
                <a href="{{ url('/') }}" class="text-gray-300 hover:text-white transition">Accueil</a>
                <a href="{{ url('/partitions') }}" class="text-gray-300 hover:text-white transition">Partitions</a>
                <a href="{{ url('/contact') }}" class="text-gray-300 hover:text-white transition">Contact</a>
                <a href="{{ url('/a_propos') }}" class="text-gray-300 hover:text-white transition">À propos</a>

                {{-- BARRE DE RECHERCHE --}}
                <form action="{{ url('/partitions') }}" method="GET" class="ml-6 flex flex-1 max-w-xs">
                    <input type="text" name="search" placeholder="Rechercher..."
                           class="w-full px-3 py-2 rounded-l-lg bg-gray-700 text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    <button type="submit"
                            class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-r-lg font-semibold transition">
                        Rechercher
                    </button>
                </form>
            </div>

            {{-- ZONE DROITE --}}
            <div class="flex items-center gap-6">
                @auth
                    {{-- DASHBOARDS SELON RÔLE --}}
                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}"
                           class="text-indigo-400 hover:text-indigo-300 font-semibold">Admin</a>
                    @endif
                    @if(Auth::user()->role === 'arrangeur')
                        <a href="{{ route('arrangeur.dashboard') }}"
                           class="text-indigo-400 hover:text-indigo-300 font-semibold">Arrangeur</a>
                    @endif

                    {{-- PROFIL --}}
                    <a href="{{ route('profile') }}"
                       class="flex items-center gap-2 text-gray-300 hover:text-white transition">
                        <img
                            src="{{ asset('storage/' . (Auth::user()->avatar ?? 'avatars/default_1.png')) }}"
                            class="w-8 h-8 rounded-full object-cover"
                            alt="Avatar">
                        <span class="hidden sm:inline">{{ Auth::user()->username }}</span>
                    </a>

                    {{-- LOGOUT --}}
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-red-400 hover:text-red-300 font-semibold transition">
                            Déconnexion
                        </button>
                    </form>
                @else
                    {{-- INVITÉS --}}
                    <a href="{{ route('login') }}" class="text-gray-300 hover:text-white transition">Connexion</a>
                    <a href="{{ route('register') }}"
                       class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg font-semibold transition">
                        Inscription
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>
