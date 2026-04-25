<x-master>

    @include('partials.nav')

    <div class="p-10">

        <h1 class="text-3xl font-bold text-green-600 mb-6">
            Ventes
        </h1>

        <div class="mb-6">
            <a href="/ajouter-vente" class="bg-green-600 text-white px-4 py-2 rounded">
                + Ajouter vente
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">

            <div class="bg-green-100 p-4 rounded shadow">
                <h3 class="text-gray-600">Total ventes aujourd'hui</h3>
                <p class="text-2xl font-bold text-green-700">
                    {{ $totalJour }} DH
                </p>
            </div>

            <div class="bg-blue-100 p-4 rounded shadow">
                <h3 class="text-gray-600">Total ventes ce mois</h3>
                <p class="text-2xl font-bold text-blue-700">
                    {{ $totalMois }} DH
                </p>
            </div>

        </div>

        <div class="bg-white shadow rounded p-4 mb-6">
            <form method="GET" action="/ventes" class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div>
                    <label class="block mb-1 font-medium text-gray-700">Filtre par client</label>
                    <input 
                        type="text" 
                        name="client"
                        value="{{ request('client') }}"
                        placeholder="Ex: Société Lina"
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
                        <option value="En cours" {{ request('statut') == 'En cours' ? 'selected' : '' }}>En cours</option>
                        <option value="Validée" {{ request('statut') == 'Validée' ? 'selected' : '' }}>Validée</option>
                        <option value="Livrée" {{ request('statut') == 'Livrée' ? 'selected' : '' }}>Livrée</option>
                        <option value="Payée" {{ request('statut') == 'Payée' ? 'selected' : '' }}>Payée</option>
                        <option value="Annulée" {{ request('statut') == 'Annulée' ? 'selected' : '' }}>Annulée</option>

                    </select>
                </div>

            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full border border-gray-300 text-left">

                <thead class="bg-gray-200">
                    <tr>
                        <th class="p-3 border">N°</th>
                        <th class="p-3 border">Date</th>
                        <th class="p-3 border">Client</th>
                        <th class="p-3 border">Produit</th>
                        <th class="p-3 border">Quantité</th>
                        <th class="p-3 border">Prix</th>
                        <th class="p-3 border">Total</th>
                        <th class="p-3 border">Règlement / Délai</th>
                        <th class="p-3 border">Statut</th>
                        <th class="p-3 border">Actions</th>
                    </tr>
                </thead>

                <tbody>
                @forelse($ventes as $vente)
                    <tr>
                        <td class="p-3 border">{{ $vente->numero }}</td>
                        <td class="p-3 border">{{ $vente->date_vente }}</td>
                        <td class="p-3 border">{{ $vente->client }}</td>
                        <td class="p-3 border">{{ $vente->produit }}</td>
                        <td class="p-3 border">{{ $vente->quantite }}</td>
                        <td class="p-3 border">{{ $vente->prix_vente }} DH</td>
                        <td class="p-3 border">{{ $vente->montant_total }} DH</td>

                        <td class="p-3 border">
                            <div class="flex flex-col gap-1">
                                <span class="
                                    px-3 py-1 rounded-full text-sm font-semibold w-fit
                                    @if($vente->mode_reglement == 'Espèces') bg-yellow-100 text-yellow-700
                                    @elseif($vente->mode_reglement == 'Virement') bg-purple-100 text-purple-700
                                    @elseif($vente->mode_reglement == 'Chèque') bg-gray-200 text-gray-700
                                    @endif
                                ">
                                    {{ $vente->mode_reglement }}
                                </span>

                                <span class="px-3 py-1 rounded-full text-sm font-semibold bg-blue-100 text-blue-700 w-fit">
                                    {{ $vente->delai_paiement }}
                                </span>
                            </div>
                        </td>

                        <td class="p-3 border">
                            <span class="
                                px-3 py-1 rounded-full text-sm font-semibold
                                @if($vente->statut == 'Payée') bg-green-100 text-green-700
                                @elseif($vente->statut == 'En cours') bg-orange-100 text-orange-700
                                @elseif($vente->statut == 'Validée') bg-blue-100 text-blue-700
                                @elseif($vente->statut == 'Livrée') bg-indigo-100 text-indigo-700
                                @elseif($vente->statut == 'Annulée') bg-red-100 text-red-700
                                @endif
                            ">
                                {{ $vente->statut }}
                            </span>
                        </td>

                        <td class="p-3 border">
                            <div class="flex gap-2">
                                <a href="/vente/details/{{ $vente->id }}" 
                                   class="bg-blue-600 text-white px-3 py-1 rounded">
                                   Détails
                                </a>

                                <a href="/vente/edit/{{ $vente->id }}" 
                                   class="bg-yellow-500 text-white px-3 py-1 rounded">
                                   Modifier
                                </a>

                                <a href="/vente/facture/{{ $vente->id }}" 
                                   class="bg-gray-700 text-white px-3 py-1 rounded">
                                   Facture
                                </a>

                                <a href="/vente/delete/{{ $vente->id }}" 
                                   class="bg-red-600 text-white px-3 py-1 rounded"
                                   onclick="return confirm('Supprimer cette vente ?')">
                                   Supprimer
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="text-center p-5 text-gray-500">
                            Aucune vente trouvée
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
            }, 700);
        }
    </script>

</x-master>