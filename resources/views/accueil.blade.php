<x-layout title="Accueil">
    <section class="text-center py-20 bg-gray-800 border border-gray-700 rounded-3xl mb-16 px-4 shadow-lg">
        <h1 class="text-4xl md:text-6xl font-extrabold text-white mb-6 tracking-tight">
            Bienvenue sur <span class="text-indigo-500">LenSymphony</span>
        </h1>
        <p class="text-lg md:text-xl text-gray-400 max-w-2xl mx-auto mb-8">
            Créez, orchestrez et partagez vos arrangements musicaux avec une communauté passionnée.
        </p>

        @guest
            <div class="flex justify-center gap-4 flex-wrap">
                <a href="/partitions" class="bg-indigo-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-indigo-700 transition shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                    Découvrir les partitions
                </a>

            </div>
        @else
            <div class="flex justify-center gap-4 flex-wrap">
                <a href="/partitions" class="bg-indigo-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-indigo-700 transition shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                    Voir les partitions
                </a>



                @if(in_array(auth()->user()->role, ['admin', 'arrangeur'], true))
                    <a href="/partitions/create" class="bg-gray-700 text-gray-200 border border-gray-600 px-8 py-3 rounded-xl font-bold hover:bg-gray-600 transition shadow-sm">
                        Nouvelle partition
                    </a>
                @endif
            </div>
        @endguest
    </section>

    <section class="mb-20">
        <div class="flex justify-between items-end mb-8 border-b border-gray-700 pb-4">
            <h2 class="text-3xl font-bold text-white">Partitions populaires</h2>
            <a href="/partitions" class="text-indigo-400 font-semibold hover:text-indigo-300 text-sm">Voir tout →</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($partitions as $partition)
                <x-partition-card :partition="[
                    'id' => $partition->id,
                    'titre' => $partition->title,
                    'compositeur' => $partition->composer,
                    'genre' => $partition->genre,
                    'date' => $partition->created_at->format('d M Y'),
                    'user_id' => $partition->user_id,
                    'arrangements_count' => $partition->arrangements_count,
                    'is_recent' => $partition->created_at->diffInDays(now()) <= 7,
                    'gradient' => 'linear-gradient(135deg, #10b981 0%, #34d399 100%)'
                ]" />
            @endforeach
        </div>
    </section>

    <section class="mb-12">
        <div class="flex justify-between items-end mb-8 border-b border-gray-700 pb-4">
            <h2 class="text-3xl font-bold text-white">Arrangements à la une</h2>
            <a href="/arrangements" class="text-indigo-400 font-semibold hover:text-indigo-300 text-sm">Voir tout →</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @foreach($arrangements as $arrangement)
                <x-arrangement-card :arrangement="[
                    'nom' => $arrangement->title,
                    'partition' => $arrangement->partition?->title ?? 'Partition inconnue',
                    'arranger' => $arrangement->user?->username ?? 'Anonyme',
                    'likes_count' => $arrangement->votes()->where('value', 1)->count(),
                    'dislikes_count' => $arrangement->votes()->where('value', -1)->count(),
                    'comments_count' => $arrangement->comments()->count(),
                    'note_moyenne' => $arrangement->votes()->avg('note') ?? 0,
                    'fichier_audio' => $arrangement->file_audio ? true : false
                ]" />
            @endforeach
        </div>
    </section>
</x-layout>
