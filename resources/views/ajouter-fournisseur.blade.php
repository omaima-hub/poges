<x-master>

    @include('partials.nav')

    <div class="p-10 max-w-xl mx-auto">

        <h1 class="text-3xl font-bold text-green-600 mb-6">
            Ajouter Fournisseur
        </h1>

        <form action="/fournisseurs/store" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block mb-1">Nom fournisseur</label>
                <input type="text" name="nom" value="{{ old('nom') }}" class="w-full border p-2 rounded">
                @error('nom')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1">Nom contact</label>
                <input type="text" name="contact" value="{{ old('contact') }}" class="w-full border p-2 rounded">
                @error('contact')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1">Téléphone</label>
                <input type="text" name="telephone" value="{{ old('telephone') }}" class="w-full border p-2 rounded">
                @error('telephone')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="w-full border p-2 rounded">
                @error('email')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1">Adresse</label>
                <input type="text" name="adresse" value="{{ old('adresse') }}" class="w-full border p-2 rounded">
                @error('adresse')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1">Ville</label>
                <input type="text" name="ville" value="{{ old('ville') }}" class="w-full border p-2 rounded">
                @error('ville')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1">Type produit</label>
                <input type="text" name="type_produit" value="{{ old('type_produit') }}" class="w-full border p-2 rounded">
                @error('type_produit')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1">ICE</label>
                <input type="text" name="ice" value="{{ old('ice') }}" class="w-full border p-2 rounded">
                @error('ice')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1">RC</label>
                <input type="text" name="rc" value="{{ old('rc') }}" class="w-full border p-2 rounded">
                @error('rc')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block mb-1">Statut</label>
                <select name="statut" class="w-full border p-2 rounded">
                    <option value="Actif" {{ old('statut') == 'Actif' ? 'selected' : '' }}>Actif</option>
                    <option value="Inactif" {{ old('statut') == 'Inactif' ? 'selected' : '' }}>Inactif</option>
                </select>
                @error('statut')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">
                Enregistrer
            </button>
        </form>

    </div>

    @include('partials.footer')

</x-master>