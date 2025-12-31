<header class="bg-white border-b border-gray-200 shadow-sm">
    <nav class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <div class="flex items-center">
                <div class="shrink-0">
                    <a href="{{ route("index") }}" class="text-gray-800 font-bold text-xl">Bibliothèque</a>
                </div>
                <div class="hidden md:block">
                    <div class="ml-10 flex items-baseline space-x-4">
                        <x-nav-link
                            :href="route('index')"
                            :active="request()->routeIs('index')"
                        >
                            Accueil
                        </x-nav-link>
                        <x-nav-link
                            :href="route('book.index')"
                            :active="request()->routeIs('book.*')"
                        >
                            Livres
                        </x-nav-link>
                        <x-nav-link
                            :href="route('books')"
                            :active="request()->routeIs('books')"
                        >
                            Recherche
                        </x-nav-link>
                        <x-nav-link
                            :href="route('about')"
                            :active="request()->routeIs('about')"
                        >
                            A propos
                        </x-nav-link>
                        <x-nav-link
                            :href="route('contact')"
                            :active="request()->routeIs('contact')"
                        >
                            Contact
                        </x-nav-link>
                    </div>
                </div>
            </div>
            <div class="hidden md:block">
                <div class="ml-4 flex items-center md:ml-6">
                    <a href="#" class="text-gray-600 hover:bg-gray-100 font-medium rounded-md text-sm px-3 py-2">S'inscrire</a>
                    <a href="#" class="ml-3 text-white bg-blue-600 hover:bg-blue-700 font-medium rounded-md text-sm px-3 py-2">Se connecter</a>
                </div>
            </div>
        </div>
    </nav>
</header>
