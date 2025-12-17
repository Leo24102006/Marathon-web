<x-layout.app>

    <h1>Nouvel Article</h1>

    {{-- Affichage des erreurs --}}
    @if ($errors->any())
        <div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Formulaire --}}
    <form method="POST" action="{{ route('articles.store') }}" enctype="multipart/form-data">
        @csrf

        {{-- Titre --}}
        <div>
            <label>Titre :</label>
            <input type="text" name="titre" required>
        </div>
        <br>

        {{-- Résumé --}}
        <div>
            <label>Résumé :</label>
            <textarea name="resume" required></textarea>
        </div>
        <br>

        {{-- Texte --}}
        <div>
            <label>Texte complet :</label>
            <textarea name="texte" rows="5" required></textarea>
        </div>
        <br>

        {{-- Image --}}
        <div>
            <label>Image :</label>
            <input type="file" name="image" required>
        </div>
        <br>

        {{-- Média --}}
        <div>
            <label>Fichier Média (Audio/Partition) :</label>
            <input type="file" name="media" required>
        </div>
        <br>

        {{-- Menus déroulants (Select) --}}
        <div>
            <label>Rythme :</label>
            <select name="rythme_id" required>
                @foreach($rythmes as $rythme)
                    <option value="{{ $rythme->id }}">{{ $rythme->nom ?? $rythme->id }}</option>
                @endforeach
            </select>
        </div>
        <br>

        <div>
            <label>Accessibilité :</label>
            <select name="accessibilite_id" required>
                @foreach($accessibilites as $accessibilite)
                    <option value="{{ $accessibilite->id }}">{{ $accessibilite->nom ?? $accessibilite->id }}</option>
                @endforeach
            </select>
        </div>
        <br>

        <div>
            <label>Conclusion :</label>
            <select name="conclusion_id" required>
                @foreach($conclusions as $conclusion)
                    <option value="{{ $conclusion->id }}">{{ $conclusion->nom ?? $conclusion->id }}</option>
                @endforeach
            </select>
        </div>
        <br>

        {{-- Checkbox --}}
        <div>
            <input type="checkbox" name="en_ligne" value="1">
            <label>Mettre en ligne</label>
        </div>
        <br>

        {{-- LE BOUTON SIMPLE --}}
        <button type="submit">Enregistrer</button>

    </form>

</x-layout.app>