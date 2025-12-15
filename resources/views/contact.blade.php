<x-layout title="Contact">
    <div class="max-w-2xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10">
            <h1 class="text-3xl font-extrabold text-white sm:text-4xl tracking-tight">
                Contactez-nous
            </h1>
            <p class="mt-4 text-lg text-gray-400">
                Une question sur une partition ou un arrangement ? N'hésitez pas à nous envoyer un message.
            </p>
        </div>

        <div class="bg-gray-800 py-8 px-4 shadow-lg sm:rounded-xl sm:px-10 border border-gray-700">
            <form action="#" method="POST" class="space-y-6">
                @csrf
                <div>
                    <button type="submit" class="w-full flex justify-center py-2.5 px-4 border border-transparent rounded-lg shadow-sm text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition duration-200 transform hover:-translate-y-0.5">
                        Envoyer le message
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-layout>
