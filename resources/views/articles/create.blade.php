<x-layout.app title="Nouvel Article">

    <h1>Nouvel Article</h1>

    @if ($errors->any())
        <div style="background-color: #f8d7da; color: #721c24; padding: 10px; margin-bottom: 20px; border-radius: 5px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>x
    @endif

    {{-- On garde enctype="multipart/form-data" car il y a toujours l'upload de l'IMAGE --}}
    <form method="POST" action="{{ route('articles.store') }}" enctype="multipart/form-data" style="max-width: 600px;">
        @csrf

        <div style="margin-bottom: 15px;">
            <label style="font-weight: bold;">Titre :</label><br>
            <input type="text" name="titre" required style="width: 100%; padding: 8px;" value="{{ old('titre') }}">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="font-weight: bold;">Résumé :</label><br>
            <textarea name="resume" required style="width: 100%; padding: 8px;">{{ old('resume') }}</textarea>
        </div>

        <div style="margin-bottom: 15px;">
            <label style="font-weight: bold;">Texte complet :</label><br>
            <textarea name="texte" rows="10" required style="width: 100%; padding: 8px;">{{ old('texte') }}</textarea>
        </div>

        <div style="margin-bottom: 15px;">
            <label style="font-weight: bold;">Image (JPG, PNG) :</label><br>
            <input type="file" name="image" required accept="image/*">
        </div>

        {{-- MODIFICATION ICI : C'est maintenant un lien URL --}}
        <div style="margin-bottom: 15px;">
            <label style="font-weight: bold;">Lien Média (URL) :</label><br>
            <input type="url" name="media" required
                   placeholder="https://youtube.com/..."
                   style="width: 100%; padding: 8px;"
                   value="{{ old('media') }}">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="font-weight: bold;">Rythme :</label><br>
            <select name="rythme_id" required style="width: 100%; padding: 8px;">
                @foreach($rythmes as $rythme)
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

        <div style="margin-bottom: 20px;">
            <input type="checkbox" name="en_ligne" value="1" id="en_ligne" checked>
            <label for="en_ligne">Mettre en ligne immédiatement</label>
        </div>

        <button type="submit"
                style="background-color: black; color: white; padding: 10px 20px; border: none; font-size: 16px; cursor: pointer;">
            Enregistrer l'article
        </button>

    </form>

</x-layout.app>