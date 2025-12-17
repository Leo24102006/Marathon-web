<x-layout.app>

    <h1>Modifier l'article : {{ $article->titre }}</h1>

    {{-- Affichage des erreurs --}}
    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('articles.update', $article->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT') {{-- Indispensable pour dire à Laravel que c'est une mise à jour --}}

        {{-- Titre --}}
        <div>
            <label>Titre :</label>
            <input type="text" name="titre" value="{{ old('titre', $article->titre) }}" required>
        </div>
        <br>

        {{-- Résumé --}}
        <div>
            <label>Résumé :</label>
            <textarea name="resume" required>{{ old('resume', $article->resume) }}</textarea>
        </div>
        <br>

        {{-- Texte --}}
        <div>
            <label>Texte complet :</label>
            <textarea name="texte" rows="5" required>{{ old('texte', $article->texte) }}</textarea>
        </div>
        <br>

        {{-- Image (Optionnelle à la modification) --}}
        <div>
            <label>Image (laisser vide pour garder l'actuelle) :</label>
            <br>
            <img src="{{ asset($article->image) }}" width="100" alt="Image actuelle">
            <br>
            <input type="file" name="image">
        </div>
        <br>

        {{-- Média (Optionnel à la modification) --}}
        <div>
            <label>Fichier Média (laisser vide pour garder l'actuel) :</label>
            <br>
            Actuel : <a href="{{ asset($article->media) }}" target="_blank">Voir le fichier</a>
            <br>
            <input type="file" name="media">
        </div>
        <br>

        {{-- Menus déroulants (Avec pré-sélection) --}}
        <div>
            <label>Rythme :</label>
            <select name="rythme_id" required>
                @foreach($rythmes as $rythme)
                    <option value="{{ $rythme->id }}" {{ $article->rythme_id == $rythme->id ? 'selected' : '' }}>
                        {{ $rythme->nom ?? $rythme->id }}
                    </option>
                @endforeach
            </select>
        </div>
        <br>

        <div>
            <label>Accessibilité :</label>
            <select name="accessibilite_id" required>
                @foreach($accessibilites as $accessibilite)
                    <option value="{{ $accessibilite->id }}" {{ $article->accessibilite_id == $accessibilite->id ? 'selected' : '' }}>
                        {{ $accessibilite->nom ?? $accessibilite->id }}
                    </option>
                @endforeach
            </select>
        </div>
        <br>

        <div>
            <label>Conclusion :</label>
            <select name="conclusion_id" required>
                @foreach($conclusions as $conclusion)
                    <option value="{{ $conclusion->id }}" {{ $article->conclusion_id == $conclusion->id ? 'selected' : '' }}>
                        {{ $conclusion->nom ?? $conclusion->id }}
                    </option>
                @endforeach
            </select>
        </div>
        <br>

        {{-- Checkbox --}}
        <div>
            <input type="checkbox" name="en_ligne" value="1" {{ $article->en_ligne ? 'checked' : '' }}>
            <label>Mettre en ligne</label>
        </div>
        <br>

        <button type="submit">Mettre à jour</button>

    </form>

</x-layout.app>