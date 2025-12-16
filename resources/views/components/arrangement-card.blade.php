@props([
    'arrangement' => [
        'id' => null,
        'nom' => 'Titre inconnu',
        'partition' => 'Partition inconnue',
        'arranger' => 'Anonyme',
        'user_id' => null,
        'likes_count' => 0,
        'comments_count' => 0,
        'note_moyenne' => 0,
        'fichier_audio' => false,
        'is_recent' => false,
    ],
    'showCard' => true
])

<div class="bg-gray-800 border border-gray-700 rounded-xl shadow-lg overflow-hidden hover:shadow-2xl hover:shadow-indigo-500/10 transition-shadow duration-300 flex flex-col h-full">

    {{-- Header avec Gradient distinct pour les arrangements --}}
    <div class="h-40 relative flex items-center justify-center bg-gradient-to-r from-pink-600 to-purple-700">
        {{-- Icône Note de musique / Arrangement --}}
        <svg class="w-16 h-16 text-white opacity-80" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3" />
        </svg>

        {{-- Badge Récent --}}
        @if($arrangement['is_recent'] ?? false)
            <span class="absolute top-3 right-3 bg-gray-900/90 text-emerald-400 text-xs font-bold px-3 py-1 rounded-full shadow-sm backdrop-blur-sm">
                Nouveau
            </span>
        @endif

        {{-- Indicateur Audio --}}
        @if($arrangement['fichier_audio'] ?? false)
            <span class="absolute bottom-3 right-3 bg-gray-900/80 text-white text-xs px-2 py-1 rounded flex items-center gap-1">
                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd"/></svg>
                Audio
            </span>
        @endif
    </div>

    {{-- Contenu --}}
    <div class="p-5 flex flex-col flex-grow">
        <h3 class="text-xl font-bold text-white mb-1 line-clamp-1" title="{{ $arrangement['nom'] }}">
            {{ $arrangement['nom'] }}
        </h3>

        <div class="text-sm text-gray-400 mb-4 space-y-1">
            <p class="flex items-center gap-2">
                <span class="text-indigo-400">Oeuvre :</span> {{ $arrangement['partition'] }}
            </p>
            <p class="flex items-center gap-2">
                <span class="text-purple-400">Par :</span> {{ $arrangement['arranger'] }}
            </p>
        </div>

        {{-- Stats (Likes, Comms) --}}
        <div class="flex items-center gap-4 text-xs text-gray-500 font-medium mb-6 pt-4 border-t border-gray-700 mt-auto">
            <span class="flex items-center gap-1">
                <svg class="w-4 h-4 text-pink-500" fill="currentColor" viewBox="0 0 20 20"><path d="M2 10.5a1.5 1.5 0 113 0v6a1.5 1.5 0 01-3 0v-6zM6 10.333v5.43a2 2 0 001.106 1.79l.05.025A4 4 0 008.943 18h5.416a2 2 0 001.962-1.608l1.2-6A2 2 0 0015.56 8H12V4a2 2 0 00-2-2 1 1 0 00-1 1v7.333l-2 2z"/></svg>
                {{ $arrangement['likes_count'] }}
            </span>
            <span class="flex items-center gap-1">
                <svg class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"></path></svg>
                {{ $arrangement['comments_count'] }}
            </span>
            <span class="ml-auto flex items-center gap-1 text-yellow-500">
                ★ {{ number_format($arrangement['note_moyenne'], 1) }}/5
            </span>
        </div>

        {{-- LOGIQUE DES BOUTONS --}}
        @if($showCard)
            @php
                $isAuth = auth()->check();
                $role = $isAuth ? auth()->user()->role : 'guest';
                // Vérifie si l'utilisateur connecté est l'auteur de l'arrangement
                $isOwner = $isAuth && (auth()->id() == ($arrangement['user_id'] ?? 0));

                // Droit de gestion : Admin OU (Arrangeur ET Propriétaire)
                $canManage = $isAuth && ($role === 'admin' || ($role === 'arrangeur' && $isOwner));
                $hasId = !empty($arrangement['id']);
            @endphp

            <div class="flex flex-col gap-2 mt-auto">
                {{-- Bouton VOIR --}}
                <div class="flex gap-2">
                    @auth
                        {{-- Lien factice pour l'instant --}}
                        <a href="#" class="flex-1 text-center bg-indigo-600 hover:bg-indigo-700 text-white py-2 rounded-lg text-sm font-semibold transition">
                            Voir / Écouter
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="flex-1 text-center bg-gray-700 text-gray-300 hover:bg-gray-600 py-2 rounded-lg text-sm font-semibold transition">
                            Se connecter pour voir
                        </a>
                    @endauth
                </div>

                {{-- Boutons MODIFIER / SUPPRIMER --}}
                @if($canManage && $hasId)
                    <div class="flex gap-2 pt-2 border-t border-gray-700/50 mt-2">
                        @if($role === 'admin')
                            {{-- CORRECTION : Ajout des balises <form> pour les routes ADMIN --}}
                            <form action="{{ route('admin.arrangements.update', $arrangement['id']) }}" method="POST" class="flex-1">
                                @csrf @method('PUT')
                                <button type="submit" class="w-full bg-gray-700 hover:bg-yellow-600 text-white py-1 rounded text-xs transition">
                                    Modifier
                                </button>
                            </form>

                            <form action="{{ route('admin.arrangements.destroy', $arrangement['id']) }}" method="POST" class="flex-1">
                                @csrf @method('DELETE')
                                <button type="submit" class="w-full bg-gray-700 hover:bg-red-600 text-white py-1 rounded text-xs transition" onclick="return confirm('Supprimer cet arrangement ?')">
                                    Supprimer
                                </button>
                            </form>

                        @elseif($role === 'arrangeur')
                            {{-- Routes Arrangeur (Propriétaire) --}}
                            <form action="{{ route('arrangeur.arrangements.update', $arrangement['id']) }}" method="POST" class="flex-1">
                                @csrf @method('PUT')
                                <button type="submit" class="w-full bg-gray-700 hover:bg-yellow-600 text-white py-1 rounded text-xs transition">
                                    Modifier
                                </button>
                            </form>
                            <form action="{{ route('arrangeur.arrangements.destroy', $arrangement['id']) }}" method="POST" class="flex-1">
                                @csrf @method('DELETE')
                                <button type="submit" class="w-full bg-gray-700 hover:bg-red-600 text-white py-1 rounded text-xs transition" onclick="return confirm('Supprimer cet arrangement ?')">
                                    Supprimer
                                </button>
                            </form>
                        @endif
                    </div>
                @endif
            </div>
        @endif
    </div>
</div>
