<x-layout title="Supprimer mon compte">
    <div class="max-w-md mx-auto py-16 px-4">

        <div class="bg-gray-800 border border-red-700 rounded-2xl p-8 shadow-xl">

            <h1 class="text-3xl font-extrabold text-red-500 mb-6 text-center">
                Suppression du compte
            </h1>

            <p class="text-gray-300 text-center mb-8">
                Cette action est <strong>irréversible</strong>.
                Veuillez confirmer votre mot de passe.
            </p>

            @if(session('status'))
                <div class="mb-4 text-red-400 text-sm text-center">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('profile.delete') }}" class="space-y-6">
                @csrf
                @method('DELETE')

                <div>
                    <label class="block text-sm text-gray-300 mb-2">
                        Mot de passe
                    </label>
                    <input type="password" name="password" required
                           class="w-full px-4 py-3 rounded-lg bg-gray-700 text-white
                                  border border-gray-600 focus:ring-2 focus:ring-red-500">
                </div>

                <div class="text-right">
                    <a href="{{ route('password.request') }}"
                       class="text-sm text-indigo-400 hover:text-indigo-300">
                        Mot de passe oublié ?
                    </a>
                </div>

                <button type="submit"
                        class="w-full py-3 rounded-lg font-bold
                               bg-red-600 hover:bg-red-700 text-white transition">
                    Supprimer définitivement mon compte
                </button>
            </form>

            <div class="mt-6 text-center">
                <a href="{{ route('profile') }}"
                   class="text-sm text-gray-400 hover:text-gray-200">
                    Annuler et revenir au profil
                </a>
            </div>

        </div>
    </div>
</x-layout>
