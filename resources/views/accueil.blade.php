@extends('layout.app')

@section('title', 'Accueil')

@section('content')
    <section class="text-center py-20 bg-gray-800 border border-gray-700 rounded-3xl mb-16 px-4 shadow-lg">
        <h1 class="text-4xl md:text-6xl font-extrabold text-white mb-6 tracking-tight">
            Bienvenue sur <span class="text-indigo-500">LenSymphony</span>
        </h1>
        <p class="text-lg md:text-xl text-gray-400 max-w-2xl mx-auto mb-8">
            Créez, orchestrez et partagez vos arrangements musicaux avec une communauté passionnée.
        </p>
        <div class="flex justify-center gap-4">
            <a href="/partitions" class="bg-indigo-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-indigo-700 transition shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                Découvrir les partitions
            </a>
            <a href="/a_propos" class="bg-gray-700 text-gray-200 border border-gray-600 px-8 py-3 rounded-xl font-bold hover:bg-gray-600 transition shadow-sm">
                En savoir plus
            </a>
        </div>
    </section>

    <section class="mb-20">
        <div class="flex justify-between items-end mb-8 border-b border-gray-700 pb-4">
            <h2 class="text-3xl font-bold text-white">Partitions Populaires</h2>
            <a href="/partitions" class="text-indigo-400 font-semibold hover:text-indigo-300 text-sm">Voir tout →</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <x-partition-card />

            <x-partition-card :partition="[
                'titre' => 'Nocturne en Si bémol',
                'compositeur' => 'Frédéric Chopin',
                'genre' => 'Romantique',
                'date' => '12 Fév 2023',
                'arrangements_count' => 8,
                'is_recent' => true,
                'gradient' => 'linear-gradient(135deg, #10b981 0%, #34d399 100%)'
            ]" />

            <x-partition-card :partition="[
                'titre' => 'Le Carnaval des Animaux',
                'compositeur' => 'Camille Saint-Saëns',
                'genre' => 'Classique',
                'date' => '05 Jan 2024',
                'arrangements_count' => 12,
                'is_trending' => true,
                'gradient' => 'linear-gradient(135deg, #ec4899 0%, #f472b6 100%)'
            ]" />
        </div>
    </section>

    <section class="mb-12">
        <h2 class="text-3xl font-bold text-white mb-8 border-b border-gray-700 pb-4">Arrangements à la Une</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <x-arrangement-card />

            <x-arrangement-card :arrangement="[
                'nom' => 'Fantaisie en Sol Mineur',
                'arranger' => 'Jean-Michel Jarre',
                'likes_count' => 128,
                'dislikes_count' => 2,
                'comments_count' => 45,
                'note_moyenne' => 4.8,
                'fichier_audio' => true
            ]" />
        </div>
    </section>
@endsection
