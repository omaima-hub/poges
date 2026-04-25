<x-master>

    @include('partials.nav')

    <div class="p-6 max-w-7xl mx-auto">
        <h1 class="text-3xl font-bold text-orange-600 mb-6">
            Commandes
        </h1>

        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-semibold">Liste des commandes</h2>

            <a href="/ajouter-commande" class="bg-orange-600 text-white px-4 py-2 rounded hover:bg-orange-700">
                + Ajouter commande
            </a>
        </div>

        <form method="GET" action="/commandes" class="bg-white shadow rounded p-4 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                <div>
                    <label class="block mb-1 font-medium text-gray-700">Recherche par date</label>
                    <input 
                        type="date" 
                        name="date_commande" 
                        value="{{ request('date_commande') }}"
                        onchange="this.form.submit()"
                        class="w-full border p-2 rounded">
                </div>

                <div>
                    <label class="block mb-1 font-medium text-gray-700">Filtre par statut</label>
                    <select 
                        name="statut" 
                        onchange="this.form.submit()"
                        class="w-full border p-2 rounded">

                        <option value="">Tous les statuts</option>
                        <option {{ request('statut') == 'En attente' ? 'selected' : '' }}>En attente</option>
                        <option {{ request('statut') == 'Confirmée' ? 'selected' : '' }}>Confirmée</option>
                        <option {{ request('statut') == 'En préparation' ? 'selected' : '' }}>En préparation</option>
                        <option {{ request('statut') == 'En stock' ? 'selected' : '' }}>En stock</option>
                        <option {{ request('statut') == 'Sortie pour livraison' ? 'selected' : '' }}>Sortie pour livraison</option>
                        <option {{ request('statut') == 'Livrée' ? 'selected' : '' }}>Livrée</option>
                        <option {{ request('statut') == 'Annulée' ? 'selected' : '' }}>Annulée</option>
                    </select>
                </div>

                <div>
                    <label class="block mb-1 font-medium text-gray-700">Filtre par fournisseur</label>
                    <select 
                        name="fournisseur" 
                        onchange="this.form.submit()"
                        class="w-full border p-2 rounded">

                        <option value="">Tous les fournisseurs</option>
                        <option {{ request('fournisseur') == 'Atlas Emballage' ? 'selected' : '' }}>Atlas Emballage</option>
                        <option {{ request('fournisseur') == 'Maroc Fournitures' ? 'selected' : '' }}>Maroc Fournitures</option>
                        <option {{ request('fournisseur') == 'Nova Pack' ? 'selected' : '' }}>Nova Pack</option>
                    </select>
                </div>

            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full border border-gray-300 text-left text-sm">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="p-2 border">N° Commande</th>
                        <th class="p-2 border">Date commande</th>
                        <th class="p-2 border">Fournisseur</th>
                        <th class="p-2 border">Produit</th>
                        <th class="p-2 border">Quantité</th>
                        <th class="p-2 border">Prix unitaire</th>
                        <th class="p-2 border">Montant total</th>
                        <th class="p-2 border">Livraison prévue</th>
                        <th class="p-2 border">Statut</th>
                        <th class="p-2 border">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($commandes as $commande)
                    <tr>
                        <td class="p-2 border">{{ $commande->numero }}</td>
                        <td class="p-2 border">{{ $commande->date_commande }}</td>
                        <td class="p-2 border">{{ $commande->fournisseur }}</td>
                        <td class="p-2 border">{{ $commande->produit }}</td>
                        <td class="p-2 border font-semibold">{{ $commande->quantite }} {{ $commande->unite ?? '' }}</td>
                        <td class="p-2 border">{{ $commande->prix_unitaire }} DH</td>
                        <td class="p-2 border">{{ $commande->montant_total }} DH</td>
                        <td class="p-2 border">{{ $commande->date_livraison }}</td>

                        <td class="p-2 border">
                            <span class="bg-gray-200 px-3 py-1 rounded-full text-xs font-semibold whitespace-nowrap">
                                {{ $commande->statut }}
                            </span>
                        </td>

                        <td class="p-2 border whitespace-nowrap">
                            <div class="flex gap-2">
                                <a href="/details-commande/{{ $commande->id }}" 
                                   class="bg-blue-600 text-white px-2 py-1 rounded text-xs whitespace-nowrap">
                                   Détails
                                </a>

                                <a href="/modifier-commande/{{ $commande->id }}" 
                                   class="bg-yellow-500 text-white px-2 py-1 rounded text-xs whitespace-nowrap">
                                   Modifier
                                </a>

                                <a href="/supprimer-commande/{{ $commande->id }}"
                                   class="bg-red-600 text-white px-2 py-1 rounded text-xs whitespace-nowrap"
                                   onclick="return confirm('Supprimer cette commande ?')">
                                   Supprimer
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" class="p-6 text-center text-gray-500">
                            Aucune commande trouvée pour ce filtre.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-8 bg-white shadow rounded p-6">
            <h3 class="text-lg font-semibold mb-4 text-gray-700">Évolution d’une commande</h3>

            <div class="flex flex-wrap gap-3">
                <span class="bg-gray-200 text-gray-700 px-3 py-1 rounded-full">En attente</span>
                <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full">Confirmée</span>
                <span class="bg-orange-100 text-orange-700 px-3 py-1 rounded-full">En préparation</span>
                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full">En stock</span>
                <span class="bg-violet-100 text-violet-700 px-3 py-1 rounded-full">Sortie pour livraison</span>
                <span class="bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full">Livrée</span>
                <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full">Annulée</span>
            </div>
        </div>
    </div>

    @include('partials.footer')

</x-master>