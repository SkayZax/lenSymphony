<x-layout title="Mon Profil">
    <div class="max-w-4xl mx-auto py-6 px-4">
        {{-- Le contrôleur est responsable de passer la variable $user --}}

        <div class="text-center mb-6">
            <h1 class="text-3xl font-extrabold text-white sm:text-4xl tracking-tight">
                Profil de <span class="text-indigo-500">{{ $user->username }}</span>
            </h1>
            <p class="mt-2 text-md text-gray-400">
                Gérez vos informations et votre activité sur LenSymphony.
            </p>
        </div>

        {{-- Section Modification du Profil --}}
        <div class="bg-gray-800 border border-gray-700 rounded-2xl p-6 md:p-8 shadow-xl mb-8">
            <h2 class="text-xl font-bold text-white mb-4 border-b border-gray-700 pb-2">Informations Personnelles</h2>

            {{-- AFFICHAGE DES ERREURS DE VALIDATION --}}
            @if ($errors->any())
                <div class="mb-4 bg-red-900/50 border border-red-500 text-red-200 px-3 py-2 rounded relative" role="alert">
                    <strong class="font-bold">Erreur de validation !</strong>
                    <ul class="mt-1 list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            {{-- FIN AFFICHAGE DES ERREURS --}}

            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf

                {{-- Avatar --}}
                <div class="flex items-center space-x-4">
                    <img src="{{ asset('storage/' . (Auth::user()->avatar ?? 'avatars/default_1.png')) }}" class="w-16 h-16 rounded-full object-cover" alt="Avatar par défaut">

                    <div>
                        <label for="avatar" class="block text-sm font-medium text-gray-300 mb-1">
                            Changer d'avatar
                        </label>
                        <input id="avatar" name="avatar" type="file" accept="image/png,image/jpeg"
                               class="block w-full text-sm text-gray-400 file:mr-3 file:py-1 file:px-3
                                      file:rounded-lg file:border-0
                                      file:text-sm file:font-semibold
                                      file:bg-indigo-600 file:text-white
                                      hover:file:bg-indigo-700
                                      cursor-pointer file:cursor-pointer">
                    </div>
                </div>

                {{-- Nom d'utilisateur --}}
                <div>
                    <label for="username" class="block text-sm font-medium text-gray-300">Nom d'utilisateur</label>
                    <input id="username" name="username" type="text" value="{{ old('username', $user->username) }}" required
                           class="mt-1 block w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-700 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-200"
                           placeholder="Votre pseudo">
                </div>

                {{-- Email --}}
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-300">Adresse email</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" autocomplete="email" required
                           class="mt-1 block w-full px-3 py-2 border border-gray-600 rounded-lg bg-gray-700 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition duration-200"
                           placeholder="vous@exemple.com">
                </div>

                {{-- Mot de passe --}}
                <div>
                    <h3 class="text-sm font-medium text-gray-300 mb-1">Mot de passe</h3>
                    <a href="{{ route('password.change') }}" class="text-indigo-400 hover:text-indigo-300 text-sm transition">
                        Changer mon mot de passe
                    </a>
                </div>

                <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-lg shadow-sm text-base font-bold text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-200 transform hover:-translate-y-0.5">
                    Enregistrer les modifications
                </button>

                {{-- Zone danger --}}
                <div class="mt-6 bg-red-900/20 border border-red-700 rounded-2xl p-4">
                    <h2 class="text-xl font-bold text-red-400 mb-2">Zone dangereuse</h2>
                    <p class="text-gray-300 mb-4 text-sm">
                        La suppression de votre compte est <strong>définitive</strong>.
                        Toutes vos données seront supprimées.
                    </p>
                    <a href="{{ route('profile.delete.confirm') }}" class="inline-flex items-center px-4 py-2 rounded-lg font-bold bg-red-600 hover:bg-red-700 text-white transition text-sm">
                        Supprimer mon profil
                    </a>
                </div>
            </form>
        </div>

        {{-- Section Activité --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-gray-800 border border-gray-700 rounded-2xl p-6 shadow-md">
                <h2 class="text-xl font-bold text-white mb-3 border-b border-gray-700 pb-2">Mes Contributions</h2>
                <ul class="space-y-2 text-gray-300 text-sm">
                    <li><span class="font-semibold text-indigo-400">Partitions publiées :</span> X partitions (À venir...)</li>
                    <li><span class="font-semibold text-indigo-400">Arrangements proposés :</span> Y arrangements (À venir...)</li>
                    <li><span class="font-semibold text-indigo-400">Inscrit depuis :</span> {{ $user->created_at->translatedFormat('j F Y') }}</li>
                </ul>
            </div>
            {{-- Section Commentaires --}}
            <div class="mt-8">
                <h2 class="text-xl font-bold text-white mb-4">Mes Commentaires</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @forelse ($comments as $comment)
                        <x-comment-card :comment="$comment" />
                    @empty
                        <p class="text-gray-400">Vous n'avez pas encore posté de commentaires.</p>
                    @endforelse
                </div>
            </div>
        </div>

    </div>
</x-layout>
