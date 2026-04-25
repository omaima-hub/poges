<x-master>

    @include('partials.nav')

    <div class="p-10">

        <h1 class="text-3xl font-bold text-blue-600 mb-6">
            Fournisseurs
        </h1>

        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-semibold">Liste des fournisseurs</h2>

            <a href="/ajouter-fournisseur" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                + Ajouter
            </a>
        </div>

        <form method="GET" action="/achats" class="bg-white shadow rounded p-4 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                <div>
                    <label class="block mb-1 font-medium text-gray-700">Recherche</label>
                    <input 
                        type="text" 
                        name="search" 
                        value="{{ request('search') }}"
                        placeholder="Nom, contact, téléphone..."
                        onkeyup="delaySubmit(this)"
                        class="w-full border p-2 rounded">
                </div>

                <div>
                    <label class="block mb-1 font-medium text-gray-700">Filtre par ville</label>
                    <input 
                        type="text" 
                        name="ville" 
                        value="{{ request('ville') }}"
                        placeholder="Ex: Casablanca"
                        onkeyup="delaySubmit(this)"
                        class="w-full border p-2 rounded">
                </div>

                <div>
                    <label class="block mb-1 font-medium text-gray-700">Filtre par statut</label>
                    <select 
                        name="statut" 
                        onchange="this.form.submit()"
                        class="w-full border p-2 rounded">
                        <option value="">Tous les statuts</option>
                        <option value="Actif" {{ request('statut') == 'Actif' ? 'selected' : '' }}>Actif</option>
                        <option value="Inactif" {{ request('statut') == 'Inactif' ? 'selected' : '' }}>Inactif</option>
                    </select>
                </div>

            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full border border-gray-300 text-left text-sm">

                <thead class="bg-gray-200">
                    <tr>
                        <th class="p-2 border">Nom fournisseur</th>
                        <th class="p-2 border">Contact</th>
                        <th class="p-2 border">Téléphone</th>
                        <th class="p-2 border">Email</th>
                        <th class="p-2 border">Adresse</th>
                        <th class="p-2 border">Ville</th>
                        <th class="p-2 border">Type produit</th>
                        <th class="p-2 border">ICE</th>
                        <th class="p-2 border">RC</th>
                        <th class="p-2 border">Statut</th>
                        <th class="p-2 border">Actions</th>
                    </tr>
                </thead>

                <tbody>
                @forelse($fournisseurs as $fournisseur)
                    <tr>
                        <td class="p-2 border">{{ $fournisseur->nom }}</td>
                        <td class="p-2 border">{{ $fournisseur->contact }}</td>
                        <td class="p-2 border">{{ $fournisseur->telephone }}</td>
                        <td class="p-2 border">{{ $fournisseur->email }}</td>
                        <td class="p-2 border">{{ $fournisseur->adresse }}</td>
                        <td class="p-2 border">{{ $fournisseur->ville }}</td>
                        <td class="p-2 border">{{ $fournisseur->type_produit }}</td>
                        <td class="p-2 border">{{ $fournisseur->ice }}</td>
                        <td class="p-2 border">{{ $fournisseur->rc }}</td>

                        <td class="p-2 border">
                            <span class="{{ $fournisseur->statut == 'Actif' ? 'text-green-600' : 'text-red-600' }} font-bold">
                                {{ $fournisseur->statut }}
                            </span>
                        </td>

                        <td class="p-2 border whitespace-nowrap">
                            <div class="flex flex-wrap md:flex-nowrap gap-2 justify-center">
                                <a href="/fournisseur/edit/{{ $fournisseur->id }}" 
                                   class="bg-yellow-500 hover:bg-yellow-600 text-white px-2 py-1 rounded text-xs whitespace-nowrap">
                                   Modifier
                                </a>

                                <a href="/fournisseur/delete/{{ $fournisseur->id }}" 
                                   class="bg-red-600 hover:bg-red-700 text-white px-2 py-1 rounded text-xs whitespace-nowrap"
                                   onclick="return confirm('Supprimer ce fournisseur ?')">
                                   Supprimer
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="11" class="p-6 text-center text-gray-500">
                            Aucun fournisseur trouvé.
                        </td>
                    </tr>
                @endforelse
                </tbody>

            </table>
        </div>

    </div>

    @include('partials.footer')

    <script>
        let timer;

        function delaySubmit(input) {
            clearTimeout(timer);
            timer = setTimeout(() => {
                input.form.submit();
            }, 800);
        }
    </script>

</x-master>