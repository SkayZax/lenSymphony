<nav>
    <ul class="flex flex-col md:flex-row items-center gap-4 md:gap-8 list-none m-0 p-0">

        <li class="w-full md:w-auto">
            {{-- CHANGEMENT : min-w-[350px] pour agrandir la barre --}}
            <form class="relative min-w-[350px]">
                <label for="search" class="sr-only">Rechercher</label>

                <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                    <svg class="w-4 h-4 text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z"/>
                    </svg>
                </div>

                <input type="search" id="search"
                       class="block w-full p-2.5 ps-9 bg-gray-700 border border-gray-600 text-white text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 placeholder-gray-400 focus:outline-none focus:ring-1"
                       placeholder="Rechercher..." required />

                {{-- CHANGEMENT : top-1/2 et -translate-y-1/2 pour centrer verticalement --}}
                <button type="submit" class="absolute end-1.5 top-1/2 -translate-y-1/2 text-white bg-indigo-600 hover:bg-indigo-700 font-medium rounded text-xs px-3 py-1.5 focus:outline-none transition">
                    <svg class="w-4 h-4 text-white-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z"/>
                    </svg>
                </button>
            </form>
        </li>
        <li><a href="/" class="font-medium text-gray-300 hover:text-white transition {{ request()->is('/') ? 'text-white' : '' }}">Accueil</a></li>
        <li><a href="/partitions" class="font-medium text-gray-300 hover:text-white transition {{ request()->is('partitions*') ? 'text-white' : '' }}">Partitions</a></li>
        <li><a href="/contact" class="font-medium text-gray-300 hover:text-white transition {{ request()->is('contact') ? 'text-white' : '' }}">Contact</a></li>
        <li><a href="/a_propos" class="font-medium text-gray-300 hover:text-white transition {{ request()->is('a_propos') ? 'text-white' : '' }}">À propos
            </a></li>

    @guest
            <li><a href="/login" class="px-5 py-2 rounded-lg border border-indigo-500 text-indigo-400 font-semibold hover:bg-indigo-600 hover:text-white transition">Connexion</a></li>
            <li><a href="/register" class="px-5 py-2 rounded-lg bg-indigo-600 text-white font-semibold hover:bg-indigo-700 transition shadow-md">S'inscrire</a></li>
        @else
            <li><a href="/profile" class="font-medium text-gray-300 hover:text-white">Mon Profil</a></li>

            @if(true)
                <li><a href="/partitions/create" class="px-4 py-2 rounded-lg border border-indigo-500 text-indigo-400 text-sm font-semibold hover:bg-gray-800 transition">Nouvelle Partition</a></li>
            @endif

            <li>
                <form action="/logout" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-lg border border-red-500 text-red-400 text-sm font-semibold hover:bg-gray-800 transition">
                        Déconnexion
                    </button>
                </form>
            </li>
        @endguest
    </ul>
</nav>
