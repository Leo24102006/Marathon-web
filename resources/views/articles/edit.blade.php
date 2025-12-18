<x-layout.app title="Modifier l'article">
<div class = "blanc"></div>
    <div class = "largeur_maximum">
    <h1>Modifier l'article : {{ $article->titre }}</h1>

    @if ($errors->any())
        <div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('articles.update', $article->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div>
            <label for="titre">Titre :</label>
            <br>
            <input type="text" name="titre" id="titre" value="{{ old('titre', $article->titre) }}" required>
        </div>

        <br>

        <div>
            <label for="resume">Résumé :</label>
            <br>
            <textarea name="resume" id="resume" required>{{ old('resume', $article->resume) }}</textarea>
        </div>

        <br>

        <div>
            <label for="texte">Texte complet :</label>
            <br>
            <textarea name="texte" id="texte" rows="10" required>{{ old('texte', $article->texte) }}</textarea>
        </div>

        <br>

        <div>
            <label for="image">Image :</label>
            <br>
            <img src="{{ asset($article->image) }}" width="150" alt="Image actuelle">
            <br>
            <label>Changer l'image (laisser vide pour garder l'actuelle) :</label>
            <br>
            <input type="file" name="image" id="image" accept="image/*">
        </div>

        <br>

        <div>
            <label for="media">Fichier Audio Actuel (MP3) :</label>
            <br>

            <div style="margin-bottom: 5px;">
                <audio controls src="{{ asset($article->media) }}" style="height: 30px;"></audio>
            </div>

            <label style="font-size: 0.9em; color: gray;">
                Sélectionner un nouveau fichier pour remplacer l'actuel (sinon laisser vide) :
            </label>
            <br>
            <input type="file" name="media" id="media" accept=".mp3,audio/mpeg">
        </div>

        <br>

        <div>
            <label for="rythme_id">Rythme :</label>
            <br>
            <select name="rythme_id" id="rythme_id" required>
                @foreach($rythmes as $rythme)
                    <option value="{{ $rythme->id }}" {{ $article->rythme_id == $rythme->id ? 'selected' : '' }}>
                        {{ $rythme->texte }}
                    </option>
                @endforeach
            </select>
        </div>

        <br>

        <div>
            <label for="accessibilite_id">Accessibilité :</label>
            <br>
            <select name="accessibilite_id" id="accessibilite_id" required>
                @foreach($accessibilites as $accessibilite)
                    <option value="{{ $accessibilite->id }}" {{ $article->accessibilite_id == $accessibilite->id ? 'selected' : '' }}>
                        {{ $accessibilite->texte }}
                    </option>
                @endforeach
            </select>
        </div>

        <br>

        <div>
            <label for="conclusion_id">Avis / Conclusion :</label>
            <br>
            <select name="conclusion_id" id="conclusion_id" required>
                @foreach($conclusions as $conclusion)
                    <option value="{{ $conclusion->id }}" {{ $article->conclusion_id == $conclusion->id ? 'selected' : '' }}>
                        {{ $conclusion->texte }}
                    </option>
                @endforeach
            </select>
        </div>

        <br>

        <div>
            <input type="checkbox" name="en_ligne" value="1" id="en_ligne" {{ $article->en_ligne ? 'checked' : '' }}>
            <label for="en_ligne">Mettre en ligne</label>
        </div>

        <br>

        <button type="submit">Mettre à jour</button>

    </form>
    </div>
</x-layout.app>