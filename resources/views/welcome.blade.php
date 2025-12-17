<x-layout.app title="Accueil">
    <div class="container">
        <h1>Bienvenue sur le Marathon du Web</h1>
    </div>

        <div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse($articles as $article)
                    <x-article-card :article="$article" />
                @empty
                    <div class="col-span-full text-center py-12 bg-[#181818] rounded-xl border border-white/5">
                        <p class="text-gray-400">Aucun article disponible pour le moment.</p>
                    </div>
                @endforelse
            </div>
        </div>

    </div>
</x-layout.app>