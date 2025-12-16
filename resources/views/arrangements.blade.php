<x-layout title="Arrangements">
    <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        {{-- En-tête --}}
        <div class="text-center mb-12">
            <h1 class="text-3xl font-extrabold text-white sm:text-4xl tracking-tight">
                Catalogue des arrangements
            </h1>
            <p class="mt-4 text-lg text-gray-400">
                Découvrez les réinterprétations et adaptations proposées par la communauté.
            </p>
        </div>

        {{-- Grille des cartes --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($arrangements as $arrangement)
                <x-arrangement-card :arrangement="[
                    'id' => $arrangement->id,
                    'nom' => $arrangement->title,
                    'partition' => $arrangement->partition->title ?? 'Partition inconnue',
                    'arranger' => $arrangement->user->username ?? 'Utilisateur supprimé',

                    // AJOUT CRITIQUE POUR LES DROITS :
                    'user_id' => $arrangement->user_id,

                    'likes_count' => $arrangement->votes_count ?? 0,
                    'comments_count' => $arrangement->comments_count ?? 0,
                    'note_moyenne' => $arrangement->votes_avg_note ?? 0,
                    'fichier_audio' => !empty($arrangement->file_audio),
                    'is_recent' => $arrangement->created_at->diffInDays(now()) <= 7,
                ]" />
            @empty
                <div class="col-span-full text-center py-12">
                    <p class="text-gray-500 text-lg">Aucun arrangement n'est disponible pour le moment.</p>
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        <div class="mt-12">
            @if(method_exists($arrangements, 'links'))
                {{ $arrangements->links() }}
            @endif
        </div>
    </div>
</x-layout>
