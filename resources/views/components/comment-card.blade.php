@props([
    'commentaire' => [
        'id' => null,
        'titre' => 'Titre du commentaire',
        'texte' => 'Ceci est un exemple de texte de commentaire. Il est limité à 500 caractères.',
        'note' => 4, // Note sur 5
        'created_at' => '2024-12-16 14:00:00',
        'user_id' => null, // ID de l'auteur
        'user_username' => 'Utilisateur_Exemple',
        'user_avatar_url' => '/storage/avatars/default_1.png', // URL de l'avatar
    ]
])

{{-- Calcule si l'utilisateur connecté est l'auteur --}}
@php
    $is_author = Auth::check() && (Auth::id() === $commentaire['user_id']);
    $note = $commentaire['note'] ?? 0;
    // Formatage de la date (vous devrez peut-être adapter si vous utilisez Carbon)
    $date_formattee = \Carbon\Carbon::parse($commentaire['created_at'])->locale('fr')->diffForHumans();
@endphp

<div class="bg-gray-800 border border-gray-700 rounded-xl p-5 mb-4 shadow-lg flex gap-4 transition duration-200 ease-in-out hover:border-indigo-500/50">

    {{-- Colonne Gauche : Avatar et Informations Auteur --}}
    <div class="flex flex-col items-center flex-shrink-0 w-16">
        <img
            src="{{ asset($commentaire['user_avatar_url']) }}"
            alt="{{ $commentaire['user_username'] }}"
            class="w-12 h-12 rounded-full object-cover border-2 border-indigo-500"
        >
        <span class="text-xs text-gray-400 mt-2 text-center font-semibold break-all line-clamp-2" title="{{ $commentaire['user_username'] }}">
            {{ $commentaire['user_username'] }}
        </span>
    </div>

    {{-- Colonne Droite : Contenu et Actions --}}
    <div class="flex-grow">
        <div class="flex justify-between items-start">

            {{-- Titre et Note --}}
            <div class="flex flex-col">
                <h4 class="text-lg font-bold text-white line-clamp-1 mb-1">
                    {{ $commentaire['titre'] }}
                </h4>

                {{-- Affichage de la Note --}}
                <div class="flex items-center space-x-0.5 mb-2">
                    @for ($i = 1; $i <= 5; $i++)
                        {{-- Icône d'étoile pleine (indigo) --}}
                        <svg class="w-4 h-4 {{ $i <= $note ? 'text-indigo-400' : 'text-gray-600' }}" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118l-2.8-2.034c-.783-.57-.381-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                    @endfor
                    <span class="ml-2 text-sm text-gray-400">({{ $note }}/5)</span>
                </div>
            </div>

            {{-- Date et Actions --}}
            <div class="text-right flex-shrink-0">
                <p class="text-xs text-gray-500 italic mt-1" title="{{ $commentaire['created_at'] }}">
                    Posté {{ $date_formattee }}
                </p>

                {{-- Boutons d'action (Modifier/Supprimer) --}}
                @if($is_author)
                    <div class="flex gap-2 mt-2">
                        {{-- Modifier --}}
                        <a href="{{ route('commentaires.edit', $commentaire['id']) }}"
                           class="text-yellow-400 hover:text-yellow-300 transition text-sm font-medium"
                           title="Modifier mon commentaire">
                            Modifier
                        </a>

                        {{-- Supprimer --}}
                        <form action="{{ route('commentaires.destroy', $commentaire['id']) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="text-red-400 hover:text-red-300 transition text-sm font-medium"
                                    onclick="return confirm('Confirmez-vous la suppression de votre commentaire ?')"
                                    title="Supprimer mon commentaire">
                                Supprimer
                            </button>
                        </form>
                    </div>
                @endif
            </div>

        </div>

        {{-- Corps du Commentaire --}}
        <p class="text-gray-300 mt-2 leading-relaxed">
            {{ $commentaire['texte'] }}
        </p>

    </div>
</div>
