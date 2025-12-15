<footer class="bg-gray-800 text-white py-12 px-8 mt-16">
    <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">

        <div class="space-y-4">
            <h3 class="mb-4 text-xl text-indigo-400 font-semibold">LenSymphony</h3>
            <p class="text-gray-400 leading-relaxed">Plateforme collaborative de gestion et d'orchestration de partitions musicales.</p>
            <div class="footer-logo">
                <svg viewBox="0 0 24 24" fill="currentColor" class="w-12 h-12 text-indigo-400 mt-4">
                    <path d="M12 3v10.55c-.59-.34-1.27-.55-2-.55-2.21 0-4 1.79-4 4s1.79 4 4 4 4-1.79 4-4V7h4V3h-6z"/>
                </svg>
            </div>
        </div>

        <div>
            <h3 class="mb-4 text-xl text-indigo-400 font-semibold">Navigation</h3>
            <ul class="space-y-3">
                <li><a href="/" class="text-gray-400 hover:text-white transition duration-300">Accueil</a></li>
                <li><a href="/partitions" class="text-gray-400 hover:text-white transition duration-300">Partitions</a></li>
                <li><a href="/about" class="text-gray-400 hover:text-white transition duration-300">À propos</a></li>
                <li><a href="/contact" class="text-gray-400 hover:text-white transition duration-300">Contact</a></li>
            </ul>
        </div>

        <div>
            <h3 class="mb-4 text-xl text-indigo-400 font-semibold">Ressources</h3>
            <ul class="space-y-3">
                <li><a href="/documentation" class="text-gray-400 hover:text-white transition duration-300">Documentation</a></li>
                <li><a href="/api" class="text-gray-400 hover:text-white transition duration-300">API</a></li>
                <li><a href="/help" class="text-gray-400 hover:text-white transition duration-300">Aide</a></li>
                <li><a href="/terms" class="text-gray-400 hover:text-white transition duration-300">CGU</a></li>
            </ul>
        </div>

        {{-- Section Contact --}}
        <div>
            <h3 class="mb-4 text-xl text-indigo-400 font-semibold">Contact</h3>
            <ul class="space-y-3">
                <li>
                    <a href="mailto:contact@lensymphony.fr" class="text-gray-400 hover:text-white transition duration-300 flex items-center gap-2">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" class="flex-shrink-0">
                            <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
                        </svg>
                        contact@lensymphony.fr
                    </a>
                </li>
                <li class="flex items-center gap-2">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" class="text-gray-400 flex-shrink-0">
                        <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                    </svg>
                    <span class="text-gray-400">IUT de Lens</span>
                </li>
                <li class="text-gray-400">Département Informatique</li>
            </ul>
        </div>
    </div>

    <div class="text-center mt-8 pt-6 border-t border-gray-700 text-gray-500 text-sm">
        <p>&copy; 2025 LenSymphony. Projet SAÉ S3.A.01 - IUT de Lens</p>
        <div class="flex justify-center gap-4 mt-2 items-center">
            <a href="/privacy" class="hover:text-white transition duration-300">Confidentialité</a>
            <span>•</span>
            <a href="/terms" class="hover:text-white transition duration-300">Mentions légales</a>
        </div>
    </div>
</footer>
