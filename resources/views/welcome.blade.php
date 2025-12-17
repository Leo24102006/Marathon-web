<x-layout.app>

    <div style="margin-bottom: 20px; padding: 10px; border: 1px solid #ddd;">
        <label>Filtrer par :</label>

        <select onchange="window.location.href=this.value">
            <option value="{{ route('accueil') }}">-- Tous les genres --</option>
            @foreach($rythmes as $r)
                <option value="{{ route('articles.rythme', $r->id) }}"
                        {{-- On vérifie si l'URL contient ce rythme --}}
                        {{ (request()->route('rythme')?->id == $r->id) ? 'selected' : '' }}>
                    {{ $r->texte }}
                </option>
            @endforeach
        </select>

        <select onchange="window.location.href=this.value">
            <option value="{{ route('accueil') }}">-- Accessibilité --</option>
            @foreach($accessibilites as $a)
                <option value="{{ route('articles.accessibilite', $a->id) }}"
                        {{-- On vérifie si l'URL contient cette accessibilité --}}
                        {{ (request()->route('accessibilite')?->id == $a->id) ? 'selected' : '' }}>
                    {{ $a->texte }}
                </option>
            @endforeach
        </select>

        <select onchange="window.location.href=this.value">
            <option value="{{ route('accueil') }}">-- Avis --</option>
            @foreach($conclusions as $c)
                <option value="{{ route('articles.conclusion', $c->id) }}"
                        {{-- On vérifie si l'URL contient cette conclusion --}}
                        {{ (request()->route('conclusion')?->id == $c->id) ? 'selected' : '' }}>
                    {{ $c->texte }}
                </option>
            @endforeach
        </select>

        <a href="{{ route('accueil') }}" style="margin-left: 10px; color: red;">Réinitialiser</a>
    </div>

    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px;">
        @forelse($articles as $article)
            <x-article-card :article="$article" />
        @empty
            <p>Aucun article.</p>
        @endforelse
    </div>

</x-layout.app>