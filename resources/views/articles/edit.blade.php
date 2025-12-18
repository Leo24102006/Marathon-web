<x-layout.app title="Modifier l'article">

    <div class="blanc"></div>
    <link rel="stylesheet" href="https://use.typekit.net/yyy0pov.css">

    <div class="formulaire-contact"> <h1>Modifier l'article : {{ $article->titre }}</h1>

        {{-- Affichage des erreurs --}}
        @if ($errors->any())
            <div style="background-color: #f8d7da; color: #721c24; padding: 10px; margin-bottom: 20px; border-radius: 5px;">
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

            {{-- Titre --}}
            <div class="form-group">
                <label for="titre">Titre :</label>
                <input type="text" name="titre" id="titre" class="form-input"
                       value="{{ old('titre', $article->titre) }}" required>
            </div>

            {{-- Résumé --}}
            <div class="form-group">
                <label for="resume">Résumé :</label>
                <textarea name="resume" id="resume" class="form-input" required>{{ old('resume', $article->resume) }}</textarea>
            </div>

            {{-- Texte --}}
            <div class="form-group">
                <label for="texte">Texte complet :</label>
                <textarea name="texte" id="texte" rows="10" class="form-input" required>{{ old('texte', $article->texte) }}</textarea>
            </div>

            {{-- Image --}}
            <div class="form-group">
                <label>Image actuelle :</label><br>
                <img src="{{ asset($article->image) }}" width="150" style="border-radius: 4px; margin-bottom: 10px;" alt="Image actuelle">
                <br>
                <label for="image">Changer l'image (laisser vide pour conserver) :</label>
                <input type="file" name="image" id="image" class="form-input" accept="image/*">
            </div>

            {{-- Média URL --}}
            <div class="form-group">
                <label for="media">Lien Média (URL) :</label>
                <input type="url" name="media" id="media" class="form-input"
                       value="{{ old('media', $article->media) }}" required>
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

            {{-- Rythme --}}
            <div class="form-group">
                <label for="rythme_id">Rythme :</label>
                <select name="rythme_id" id="rythme_id" class="form-input" required>
                    @foreach($rythmes as $rythme)
                        <option value="{{ $rythme->id }}" {{ $article->rythme_id == $rythme->id ? 'selected' : '' }}>
                            {{ $rythme->texte }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Accessibilité --}}
            <div class="form-group">
                <label for="accessibilite_id">Accessibilité :</label>
                <select name="accessibilite_id" id="accessibilite_id" class="form-input" required>
                    @foreach($accessibilites as $accessibilite)
                        <option value="{{ $accessibilite->id }}" {{ $article->accessibilite_id == $accessibilite->id ? 'selected' : '' }}>
                            {{ $accessibilite->texte }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Conclusion --}}
            <div class="form-group">
                <label for="conclusion_id">Avis / Conclusion :</label>
                <select name="conclusion_id" id="conclusion_id" class="form-input" required>
                    @foreach($conclusions as $conclusion)
                        <option value="{{ $conclusion->id }}" {{ $article->conclusion_id == $conclusion->id ? 'selected' : '' }}>
                            {{ $conclusion->texte }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Checkbox "En ligne" avec sécurité --}}
            <div class="checkbox-group" style="margin: 20px 0;">
                {{-- Input hidden pour envoyer "0" si la case est décochée --}}
                <input type="hidden" name="en_ligne" value="0">

                <input type="checkbox" name="en_ligne" value="1" id="en_ligne"
                        {{ old('en_ligne', $article->en_ligne) ? 'checked' : '' }}>
                <label for="en_ligne" style="display:inline; font-weight:normal; margin-left:5px;">
                    Mettre en ligne (Visible par tous)
                </label>
            </div>

            <button type="submit" class="btn-submit" style="background-color: black; color: white;">
                Mettre à jour
            </button>

        </form>
    </div>


</x-layout.app>