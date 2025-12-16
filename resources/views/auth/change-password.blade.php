<x-layout title="Changer le mot de passe">
    <div class="max-w-xl mx-auto py-12 px-4">

        <div class="text-center mb-10">
            <h1 class="text-3xl font-extrabold text-white tracking-tight">
                Changer le mot de passe
            </h1>
            <p class="mt-3 text-gray-400">
                Pour votre sécurité, saisissez votre mot de passe actuel.
            </p>
        </div>

        {{-- Messages --}}
        @if (session('status'))
            <div class="mb-6 bg-green-900/50 border border-green-500 text-green-200 px-4 py-3 rounded">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 bg-red-900/50 border border-red-500 text-red-200 px-4 py-3 rounded">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('password.change.update') }}" class="space-y-6">
            @csrf

            {{-- Mot de passe actuel --}}
            <div>
                <label class="block text-sm font-medium text-gray-300">
                    Mot de passe actuel
                </label>
                <input type="password" name="current_password" required
                       class="mt-1 block w-full px-4 py-3 rounded-lg bg-gray-700 border border-gray-600
                              text-white focus:ring-indigo-500 focus:border-indigo-500">
            </div>

            {{-- Nouveau mot de passe --}}
            <div>
                <label class="block text-sm font-medium text-gray-300">
                    Nouveau mot de passe
                </label>
                <input type="password" name="password" required
                       class="mt-1 block w-full px-4 py-3 rounded-lg bg-gray-700 border border-gray-600
                              text-white focus:ring-indigo-500 focus:border-indigo-500">
            </div>

            {{-- Confirmation --}}
            <div>
                <label class="block text-sm font-medium text-gray-300">
                    Confirmer le nouveau mot de passe
                </label>
                <input type="password" name="password_confirmation" required
                       class="mt-1 block w-full px-4 py-3 rounded-lg bg-gray-700 border border-gray-600
                              text-white focus:ring-indigo-500 focus:border-indigo-500">
            </div>

            <button type="submit"
                    class="w-full py-3 rounded-lg bg-indigo-600 text-white font-bold
                           hover:bg-indigo-700 transition">
                Mettre à jour le mot de passe
            </button>
        </form>

        <div class="text-center mt-6">
            <a href="{{ route('profile') }}" class="text-sm text-gray-400 hover:text-gray-300">
                ← Retour au profil
            </a>
        </div>
    </div>
</x-layout>
