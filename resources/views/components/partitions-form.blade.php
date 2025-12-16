@props(['partition' => null])

<div class="space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label for="title" class="block text-sm font-medium text-gray-300 mb-1">Titre de l'œuvre</label>
            <input type="text" name="title" id="title" required maxlength="50"
                   value="{{ old('title', $partition->title ?? '') }}"
                   class="w-full bg-gray-900 border border-gray-600 rounded-lg px-4 py-2.5 text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                   placeholder="Ex: Clair de Lune">
            <p class="text-xs text-gray-500 mt-1 text-right">Max 50 caractères</p>
        </div>

        <div>
            <label for="composer" class="block text-sm font-medium text-gray-300 mb-1">Compositeur</label>
            <input type="text" name="composer" id="composer" required maxlength="50"
                   value="{{ old('composer', $partition->composer ?? '') }}"
                   class="w-full bg-gray-900 border border-gray-600 rounded-lg px-4 py-2.5 text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                   placeholder="Ex: Claude Debussy">
            <p class="text-xs text-gray-500 mt-1 text-right">Max 50 caractères</p>
        </div>
    </div>

    <div>
        <label for="genre" class="block text-sm font-medium text-gray-300 mb-1">Genre musical</label>
        <input type="text" name="genre" id="genre" required maxlength="20"
               value="{{ old('genre', $partition->genre ?? '') }}"
               class="w-full bg-gray-900 border border-gray-600 rounded-lg px-4 py-2.5 text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
               placeholder="Ex: Classique">
        <p class="text-xs text-gray-500 mt-1 text-right">Max 20 caractères</p>
    </div>


    <div>
        <label for="description" class="block text-sm font-medium text-gray-300 mb-1">Description (Optionnel)</label>
        <textarea name="description" id="description" rows="4" maxlength="500"
                  class="w-full bg-gray-900 border border-gray-600 rounded-lg px-4 py-2.5 text-white focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition"
                  placeholder="Quelques mots sur cet arrangement...">{{ old('description', $partition->description ?? '') }}</textarea>
        <p class="text-xs text-gray-500 mt-1 text-right">Max 500 caractères</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <div class="border-2 border-dashed border-gray-600 rounded-lg p-6 text-center hover:border-indigo-500 transition cursor-pointer bg-gray-900/50 relative group h-full flex flex-col justify-center">
                <input type="file" name="image" id="image" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" accept="image/*">
                <div class="pointer-events-none">
                    <svg class="w-8 h-8 text-gray-400 mx-auto mb-2 group-hover:text-indigo-400 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    <span class="block text-sm font-medium text-gray-300">Image de couverture</span>
                    <span class="block text-xs text-gray-500 mt-1">JPG, PNG (Optionnel)</span>
                </div>
            </div>
            @if($partition && $partition->image)
                <p class="text-xs text-green-400 mt-2 text-center">Une image est déjà présente</p>
            @endif
        </div>

        <div>
            <div class="border-2 border-dashed border-gray-600 rounded-lg p-6 text-center hover:border-indigo-500 transition cursor-pointer bg-gray-900/50 relative group h-full flex flex-col justify-center">
                <input type="file" name="file_path" id="file_path" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer"
                       accept=".musicxml,.xml,.mxl"
                    {{ $partition ? '' : 'required' }}>

                <div class="pointer-events-none">
                    <svg class="w-8 h-8 text-gray-400 mx-auto mb-2 group-hover:text-indigo-400 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    <span class="block text-sm font-medium text-gray-300">Fichier MusicXML</span>
                    <span class="block text-xs text-gray-500 mt-1">
                        Format .musicxml, .xml, .mxl
                        @if(!$partition) (Requis) @else (Optionnel si inchangé) @endif
                    </span>
                </div>
            </div>
            @if($partition && $partition->file_path)
                <p class="text-xs text-green-400 mt-2 text-center">Fichier actuel sauvegardé</p>
            @endif
        </div>
    </div>
</div>
