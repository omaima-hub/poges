<x-master>

    @include('partials.nav')

    <div class="p-10 max-w-2xl mx-auto">

        <h1 class="text-3xl font-bold text-yellow-600 mb-6">
            Modifier Fournisseur
        </h1>

        <form method="POST" action="/fournisseur/update/{{ $fournisseur->id }}">
            @csrf

            <div class="mb-4">
                <label class="block mb-1">Nom du fournisseur</label>
                <input type="text" name="nom" value="{{ old('nom', $fournisseur->nom) }}" class="w-full border p-2 rounded">
                @error('nom')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1">Nom du contact</label>
                <input type="text" name="contact" value="{{ old('contact', $fournisseur->contact) }}" class="w-full border p-2 rounded">
                @error('contact')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1">Téléphone</label>
                <input type="text" name="telephone" value="{{ old('telephone', $fournisseur->telephone) }}" class="w-full border p-2 rounded">
                @error('telephone')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', $fournisseur->email) }}" class="w-full border p-2 rounded">
                @error('email')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1">Adresse</label>
                <input type="text" name="adresse" value="{{ old('adresse', $fournisseur->adresse) }}" class="w-full border p-2 rounded">
                @error('adresse')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1">Ville</label>
                <input type="text" name="ville" value="{{ old('ville', $fournisseur->ville) }}" class="w-full border p-2 rounded">
                @error('ville')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1">Type de produit fourni</label>
                <input type="text" name="type_produit" value="{{ old('type_produit', $fournisseur->type_produit) }}" class="w-full border p-2 rounded">
                @error('type_produit')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1">ICE</label>
                <input type="text" name="ice" value="{{ old('ice', $fournisseur->ice) }}" class="w-full border p-2 rounded">
                @error('ice')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1">RC</label>
                <input type="text" name="rc" value="{{ old('rc', $fournisseur->rc) }}" class="w-full border p-2 rounded">
                @error('rc')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1">Statut</label>
                <select name="statut" class="w-full border p-2 rounded">
                    <option value="Actif" {{ old('statut', $fournisseur->statut) == 'Actif' ? 'selected' : '' }}>Actif</option>
                    <option value="Inactif" {{ old('statut', $fournisseur->statut) == 'Inactif' ? 'selected' : '' }}>Inactif</option>
                </select>
                @error('statut')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-3">
                <button type="submit" class="bg-yellow-500 text-white px-4 py-2 rounded">
                    Mettre à jour
                </button>

                <a href="/achats" class="bg-gray-500 text-white px-4 py-2 rounded inline-block">
                    Annuler
                </a>
            </div>

        </form>

    </div>

    @include('partials.footer')

</x-master>