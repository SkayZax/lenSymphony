<x-layout title="Nouvelle Partition">
    <div class="max-w-3xl mx-auto py-12 px-4">
        <div class="mb-10 text-center">
            <h1 class="text-3xl font-bold text-white">Ajouter une partition</h1>
            <p class="text-gray-400 mt-2">Partagez votre œuvre MusicXML avec la communauté.</p>
        </div>

        <div class="bg-gray-800 rounded-xl border border-gray-700 p-8 shadow-lg">
            <form action="/partitions" method="POST" enctype="multipart/form-data">
                @csrf

                <x-partitions-form/>

                <div class="flex flex-col sm:flex-row items-center justify-end gap-4 pt-6 mt-6 border-t border-gray-700">
                    <a href="/partitions" class="text-gray-400 hover:text-white font-medium text-sm transition order-last sm:order-first">
                        Annuler
                    </a>

                    <button type="submit" name="action" value="save"
                            class="bg-gray-700 hover:bg-gray-600 text-white px-6 py-2.5 rounded-lg font-bold shadow-md transition transform hover:-translate-y-0.5 border border-gray-600">
                        Publier
                    </button>

                    <button type="submit" name="action" value="save_and_arrange"
                            class="flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2.5 rounded-lg font-bold shadow-md transition transform hover:-translate-y-0.5">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                        Publier & Ajouter un arrangement
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layout>
