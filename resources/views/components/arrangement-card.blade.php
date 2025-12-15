@props([
    'arrangement' => [
        'nom' => 'Arrangement inconnu',
        'partition' => 'Partition inconnue',
        'arranger' => 'Anonyme',
        'likes_count' => 0,
        'dislikes_count' => 0,
        'comments_count' => 0,
        'note_moyenne' => 0,
        'fichier_audio' => false
    ],
    'showActions' => true
])

<div class="bg-gray-800 rounded-xl shadow-md p-6 hover:shadow-lg transition-all duration-300 hover:-translate-y-1 border border-gray-700">
    <div class="flex gap-4 items-start mb-4">
        <div class="w-12 h-12 flex-shrink-0 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-lg flex items-center justify-center text-white shadow-sm">
            <svg viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6">
                <path d="M12 3v10.55c-.59-.34-1.27-.55-2-.55-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4V7h4V3h-6z"/>
            </svg>
        </div>

        <div class="flex-1 min-w-0">
            <h4 class="text-lg font-bold text-white truncate">{{ $arrangement['nom'] }}</h4>
            <p class="text-sm text-gray-400">
                Par {{ $arrangement['arranger'] }} — Partition : {{ $arrangement['partition'] }}
            </p>
        </div>
    </div>

    <div class="flex items-center gap-4 py-3 border-y border-gray-700 text-sm text-gray-400 mb-4">
        <span class="flex items-center gap-1 hover:text-indigo-400 transition">
            👍 {{ $arrangement['likes_count'] }}
        </span>
        <span class="flex items-center gap-1 hover:text-red-400 transition">
            👎 {{ $arrangement['dislikes_count'] }}
        </span>
        <span class="flex items-center gap-1">
            💬 {{ $arrangement['comments_count'] }}
        </span>
        @if($arrangement['note_moyenne'] > 0)
            <span class="flex items-center gap-1 text-yellow-500 font-medium ml-auto">
                ⭐ {{ number_format($arrangement['note_moyenne'], 1) }}/5
            </span>
        @endif
    </div>

    <div class="flex gap-2">
        @auth
            <a href="#" class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white text-center py-2 rounded-lg text-sm font-semibold transition">
                Voir
            </a>
            @if($arrangement['fichier_audio'])
                <button class="flex-1 border border-indigo-500 text-indigo-400 hover:bg-gray-700 py-2 rounded-lg text-sm font-semibold transition">
                    Écouter
                </button>
            @endif
        @else
            <a href="/login" class="flex-1 text-center bg-gray-700 text-gray-300 hover:bg-gray-600 py-2 rounded-lg text-sm font-semibold transition">
                <img
                    class="fit-picture"
                    src="../../../public/images/bookmark.svg"
                    alt=""/>Ajouter à ma liste
            </a>
        @endauth
    </div>
</div>
