<x-layout :title="$arrangement->title">

    {{-- Bannière d'en-tête --}}
    <div class="relative bg-gray-800 pb-32 overflow-hidden">
        <div class="absolute inset-0">
            <div class="absolute inset-0 bg-gradient-to-r from-pink-800 to-purple-900 opacity-50"></div>
        </div>

        <div class="relative max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8 flex flex-col items-center text-center">
            <span class="inline-flex items-center px-3 py-0.5 rounded-full text-sm font-medium bg-pink-100 text-pink-800 mb-4">
                Arrangement
            </span>
            <h1 class="text-4xl font-extrabold tracking-tight text-white sm:text-5xl lg:text-6xl mb-2">
                {{ $arrangement->title }}
            </h1>
            <p class="text-xl text-gray-300 max-w-2xl mx-auto">
                Basé sur l'œuvre originale <span class="text-white font-semibold">{{ $arrangement->partition->title ?? 'Inconnue' }}</span>
                de {{ $arrangement->partition->composer ?? 'Compositeur inconnu' }}
            </p>
        </div>
    </div>

    <div class="relative -mt-24 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-12">
        {{-- Carte principale --}}
        <div class="bg-gray-800 rounded-2xl shadow-xl overflow-hidden border border-gray-700">

            {{-- 1. SECTION LECTEUR AUDIO (Bouton Jouer) --}}
            <div class="bg-gray-900/50 p-6 sm:p-10 border-b border-gray-700 flex flex-col items-center">
                <h2 class="text-lg font-medium text-indigo-400 mb-4 uppercase tracking-wider">Écouter l'arrangement</h2>

                @if($arrangement->file_audio)
                    <div class="w-full max-w-3xl bg-gray-800 rounded-full p-2 shadow-inner border border-gray-600 flex items-center gap-4">
                        {{-- Le lecteur natif inclut le bouton Play/Pause --}}
                        <audio controls class="w-full h-10 rounded-full focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <source src="{{ asset('storage/' . $arrangement->file_audio) }}" type="audio/mpeg">
                            Votre navigateur ne supporte pas l'élément audio.
                        </audio>
                    </div>
                    <p class="mt-2 text-sm text-gray-500">Format MP3</p>
                @else
                    <div class="text-center py-8 bg-gray-800/50 rounded-xl w-full max-w-2xl border border-dashed border-gray-600">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-300">Aucun fichier audio disponible</h3>
                    </div>
                @endif
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 p-6 sm:p-10">

                {{-- 2. INFORMATIONS DE L'ARRANGEMENT --}}
                <div class="lg:col-span-2 space-y-8">
                    <div>
                        <h3 class="text-2xl font-bold text-white mb-4">À propos</h3>
                        <div class="prose prose-invert text-gray-300">
                            {{ $arrangement->description ?? "Aucune description fournie." }}
                        </div>
                    </div>

                    {{-- Statistiques --}}
                    <div class="grid grid-cols-3 gap-4 border-t border-gray-700 pt-6">
                        <div class="text-center p-4 bg-gray-700/30 rounded-lg">
                            <span class="block text-2xl font-bold text-white">{{ $arrangement->votes()->where('value', 1)->count() }}</span>
                            <span class="text-xs text-gray-400 uppercase">J'aime</span>
                        </div>
                        <div class="text-center p-4 bg-gray-700/30 rounded-lg">
                            <span class="block text-2xl font-bold text-white">{{ $arrangement->comments()->count() }}</span>
                            <span class="text-xs text-gray-400 uppercase">Avis</span>
                        </div>
                        <div class="text-center p-4 bg-gray-700/30 rounded-lg">
                            <span class="block text-2xl font-bold text-yellow-500">{{ number_format($arrangement->votes()->avg('note') ?? 0, 1) }}</span>
                            <span class="text-xs text-gray-400 uppercase">Note</span>
                        </div>
                    </div>
                </div>

                {{-- COLONNE DROITE : Auteur & Actions --}}
                <div class="space-y-6">
                    {{-- Info Arrangeur --}}
                    <div class="bg-gray-700/40 rounded-xl p-6 border border-gray-600 flex items-center gap-4">
                        <img src="{{ asset('storage/' . ($arrangement->user->avatar ?? 'avatars/default_1.png')) }}"
                             alt="Avatar" class="h-12 w-12 rounded-full object-cover border-2 border-indigo-500">
                        <div>
                            <p class="text-sm text-gray-400 uppercase">Arrangé par</p>
                            <p class="text-lg font-bold text-white">{{ $arrangement->user->username ?? 'Inconnu' }}</p>
                        </div>
                    </div>

                    {{-- Téléchargement PDF --}}
                    @if($arrangement->file_pdf)
                        <a href="{{ asset('storage/' . $arrangement->file_pdf) }}" target="_blank" class="w-full flex justify-center items-center px-6 py-3 border border-transparent text-base font-medium rounded-xl text-white bg-indigo-600 hover:bg-indigo-700 shadow-lg transition">
                            <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                            Télécharger la partition
                        </a>
                    @endif

                    {{-- 3. BOUTONS D'ACTION (ADMIN / ARRANGEUR) --}}
                    @php
                        $isAuth = auth()->check();
                        $role = $isAuth ? auth()->user()->role : 'guest';
                        $isOwner = $isAuth && (auth()->id() == $arrangement->user_id);
                        $canManage = $isAuth && ($role === 'admin' || ($role === 'arrangeur' && $isOwner));
                    @endphp

                    @if($canManage)
                        <div class="bg-red-900/10 border border-red-900/30 rounded-xl p-4 mt-6">
                            <h4 class="text-xs font-bold text-red-400 uppercase tracking-wider mb-3">Zone de gestion</h4>

                            {{-- Actions Admin --}}
                            @if($role === 'admin')
                                <form action="{{ route('admin.arrangements.update', $arrangement->id) }}" method="POST">
                                    {{-- Note: Un vrai bouton edit redirigerait vers une vue edit, ici simplifié --}}
                                    <button type="button" class="w-full mb-2 px-4 py-2 border border-yellow-600 text-yellow-500 rounded-lg hover:bg-yellow-600 hover:text-white transition text-sm font-semibold">
                                        Modifier
                                    </button>
                                </form>
                                <form action="{{ route('admin.arrangements.destroy', $arrangement->id) }}" method="POST" onsubmit="return confirm('Supprimer ?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="w-full px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition text-sm font-semibold">
                                        Supprimer
                                    </button>
                                </form>

                                {{-- Actions Arrangeur --}}
                            @elseif($role === 'arrangeur')
                                <form action="{{ route('arrangeur.arrangements.update', $arrangement->id) }}" method="POST">
                                    <button type="button" class="w-full mb-2 px-4 py-2 border border-yellow-600 text-yellow-500 rounded-lg hover:bg-yellow-600 hover:text-white transition text-sm font-semibold">
                                        Modifier
                                    </button>
                                </form>
                                <form action="{{ route('arrangeur.arrangements.destroy', $arrangement->id) }}" method="POST" onsubmit="return confirm('Supprimer ?');">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="w-full px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition text-sm font-semibold">
                                        Supprimer
                                    </button>
                                </form>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="mt-8">
            <a href="{{ url('/arrangements') }}" class="text-gray-400 hover:text-white flex items-center gap-2 transition">
                ← Retour au catalogue
            </a>
        </div>
    </div>
</x-layout>
