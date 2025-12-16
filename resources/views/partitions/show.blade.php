<x-layout title="Symphonie No. 9 - Beethoven">

    <div class="max-w-7xl mx-auto mb-12">

        <div class="mb-8">
            <a href="/partitions" class="inline-flex items-center text-sm text-gray-400 hover:text-white transition mb-4">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Retour aux partitions
            </a>

            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <h1 class="text-4xl font-extrabold text-white tracking-tight mb-2">
                        Symphonie No. 9 (Ode à la Joie)
                    </h1>
                    <h2 class="text-xl text-indigo-400 font-medium">
                        Ludwig van Beethoven
                    </h2>
                </div>
                <div class="flex items-center gap-3">
                    <span class="px-3 py-1 rounded-full text-sm font-medium bg-gray-700 text-gray-300 border border-gray-600">
                        Classique
                    </span>
                    <span class="px-3 py-1 rounded-full text-sm font-medium bg-gray-700 text-gray-300 border border-gray-600">
                        Orchestre
                    </span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <div class="lg:col-span-2 space-y-8">

                <div class="bg-gray-800 rounded-xl border border-gray-700 overflow-hidden shadow-lg relative group h-96 flex items-center justify-center bg-gradient-to-br from-indigo-900/50 to-gray-900">
                    <div class="text-center">
                        <svg class="w-20 h-20 text-gray-600 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        <span class="text-gray-500 font-medium">Aperçu PDF (Première page)</span>
                    </div>

                    <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition flex items-center justify-center backdrop-blur-sm">
                        <button class="px-6 py-3 bg-white text-gray-900 rounded-full font-bold shadow-xl transform scale-95 group-hover:scale-100 transition">
                            Voir le PDF complet
                        </button>
                    </div>
                </div>

                <div class="bg-gray-800 rounded-xl border border-gray-700 p-8">
                    <h3 class="text-xl font-bold text-white mb-4">Description</h3>
                    <div class="prose prose-invert max-w-none text-gray-400">
                        <p>
                            La Symphonie n° 9, op. 125, de Ludwig van Beethoven est une symphonie chorale, la dernière symphonie complète du compositeur allemand. C'est l'une des œuvres les plus connues du répertoire occidental.
                        </p>
                        <p class="mt-4">
                            Cette partition correspond au 4ème mouvement, incluant le célèbre thème de l'Ode à la Joie.
                        </p>
                    </div>
                </div>

                <div class="pt-8 border-t border-gray-700">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-2xl font-bold text-white">
                            Liste des arrangements <span class="text-gray-500 text-lg font-normal">(2)</span>
                        </h3>

                        <a href="#" class="text-sm bg-gray-700 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition border border-gray-600">
                            + Proposer un arrangement
                        </a>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <x-partition-card :partition="[
                            'id' => 101,
                            'titre' => 'Version Piano Solo (Facile)',
                            'compositeur' => 'Ludwig van Beethoven',
                            'genre' => 'Piano Solo',
                            'date' => '12 Déc 2024',
                            'user_id' => 2,
                            'arrangements_count' => 0,
                            'is_recent' => false,
                            'gradient' => 'linear-gradient(135deg, #4f46e5 0%, #3730a3 100%)'
                        ]" />

                        <x-partition-card :partition="[
                            'id' => 102,
                            'titre' => 'Quatuor à cordes',
                            'compositeur' => 'Ludwig van Beethoven',
                            'genre' => 'Chambre',
                            'date' => '10 Jan 2025',
                            'user_id' => 3,
                            'arrangements_count' => 0,
                            'is_recent' => true,
                            'gradient' => 'linear-gradient(135deg, #059669 0%, #065f46 100%)'
                        ]" />

                    </div>
                </div>
            </div>


            <div class="space-y-6">



                <div class="bg-gray-800 rounded-xl border border-gray-700 p-6">
                    <h4 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-6">Informations</h4>

                    <ul class="space-y-4">
                        <li class="flex justify-between items-center pb-4 border-b border-gray-700 last:border-0 last:pb-0">
                            <span class="text-gray-400">Date d'ajout</span>
                            <span class="font-medium text-white">15 Jan 2024</span>
                        </li>
                        <li class="flex justify-between items-center pb-4 border-b border-gray-700 last:border-0 last:pb-0">
                            <span class="text-gray-400">Date de modification</span>
                            <span class="font-medium text-white">20 Fév 2024</span>
                        </li>
                        <li class="flex justify-between items-center pb-4 border-b border-gray-700 last:border-0 last:pb-0">
                            <span class="text-gray-400">Popularité</span>
                            <div class="flex items-center gap-1 text-yellow-500">
                                <span class="font-bold text-white mr-1">4.8/5</span>
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                <span class="text-gray-500 text-xs ml-1">(1.2k vues)</span>
                            </div>
                        </li>
                        <li class="flex justify-between items-center pb-4 border-b border-gray-700 last:border-0 last:pb-0">
                            <span class="text-gray-400">Ajouté par</span>
                            <a href="#" class="font-medium text-indigo-400 hover:text-indigo-300">
                                LenSymphony Admin
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="bg-gray-800 rounded-xl border border-gray-700 p-6">
                    <h4 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-4">Administration</h4>
                    <div class="flex gap-3">
                        <button class="flex-1 py-2 bg-gray-700 hover:bg-gray-600 text-white text-center rounded-lg font-medium transition border border-gray-600">
                            Modifier
                        </button>
                        <button class="flex-1 py-2 bg-red-900/20 hover:bg-red-900/40 text-red-400 hover:text-red-300 border border-red-900/30 rounded-lg font-medium transition">
                            Supprimer
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout>
