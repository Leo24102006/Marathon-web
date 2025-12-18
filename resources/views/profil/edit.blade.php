<x-layout.app title="Modifier mon profil">
    <link rel="stylesheet" href="https://use.typekit.net/yyy0pov.css">

    <div class="blanc"></div>

    <div class="edit-profil-container">
        <h1 class="edit-profil-title">Modifier mon profil</h1>

        @if ($errors->any())
            <div class="edit-profil-errors">
                <ul class="edit-profil-error-list">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('profil.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PATCH')

            {{-- --- PARTIE 1 : INFO PUBLIQUES --- --}}
            <div class="edit-profil-field">
                <label for="name" class="edit-profil-label">Nom d'utilisateur :</label>
                <input type="text" name="name" id="name" class="edit-profil-input"
                       value="{{ old('name', $user->name) }}" required>
            </div>

            <div class="edit-profil-field">
                <label for="avatar" class="edit-profil-label">Avatar (Image) :</label>

                @if($user->avatar)
                    <img src="{{ asset($user->avatar) }}" alt="Avatar actuel" class="edit-profil-avatar-preview">
                @endif

                <input type="file" name="avatar" id="avatar" class="edit-profil-input" style="padding: 5px;">
            </div>

            {{-- SÉPARATEUR --}}
            <hr class="edit-profil-separator">

            {{-- --- PARTIE 2 : SÉCURITÉ --- --}}
            <h3 class="edit-profil-section-title">Changer de mot de passe (Optionnel)</h3>

            <div class="edit-profil-field">
                <label for="current_password" class="edit-profil-label">Mot de passe actuel :</label>
                <input type="password" name="current_password" id="current_password"
                       class="edit-profil-input" placeholder="Requis pour changer le mot de passe">
            </div>

            <div class="edit-profil-field">
                <label for="password" class="edit-profil-label">Nouveau mot de passe :</label>
                <input type="password" name="password" id="password" class="edit-profil-input">
            </div>

            <div class="edit-profil-field">
                <label for="password_confirmation" class="edit-profil-label">Confirmer le nouveau mot de passe :</label>
                <input type="password" name="password_confirmation" id="password_confirmation" class="edit-profil-input">
            </div>

            {{-- --- BOUTONS --- --}}
            <div class="edit-profil-actions">
                <button type="submit" class="edit-profil-btn-save">Enregistrer</button>
                <a href="{{ route('profil.index') }}" class="edit-profil-btn-cancel">Annuler</a>
            </div>
        </form>
    </div>

</x-layout.app>