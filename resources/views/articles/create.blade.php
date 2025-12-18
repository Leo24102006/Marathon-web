<x-layout.app title="Nouvel Article">

    <h1>Nouvel Article</h1>

    {{-- Affichage des erreurs de validation --}}
    @if ($errors->any())
        <div style="background-color: #f8d7da; color: #721c24; padding: 10px; margin-bottom: 20px; border-radius: 5px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>x
    @endif

    {{-- Formulaire --}}
    <form method="POST" action="{{ route('articles.store') }}" enctype="multipart/form-data" style="max-width: 600px;">
        @csrf

        {{-- Titre --}}
        <div style="margin-bottom: 15px;">
            <label style="font-weight: bold;">Titre :</label><br>
            <input type="text" name="titre" required style="width: 100%; padding: 8px;" value="{{ old('titre') }}">
        </div>

        {{-- Résumé --}}
        <div style="margin-bottom: 15px;">
            <label style="font-weight: bold;">Résumé :</label><br>
            <textarea name="resume" required style="width: 100%; padding: 8px;">{{ old('resume') }}</textarea>
        </div>

        {{-- Texte --}}
        <div style="margin-bottom: 15px;">
            <label style="font-weight: bold;">Texte complet :</label><br>
            <textarea name="texte" rows="10" required style="width: 100%; padding: 8px;">{{ old('texte') }}</textarea>
        </div>

        {{-- Image --}}
        <div style="margin-bottom: 15px;">
            <label style="font-weight: bold;">Image (JPG, PNG) :</label><br>
            <input type="file" name="image" required accept="image/*">
        </div>

        {{-- Média --}}
        <div style="margin-bottom: 15px;">
            <label style="font-weight: bold;">Fichier Média (Audio/Partition) :</label><br>
            <input type="file" name="media" required>
        </div>

        {{-- Menus déroulants (CORRIGÉS ICI : nom -> texte) --}}
        <div style="margin-bottom: 15px;">
            <label style="font-weight: bold;">Rythme :</label><br>
            <select name="rythme_id" required style="width: 100%; padding: 8px;">
                @foreach($rythmes as $rythme)
                    {{-- On utilise ->texte --}}
                    <option value="{{ $rythme->id }}">{{ $rythme->texte }}</option>
                @endforeach
            </select>
        </div>

        <div style="margin-bottom: 15px;">
            <label style="font-weight: bold;">Accessibilité :</label><br>
            <select name="accessibilite_id" required style="width: 100%; padding: 8px;">
                @foreach($accessibilites as $accessibilite)
                    <option value="{{ $accessibilite->id }}">{{ $accessibilite->texte }}</option>
                @endforeach
            </select>
        </div>

        <div style="margin-bottom: 15px;">
            <label style="font-weight: bold;">Avis / Conclusion :</label><br>
            <select name="conclusion_id" required style="width: 100%; padding: 8px;">
                @foreach($conclusions as $conclusion)
                    <option value="{{ $conclusion->id }}">{{ $conclusion->texte }}</option>
                @endforeach
            </select>
        </div>

        {{-- Checkbox --}}
        <div style="margin-bottom: 20px;">
            <input type="checkbox" name="en_ligne" value="1" id="en_ligne" checked>
            <label for="en_ligne">Mettre en ligne immédiatement</label>
        </div>

        {{-- BOUTON ENREGISTRER --}}
        <button type="submit"
                style="background-color: black; color: white; padding: 10px 20px; border: none; font-size: 16px; cursor: pointer;">
            Enregistrer l'article
        </button>

    </form>

</x-layout.app>