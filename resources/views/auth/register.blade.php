<x-layout title="Inscription">
    <div class="max-w-md mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10">
            <h1 class="text-3xl font-extrabold text-white sm:text-4xl tracking-tight">
                Rejoignez LenSymphony
            </h1>
            <p class="mt-4 text-lg text-gray-400">
                Créez votre compte pour partager et gérer vos partitions.
            </p>
        </div>

        <div class="bg-gray-800 py-8 px-4 shadow-lg sm:rounded-xl sm:px-10 border border-gray-700">
            @if ($errors->any())
                <div class="mb-4 bg-red-900/50 border border-red-500 text-red-200 px-4 py-3 rounded relative" role="alert">
                    @foreach ($errors->all() as $error)
                        <div class="block sm:inline">{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('register') }}" enctype="multipart/form-data" method="POST" class="space-y-6">
                @csrf

                <div>
                    <label for="username" class="block text-sm font-medium text-gray-300">
                        Nom d'utilisateur
                    </label>
                    <div class="mt-1">
                        <input id="username" name="username" type="text" required autofocus
                               class="appearance-none block w-full px-3 py-2 border border-gray-600 rounded-lg shadow-sm bg-gray-700 text-white placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm transition duration-200"
                               placeholder="Votre pseudo">
                    </div>
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-300">
                        Adresse email
                    </label>
                    <div class="mt-1">
                        <input id="email" name="email" type="email" autocomplete="email" required
                               class="appearance-none block w-full px-3 py-2 border border-gray-600 rounded-lg shadow-sm placeholder-gray-500 bg-gray-700 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm transition duration-200"
                               placeholder="vous@exemple.com">
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-300">
                        Mot de passe
                    </label>
                    <div class="mt-1">
                        <input id="password" name="password" type="password" required
                               class="appearance-none block w-full px-3 py-2 border border-gray-600 rounded-lg shadow-sm placeholder-gray-500 bg-gray-700 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm transition duration-200"
                               placeholder="••••••••">
                    </div>
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-300">
                        Confirmer le mot de passe
                    </label>
                    <div class="mt-1">
                        <input id="password_confirmation" name="password_confirmation" type="password" required
                               class="appearance-none block w-full px-3 py-2 border border-gray-600 rounded-lg shadow-sm placeholder-gray-500 bg-gray-700 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm transition duration-200"
                               placeholder="••••••••">
                    </div>
                </div>

                <div>
                    <label for="avatar" class="block text-sm font-medium text-gray-300">
                        Avatar (optionnel)
                    </label>
                    <div class="mt-1">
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

                <div>
                    <button type="submit" class="w-full flex justify-center py-2.5 px-4 border border-transparent rounded-lg shadow-sm text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-200 transform hover:-translate-y-0.5">
                        S'inscrire
                    </button>
                </div>
            </form>

            <div class="mt-6">
                <div class="relative">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-600"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-2 bg-gray-800 text-gray-400">
                            Déjà inscrit ?
                        </span>
                    </div>
                </div>

                <div class="mt-6 text-center">
                    <a href="/login" class="font-medium text-indigo-400 hover:text-indigo-300 transition">
                        Se connecter à son compte
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-layout>
