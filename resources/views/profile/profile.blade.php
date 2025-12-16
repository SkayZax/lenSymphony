<x-layout title="Mon Profil">
    <div class="max-w-4xl mx-auto py-12 px-4">
        {{-- Le contrôleur est responsable de passer la variable $user --}}

        <div class="text-center mb-12">
            <h1 class="text-4xl font-extrabold text-white sm:text-5xl tracking-tight">
                Profil de <span class="text-indigo-500">{{ $user->username }}</span>
            </h1>
            <p class="mt-4 text-lg text-gray-400">
                Gérez vos informations et votre activité sur LenSymphony.
            </p>
        </div>

        {{-- Section Modification du Profil --}}
        <div class="bg-gray-800 border border-gray-700 rounded-2xl p-8 md:p-12 shadow-xl mb-12">
            <h2 class="text-2xl font-bold text-white mb-6 border-b border-gray-700 pb-3">Informations Personnelles</h2>

            {{-- AFFICHAGE DES ERREURS DE VALIDATION --}}
            @if ($errors->any())
                <div class="mb-6 bg-red-900/50 border border-red-500 text-red-200 px-4 py-3 rounded relative" role="alert">
                    <strong class="font-bold">Erreur de validation !</strong>
                    <ul class="mt-2 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            {{-- FIN AFFICHAGE DES ERREURS --}}

            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                {{-- Avatar --}}
                <div class="flex items-center space-x-6">

                    <img src="{{ asset('storage/' . (Auth::user()->avatar ?? 'avatars/default_1.png')) }}"  class="w-20 h-20 rounded-full object-cover " alt="Avatar par défaut">

                    <div>
                        <label for="avatar" class="block text-sm font-medium text-gray-300 mb-2">
                            Changer d'avatar
                        </label>
                        <input id="avatar" name="avatar" type="file" accept="image/png,image/jpeg"
                               class="block w-full text-sm text-gray-400 file:mr-4 file:py-2 file:px-4
                                      file:rounded-lg file:border-0
                                      file:text-sm file:font-semibold
                                      file:bg-indigo-600 file:text-white
                                      hover:file:bg-indigo-700
                                      cursor-pointer file:cursor-pointer
                        ">
                    </div>
                </div>

                {{-- Nom d'utilisateur --}}
                <div>
                    <label for="username" class="block text-sm font-medium text-gray-300">
                        Nom d'utilisateur
                    </label>
                    <div class="mt-1">
                        <input id="username" name="username" type="text" value="{{ old('username', $user->username) }}" required
                               class="appearance-none block w-full px-4 py-3 border border-gray-600 rounded-lg shadow-sm bg-gray-700 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-200"
                               placeholder="Votre pseudo">
                    </div>
                </div>

                {{-- Adresse email --}}
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-300">
                        Adresse email
                    </label>
                    <div class="mt-1">
                        <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" autocomplete="email" required
                               class="appearance-none block w-full px-4 py-3 border border-gray-600 rounded-lg shadow-sm placeholder-gray-500 bg-gray-700 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-200"
                               placeholder="vous@exemple.com">
                    </div>
                </div>

                {{-- Mot de passe (Placeholder) --}}
                <div>
                    <h3 class="text-sm font-medium text-gray-300 mb-2">Mot de passe</h3>
                    <a href="{{ route('password.change') }}"
                       class="text-indigo-400 hover:text-indigo-300 transition text-sm">
                        Changer mon mot de passe
                    </a>
                </div>

                <div>
                    <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-base font-bold text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-200 transform hover:-translate-y-0.5">
                        Enregistrer les modifications
                    </button>
                </div>

                {{-- Zone danger --}}
                <div class="mt-12 bg-red-900/20 border border-red-700 rounded-2xl p-8">
                    <h2 class="text-2xl font-bold text-red-400 mb-4">
                        Zone dangereuse
                    </h2>

                    <p class="text-gray-300 mb-6">
                        La suppression de votre compte est <strong>définitive</strong>.
                        Toutes vos données seront supprimées.
                    </p>

                    <a href="{{ route('profile.delete.confirm') }}"
                       class="inline-flex items-center px-6 py-3 rounded-lg font-bold
                        bg-red-600 hover:bg-red-700 text-white transition">
                        Supprimer mon profil
                    </a>
                </div>
            </form>
        </div>

        {{-- Section Activité (Placeholders) --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="bg-gray-800 border border-gray-700 rounded-2xl p-8 shadow-md">
                <h2 class="text-2xl font-bold text-white mb-4 border-b border-gray-700 pb-3">Mes Contributions</h2>
                <ul class="space-y-4 text-gray-300">
                    {{-- Vous pouvez remplacer X et Y par les comptes réels une fois la base de données liée --}}
                    <li><span class="font-semibold text-indigo-400">Partitions publiées :</span> X partitions (À venir...)</li>
                    <li><span class="font-semibold text-indigo-400">Arrangements proposés :</span> Y arrangements (À venir...)</li>
                    <li><span class="font-semibold text-indigo-400">Inscrit depuis :</span> {{ $user->created_at->translatedFormat('j F Y') }}</li>
                </ul>
            </div>
            <div class="bg-gray-800 border border-gray-700 rounded-2xl p-8 shadow-md">
                <h2 class="text-2xl font-bold text-white mb-4 border-b border-gray-700 pb-3">Mes Interactions</h2>
                <div class="space-y-4 text-gray-400">
                    <p>La gestion de vos **commentaires** et de vos **notes (likes/dislikes)** sera ajoutée ultérieurement dans cet espace.</p>
                    <p class="text-sm italic">Fonctionnalités en cours de développement.</p>
                </div>
            </div>
        </div>

    </div>
</x-layout>
