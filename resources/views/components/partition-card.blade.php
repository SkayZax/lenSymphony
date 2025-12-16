@props([
    'partition' => [
        'id' => null,
        'title' => 'Titre par défaut',
        'composer' => 'Compositeur',
        'genre' => 'Classique',
        'created_at' => null,
        'popularity' => 0,
        'arrangements_count' => 0,
        'user_id' => null,
    ],
    'showCard' => true
])

<div class="bg-gray-800 border border-gray-700 rounded-xl shadow-lg overflow-hidden hover:shadow-2xl hover:shadow-indigo-500/10 transition-shadow duration-300 flex flex-col h-full">
    <div class="h-48 relative flex items-center justify-center"
         style="background: linear-gradient(to right, #56e546, #33eabf)">

        <svg viewBox="0 0 24 24" fill="currentColor" class="w-16 h-16 text-white opacity-90">
            <path d="M12 3v10.55c-.59-.34-1.27-.55-2-.55-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4V7h4V3h-6z"/>
        </svg>

        @if(($partition['popularity'] ?? 0) > 500)
            <span class="absolute top-3 right-3 bg-gray-900/90 text-indigo-400 text-xs font-bold px-3 py-1 rounded-full shadow-sm backdrop-blur-sm">Populaire</span>
        @elseif(isset($partition['created_at']) && \Carbon\Carbon::parse($partition['created_at'])->isCurrentMonth())
            <span class="absolute top-3 right-3 bg-gray-900/90 text-emerald-400 text-xs font-bold px-3 py-1 rounded-full shadow-sm backdrop-blur-sm">Récent</span>
        @endif
    </div>

    <div class="p-6 flex flex-col flex-grow">
        <h3 class="text-xl font-bold text-white mb-1 line-clamp-1">{{ $partition['title'] ?? 'Sans titre' }}</h3>

        <p class="text-gray-400 text-sm mb-4 flex items-center gap-1">
            <span class="block w-2 h-2 rounded-full bg-gray-600"></span>
            {{ $partition['composer'] ?? 'Inconnu' }}
        </p>

        <div class="flex flex-wrap gap-3 text-xs text-gray-400 font-medium mb-6 pt-4 border-t border-gray-700 mt-auto">
            <span class="flex items-center gap-1 bg-gray-700 px-2 py-1 rounded">
                 {{ $partition['genre'] ?? 'N/A' }}
            </span>
            <span class="flex items-center gap-1 bg-gray-700 px-2 py-1 rounded">
                 {{ isset($partition['created_at']) ? \Carbon\Carbon::parse($partition['created_at'])->format('d/m/Y') : 'N/A' }}
            </span>
            <span class="flex items-center gap-1 bg-gray-700 px-2 py-1 rounded">
                 {{ $partition['arrangements_count'] ?? 0 }} Arrangement(s)
            </span>
        </div>

        @if($showCard)
            @php
                $isAuth = auth()->check();
                $role = $isAuth ? auth()->user()->role : 'guest';
                $isOwner = $isAuth && (auth()->id() == ($partition['user_id'] ?? 0));
                $canManage = $isAuth && ($role === 'admin' || ($role === 'arrangeur' && $isOwner));
                $hasId = !empty($partition['id']);
            @endphp

            <div class="flex flex-col gap-2 mt-auto">
                <div class="flex gap-2">
                    @auth
                        <a href="#" class="flex-1 text-center bg-indigo-600 hover:bg-indigo-700 text-white py-2 rounded-lg text-sm font-semibold transition">
                            Voir
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="flex-1 text-center bg-gray-700 text-gray-300 hover:bg-gray-600 py-2 rounded-lg text-sm font-semibold transition">
                            Se connecter pour voir
                        </a>
                    @endauth
                </div>

                @if($canManage && $hasId)
                    <div class="flex gap-2 pt-2 border-t border-gray-700">
                        @if($role === 'admin')
                            <form action="{{ route('admin.partitions.update', $partition['id']) }}" method="POST" class="flex-1">
                                @csrf @method('PUT')
                                <button type="submit" class="w-full text-center bg-gray-700 hover:bg-yellow-600 text-white py-1 rounded text-xs transition">
                                    Modifier
                                </button>
                            </form>

                            <form action="{{ route('admin.partitions.destroy', $partition['id']) }}" method="POST" class="flex-1">
                                @csrf @method('DELETE')
                                <button type="submit" class="w-full bg-gray-700 hover:bg-red-600 text-white py-1 rounded text-xs transition" onclick="return confirm('Supprimer cette partition ?')">
                                    Supprimer
                                </button>
                            </form>
                        @elseif($role === 'arrangeur')
                            <form action="{{ route('arrangeur.partitions.update', $partition['id']) }}" method="POST" class="flex-1">
                                @csrf @method('PUT')
                                <button type="submit" class="w-full text-center bg-gray-700 hover:bg-yellow-600 text-white py-1 rounded text-xs transition">
                                    Modifier
                                </button>
                            </form>

                            <form action="{{ route('arrangeur.partitions.destroy', $partition['id']) }}" method="POST" class="flex-1">
                                @csrf @method('DELETE')
                                <button type="submit" class="w-full bg-gray-700 hover:bg-red-600 text-white py-1 rounded text-xs transition" onclick="return confirm('Supprimer cette partition ?')">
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
