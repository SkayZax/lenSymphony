<x-layout :title="'Modifier : ' . $partition->title">
    <div class="max-w-3xl mx-auto py-12 px-4">
        <div class="mb-10 text-center">
            <h1 class="text-3xl font-bold text-white">Modifier la partition</h1>
            <p class="text-gray-400 mt-2">Mettez à jour les informations ou remplacez les fichiers.</p>
        </div>

        <div class="bg-gray-800 rounded-xl border border-gray-700 p-8 shadow-lg">
            <form action="/partitions/{{ $partition->id }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')


                <x-partitions-form :partition="$partition" />

                <div class="flex items-center justify-end gap-4 pt-6 mt-6 border-t border-gray-700">
                    <a href="/partitions/{{ $partition->id }}" class="text-gray-400 hover:text-white font-medium text-sm transition">
                        Annuler
                    </a>
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2.5 rounded-lg font-bold shadow-md transition transform hover:-translate-y-0.5">
                        Enregistrer les modifications
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layout>
