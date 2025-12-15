@extends('layout.app')

@section('title', 'À propos')

@section('content')
    {{-- En-tête --}}
    <div class="text-center max-w-3xl mx-auto py-12 px-4">
        <h1 class="text-4xl font-extrabold text-white mb-6">
            À propos de <span class="text-indigo-500">LenSymphony</span>
        </h1>
        <p class="text-xl text-gray-400 leading-relaxed">
            Née d'une passion pour la musique et l'informatique, LenSymphony est une plateforme conçue pour simplifier la vie des musiciens et arrangeurs.
        </p>
    </div>

    {{-- Section : Notre Mission (Carte large) --}}
    <section class="max-w-5xl mx-auto mb-16 px-4">
        <div class="bg-gray-800 border border-gray-700 rounded-2xl p-8 md:p-12 shadow-lg">
            <h2 class="text-2xl font-bold text-white mb-4">Notre Mission</h2>
            <p class="text-gray-300 mb-6 leading-relaxed">
                Dans un orchestre ou un groupe, la gestion des partitions devient vite un chaos : feuilles volantes, versions obsolètes, annotations perdues...
            </p>
            <p class="text-gray-300 leading-relaxed">
                <strong>LenSymphony</strong> centralise tout. Nous permettons aux compositeurs de déposer leurs œuvres, aux arrangeurs de proposer des versions adaptées, et aux musiciens de trouver exactement ce qu'ils cherchent. C'est le lien numérique entre votre pupitre et la communauté.
            </p>
        </div>
    </section>

    {{-- Section : Les Piliers (Grille de 3) --}}
    <section class="max-w-6xl mx-auto px-4 mb-20">
        <h2 class="text-3xl font-bold text-white text-center mb-10">Pourquoi LenSymphony ?</h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            {{-- Carte 1 --}}
            <div class="bg-gray-800 border border-gray-700 rounded-xl p-6 hover:-translate-y-1 transition duration-300">
                <div class="w-12 h-12 bg-indigo-900/50 text-indigo-400 rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-white mb-2">Centralisation</h3>
                <p class="text-gray-400 text-sm">
                    Fini les e-mails perdus. Retrouvez toutes vos partitions et arrangements au même endroit, accessibles partout.
                </p>
            </div>

            {{-- Carte 2 --}}
            <div class="bg-gray-800 border border-gray-700 rounded-xl p-6 hover:-translate-y-1 transition duration-300">
                <div class="w-12 h-12 bg-purple-900/50 text-purple-400 rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-white mb-2">Communauté</h3>
                <p class="text-gray-400 text-sm">
                    Échangez avec d'autres musiciens, notez les arrangements et proposez vos propres versions.
                </p>
            </div>

            {{-- Carte 3 --}}
            <div class="bg-gray-800 border border-gray-700 rounded-xl p-6 hover:-translate-y-1 transition duration-300">
                <div class="w-12 h-12 bg-emerald-900/50 text-emerald-400 rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-white mb-2">Simplicité</h3>
                <p class="text-gray-400 text-sm">
                    Une interface épurée, sombre pour ne pas fatiguer les yeux, pensée par des développeurs musiciens.
                </p>
            </div>
        </div>
    </section>

    {{-- Section : Contexte Projet --}}
    <section class="max-w-3xl mx-auto text-center border-t border-gray-700 pt-12 px-4">
        <p class="text-sm font-semibold text-indigo-400 uppercase tracking-wider mb-2">Le contexte</p>
        <h2 class="text-2xl font-bold text-white mb-4">Un projet étudiant</h2>
        <p class="text-gray-400 mb-8">
            Ce site a été réalisé dans le cadre de la SAÉ S3.A.01 à l'<strong>IUT de Lens</strong> (Département Informatique). Il représente l'aboutissement de notre apprentissage en développement web Laravel.
        </p>
        <a href="/contact" class="inline-block bg-white text-gray-900 font-bold px-8 py-3 rounded-lg hover:bg-gray-100 transition shadow-md">
            Nous contacter
        </a>
    </section>
@endsection
