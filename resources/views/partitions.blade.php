<x-layout title="Partitions">
    <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        {{-- En-tête de la page --}}
        <div class="text-center mb-12">
            <h1 class="text-3xl font-extrabold text-white sm:text-4xl tracking-tight">
                Catalogue des partitions
            </h1>
            <p class="mt-4 text-lg text-gray-400">
                Découvrez toutes les œuvres disponibles et proposez vos arrangements.
            </p>
        </div>

        {{-- Grille de partitions --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            {{-- On suppose que le contrôleur envoie une variable $partitions --}}
            @forelse($partitions as $partition)
                <x-partition-card :partition="[
                    'titre' => $partition->title,
                    'compositeur' => $partition->composer,
                    'genre' => $partition->genre,
                    'date' => $partition->created_at->format('d M Y'),
                    'arrangements_count' => $partition->arrangements_count,
                    'is_recent' => $partition->created_at->diffInDays(now()) <= 7,
                    'gradient' => 'linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%)'
                ]" />
            @empty
                <div class="col-span-full text-center py-12">
                    <p class="text-gray-500 text-lg">Aucune partition n'est disponible pour le moment.</p>
                </div>
            @endforelse
        </div>

        {{-- Pagination (si vous utilisez paginate() dans le contrôleur) --}}
        <div class="mt-12">
            @if(method_exists($partitions, 'links'))
                {{ $partitions->links() }}
            @endif
        </div>
    </div>
</x-layout>
