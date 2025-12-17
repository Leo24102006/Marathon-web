<x-layout.app>

    <h1>Bibliothèque complète</h1>
    <p>Voici l'intégralité de nos partitions.</p>
    <hr>

    <form action="{{ route('articles.index') }}" method="GET"
          style="margin-bottom: 20px; padding: 15px; border: 1px solid #ddd; background-color: #f9f9f9; border-radius: 8px; display: flex; gap: 15px; align-items: flex-end;">

        <div>
            <label>Genre :</label><br>
            <select name="rythme_id" onchange="this.form.submit()">
                <option value="">-- Tous --</option>
                @foreach($rythmes as $r)
                    <option value="{{ $r->id }}" {{ request('rythme_id') == $r->id ? 'selected' : '' }}>
                        {{ $r->texte }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label>Accessibilité :</label><br>
            <select name="accessibilite_id" onchange="this.form.submit()">
                <option value="">-- Tous --</option>
                @foreach($accessibilites as $a)
                    <option value="{{ $a->id }}" {{ request('accessibilite_id') == $a->id ? 'selected' : '' }}>
                        {{ $a->texte }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label>Avis :</label><br>
            <select name="conclusion_id" onchange="this.form.submit()">
                <option value="">-- Tous --</option>
                @foreach($conclusions as $c)
                    <option value="{{ $c->id }}" {{ request('conclusion_id') == $c->id ? 'selected' : '' }}>
                        {{ $c->texte }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <a href="{{ route('articles.index') }}" style="color: red; font-weight: bold;">✕ Effacer</a>
        </div>
    </form>

    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px;">
        @forelse($articles as $article)
            <x-article-card :article="$article" />
        @empty
            <p>Aucun article trouvé.</p>
        @endforelse
    </div>

    <div style="margin-top: 20px;">
        {{ $articles->links() }}
    </div>

</x-layout.app>