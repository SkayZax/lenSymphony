<header class="bg-gray-800 border-b border-gray-700 shadow-sm sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex flex-col md:flex-row justify-between items-center gap-4">
        <a href="/" class="flex items-center gap-2 font-bold text-xl text-white hover:text-indigo-400 transition">
            <svg viewBox="0 0 24 24" fill="currentColor" class="w-8 h-8 text-indigo-500">
                <path d="M12 3v10.55c-.59-.34-1.27-.55-2-.55-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4V7h4V3h-6z"/>
            </svg>
            LenSymphony
        </a>

        <nav>
            <ul class="flex flex-col md:flex-row items-center gap-4 md:gap-8 list-none m-0 p-0">

                <li class="w-full md:w-auto">
                    <form class="relative min-w-[350px]">
                        <label for="search" class="sr-only">Rechercher</label>
                        <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                            <svg class="w-4 h-4 text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z"/>
                            </svg>
                        </div>
                        <input type="search" id="search"
                               class="block w-full p-2.5 ps-9 bg-gray-700 border border-gray-600 text-white text-sm rounded-lg focus:ring-indigo-500 focus:border-indigo-500 placeholder-gray-400 focus:outline-none focus:ring-1"
                               placeholder="Rechercher une partition" required />
                        <button type="submit" class="absolute end-1.5 top-1/2 -translate-y-1/2 text-white bg-indigo-600 hover:bg-indigo-700 font-medium rounded text-xs px-3 py-1.5 focus:outline-none transition">
                            <svg class="w-4 h-4 text-white-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z"/>
                            </svg>
                        </button>
                    </form>
                </li>

                <li><a href="/" class="font-medium text-gray-300 hover:text-white transition">Accueil</a></li>
                <li><a href="/partitions" class="font-medium text-gray-300 hover:text-white transition">Partitions</a></li>
                <li><a href="/contact" class="font-medium text-gray-300 hover:text-white transition">Contact</a></li>
                <li><a href="/a_propos" class="font-medium text-gray-300 hover:text-white transition">À propos</a></li>

                @guest
                    <li><a href="/login" class="px-5 py-2 rounded-lg border border-indigo-500 text-indigo-400 font-semibold hover:bg-indigo-600 hover:text-white transition">Connexion</a></li>
                    <li><a href="/register" class="px-5 py-2 rounded-lg bg-indigo-600 text-white font-semibold hover:bg-indigo-700 transition shadow-md">S'inscrire</a></li>
                @else
                    <a href="{{ route('profile') }}" class="font-medium text-gray-300 hover:text-white">

                    @if(auth()->user()->role === 'admin')
                        <li>
                            <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 rounded-lg border border-indigo-500 text-indigo-400 text-sm font-semibold hover:bg-gray-800 transition">
                                Admin
                            </a>
                        </li>
                    @endif

                    @if(auth()->user()->role === 'arrangeur')
                        <li>
                            <a href="{{ route('arrangeur.dashboard') }}" class="px-4 py-2 rounded-lg border border-indigo-500 text-indigo-400 text-sm font-semibold hover:bg-gray-800 transition">
                                Tableau de bord
                            </a>
                        </li>
                    @endif

                    @if(in_array(auth()->user()->role, ['admin', 'arrangeur'], true))
                        <li>
                            <a href="/partitions/create" class="px-4 py-2 rounded-lg border border-indigo-500 text-indigo-400 text-sm font-semibold hover:bg-gray-800 transition">
                                Nouvelle Partition
                            </a>
                        </li>
                    @endif

                    <img src="{{ asset('storage/' . (Auth::user()->avatar ?? 'avatars/default_1.png')) }}"  class="w-12 h-12 rounded-full" alt="Avatar utilisateur">

                    </a>

                    <li>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="px-4 py-2 rounded-lg border border-red-500 text-red-400 text-sm font-semibold hover:bg-gray-800 transition">
                                Déconnexion
                            </button>
                        </form>
                    </li>
                    @endguest
            </ul>
        </nav>
    </div>
</header>
