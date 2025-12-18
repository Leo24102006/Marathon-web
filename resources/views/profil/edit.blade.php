<x-layout.app title="Modifier mon profil">
        <link rel="stylesheet" href="https://use.typekit.net/yyy0pov.css">

<div class="blanc"></div>
<div class="largeur_maximum">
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

    <form action="{{ route('profil.update') }}" method="POST" enctype="multipart/form-data" class="edit-profil-form">
        @csrf
        @method('PATCH')

        <div class="edit-profil-field">
            <label for="name" class="edit-profil-label">Nom d'utilisateur :</label><br>
            <input type="text" name="name" id="name" class="edit-profil-input" value="{{ old('name', $user->name) }}" required>
        </div>
        <br>

        <div class="edit-profil-field">
            <label for="avatar" class="edit-profil-label">Avatar (Image) :</label><br>
            @if($user->avatar)
                <p class="edit-profil-current-avatar"><img src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar actuel" class="edit-profil-avatar-preview" width="100"></p>
            @endif
            <input type="file" name="avatar" id="avatar" class="edit-profil-file-input">
        </div>
        <br>

        <button type="submit" class="edit-profil-btn-save">Enregistrer les modifications</button>
        <a href="{{ route('profil.index') }}" class="edit-profil-btn-cancel">Annuler</a>
    </form>
    </div>

</x-layout.app>