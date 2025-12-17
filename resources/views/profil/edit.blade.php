<x-layout.app title="Modifier mon profil">

    <h1>Modifier mon profil</h1>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('profil.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PATCH')

        <div>
            <label for="name">Nom d'utilisateur :</label><br>
            <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required>
        </div>
        <br>

        <div>
            <label for="avatar">Avatar (Image) :</label><br>
            @if($user->avatar)
                <p>Actuel : <img src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar actuel" width="100"></p>
            @endif
            <input type="file" name="avatar" id="avatar">
        </div>
        <br>

        <button type="submit">Enregistrer les modifications</button>
        <a href="{{ route('profil.index') }}">Annuler</a>
    </form>

</x-layout.app>