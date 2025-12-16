<x-layout title="Partitions">
    <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h1 class="text-3xl font-extrabold text-white sm:text-4xl tracking-tight">
                Catalogue des partitions
            </h1>
            <p class="mt-4 text-lg text-gray-400">
                Découvrez toutes les œuvres disponibles et proposez vos arrangements.
            </p>
        </div>
        @if(auth()->check() && in_array(auth()->user()->role, ['admin', 'arrangeur'], true))
            <div class="flex justify-end mb-8">
                <a href="/partitions/create" class="inline-flex items-center gap-2 bg-indigo-600 text-white border border-indigo-500 px-6 py-2.5 rounded-lg font-semibold hover:bg-indigo-700 transition shadow-md hover:-translate-y-0.5 transform">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Nouvelle partition
                </a>
            </div>
        @endif


        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($partitions as $partition)
                <x-partition-card :partition="[
                    'id' => $partition->id,
                    'titre' => $partition->title,
                    'compositeur' => $partition->composer,
                    'genre' => $partition->genre,
                    'date' => $partition->created_at->format('d M Y'),
                    'user_id' => $partition->user_id,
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

        <div class="mt-12">
            @if(method_exists($partitions, 'links'))
                {{ $partitions->links() }}
            @endif
        </div>
    </div>
</x-layout>
