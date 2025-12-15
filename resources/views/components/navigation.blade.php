<nav>
    <ul class="flex flex-col md:flex-row items-center gap-4 md:gap-8 list-none m-0 p-0">
        {{-- Liens --}}
        <li><a href="/" class="font-medium text-gray-300 hover:text-white transition {{ request()->is('/') ? 'text-white' : '' }}">Accueil</a></li>
        <li><a href="/partitions" class="font-medium text-gray-300 hover:text-white transition {{ request()->is('partitions*') ? 'text-white' : '' }}">Partitions</a></li>
        <li><a href="/contact" class="font-medium text-gray-300 hover:text-white transition {{ request()->is('contact') ? 'text-white' : '' }}">Contact</a></li>

        {{-- Auth Buttons --}}
        @guest
            <li><a href="/login" class="px-5 py-2 rounded-lg border border-indigo-500 text-indigo-400 font-semibold hover:bg-indigo-600 hover:text-white transition">Connexion</a></li>
            <li><a href="/register" class="px-5 py-2 rounded-lg bg-indigo-600 text-white font-semibold hover:bg-indigo-700 transition shadow-md">S'inscrire</a></li>
        @else
            <li><a href="/profile" class="font-medium text-gray-300 hover:text-white">Mon Profil</a></li>

            {{-- Exemple condition --}}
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
