@props(['comment'])

<div class="bg-gray-900/70 backdrop-blur-sm border border-gray-700 rounded-2xl p-5 shadow-lg hover:shadow-xl transition duration-200">
    {{-- Titre et étoiles --}}
    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-2">
        <h3 class="text-lg font-semibold text-white truncate">{{ $comment->title }}</h3>

        <div class="flex items-center gap-1">
            @for ($i = 0; $i < 5; $i++)
                <svg xmlns="http://www.w3.org/2000/svg"
                     class="h-5 w-5 {{ $i < $comment->rating ? 'text-yellow-400' : 'text-gray-600' }}"
                     fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.958a1 1 0 00.95.69h4.166c.969 0 1.371 1.24.588 1.81l-3.37 2.448a1 1 0 00-.364 1.118l1.287 3.957c.3.921-.755 1.688-1.538 1.118l-3.37-2.448a1 1 0 00-1.176 0l-3.37 2.448c-.783.57-1.838-.197-1.538-1.118l1.287-3.957a1 1 0 00-.364-1.118L2.067 9.385c-.783-.57-.38-1.81.588-1.81h4.166a1 1 0 00.95-.69l1.286-3.958z"/>
                </svg>
            @endfor
        </div>
    </div>

    {{-- Contenu du commentaire --}}
    <p class="text-gray-300 text-sm mt-3 line-clamp-4">{{ $comment->content }}</p>

    {{-- Infos auteur / arrangement --}}
    <div class="mt-4 flex flex-wrap items-center text-xs text-gray-400 gap-2">
        <span>Par <strong>{{ $comment->user->username }}</strong></span>
        @if($comment->arrangement)
            <span>|</span>
            <a href="/arrangement" class="text-indigo-400 hover:text-indigo-300">Voir l'arrangement</a>
        @endif
        <span>|</span>
        <span>{{ $comment->created_at->diffForHumans() }}</span>
    </div>
</div>
