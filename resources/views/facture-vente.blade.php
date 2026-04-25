<x-master>

    @include('partials.nav')

    <div class="p-10 max-w-4xl mx-auto">

        <div class="bg-white shadow rounded p-8">

            <div class="flex justify-between items-start mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-green-700">FACTURE</h1>
                    <p class="text-gray-500 mt-2">POGES</p>
                    <p class="text-gray-500">Plateforme d’Organisation et de Gestion des Entrées et Sorties</p>
                </div>

                <div class="text-right">
                    <p class="text-gray-500">Numéro facture</p>
                    <p class="font-bold">{{ $vente->numero }}</p>

                    <p class="text-gray-500 mt-3">Date</p>
                    <p class="font-semibold">{{ $vente->date_vente }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div>
                    <h2 class="text-lg font-semibold text-gray-700 mb-2">Informations client</h2>
                    <p><span class="text-gray-500">Client:</span> {{ $vente->client }}</p>
                </div>

                <div>
                    <h2 class="text-lg font-semibold text-gray-700 mb-2">Informations vente</h2>
                    <p><span class="text-gray-500">Produit:</span> {{ $vente->produit }}</p>
                    <p><span class="text-gray-500">Quantité:</span>{{ $vente->quantite }} {{ $vente->unite }}</p>
                    <p><span class="text-gray-500">Prix unitaire:</span> {{ $vente->prix_vente }} DH</p>

                    <!-- الجديد -->
                    <p><span class="text-gray-500">Mode de règlement:</span> {{ $vente->mode_reglement }}</p>
                    <p><span class="text-gray-500">Délai de paiement:</span> {{ $vente->delai_paiement }}</p>

                    <p><span class="text-gray-500">Statut:</span> {{ $vente->statut }}</p>
                </div>
            </div>

            <div class="overflow-x-auto mb-8">
                <table class="w-full border border-gray-300 text-left">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-3 border">Produit</th>
                            <th class="p-3 border">Quantité</th>
                            <th class="p-3 border">Prix unitaire</th>
                            <th class="p-3 border">Montant total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="p-3 border">{{ $vente->produit }}</td>
                            <td class="p-3 border">{{ $vente->quantite }} {{ $vente->unite }}</td>
                            <td class="p-3 border">{{ $vente->prix_vente }} DH</td>
                            <td class="p-3 border font-bold">{{ $vente->montant_total }} DH</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="mb-8">
                <h2 class="text-lg font-semibold text-gray-700 mb-2">Observation</h2>
                <p class="border rounded p-3 bg-gray-50">
                    {{ $vente->observation ?: 'Aucune observation' }}
                </p>
            </div>

            <div class="flex justify-end">
                <div class="w-full md:w-1/3">
                    <div class="flex justify-between border-b py-2">
                        <span class="text-gray-600">Total</span>
                        <span class="font-bold text-green-700">{{ $vente->montant_total }} DH</span>
                    </div>
                </div>
            </div>

            <div class="mt-10 flex gap-3">
                <a href="/ventes" class="bg-gray-600 text-white px-4 py-2 rounded">
                    Retour
                </a>

                <button onclick="window.print()" class="bg-green-600 text-white px-4 py-2 rounded">
                    Imprimer
                </button>

                <a href="/vente/facture-pdf/{{ $vente->id }}" 
                   class="bg-blue-600 text-white px-4 py-2 rounded">
                   Télécharger PDF
                </a>
            </div>

        </div>

    </div>

    @include('partials.footer')

</x-master>