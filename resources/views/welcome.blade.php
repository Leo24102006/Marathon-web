<x-layout.app>

    <form action="{{ route('accueil') }}" method="GET"
          style="margin-bottom: 20px; padding: 15px; border: 1px solid #ddd; background-color: #f9f9f9; border-radius: 8px; display: flex; gap: 15px; align-items: flex-end;">

        <div>
            <label style="font-weight: bold; font-size: 0.9em;">Genre :</label><br>
            <select name="rythme_id" onchange="this.form.submit()" style="padding: 5px;">
                <option value="">-- Tous --</option>
                @foreach($rythmes as $r)
                    <option value="{{ $r->id }}"
                            {{ request('rythme_id') == $r->id ? 'selected' : '' }}>
                        {{ $r->texte }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label style="font-weight: bold; font-size: 0.9em;">Accessibilité :</label><br>
            <select name="accessibilite_id" onchange="this.form.submit()" style="padding: 5px;">
                <option value="">-- Tous --</option>
                @foreach($accessibilites as $a)
                    <option value="{{ $a->id }}"
                            {{ request('accessibilite_id') == $a->id ? 'selected' : '' }}>
                        {{ $a->texte }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label style="font-weight: bold; font-size: 0.9em;">Avis :</label><br>
            <select name="conclusion_id" onchange="this.form.submit()" style="padding: 5px;">
                <option value="">-- Tous --</option>
                @foreach($conclusions as $c)
                    <option value="{{ $c->id }}"
                            {{ request('conclusion_id') == $c->id ? 'selected' : '' }}>
                        {{ $c->texte }}
                    </option>
                @endforeach
            </select>
        </div>

        <div style="margin-bottom: 2px;">
            <a href="{{ route('accueil') }}" style="color: #d9534f; text-decoration: none; font-weight: bold;">
                ✕ Réinitialiser
            </a>
        </div>

    </form>

    <h2 style="margin-top: 30px; margin-bottom: 20px; border-bottom: 2px solid #eee; padding-bottom: 10px;">
        Les plus récents
    </h2>

    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px;">
        @forelse($articles as $article)
            <x-article-card :article="$article" />
        @empty
            <div style="grid-column: 1 / -1; text-align: center; color: gray; padding: 20px;">
                <p>Aucun article ne correspond à vos critères de recherche.</p>
            </div>
        @endforelse
    </div>

</x-layout.app>