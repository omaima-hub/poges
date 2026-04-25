<x-master>

    @include('partials.nav')

    <div class="p-10 max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold text-blue-600 mb-6">
            Détails Commande
        </h1>

        <div class="bg-white shadow rounded p-6 space-y-6">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div>
                    <p class="text-gray-500">Numéro</p>
                    <p class="font-semibold">{{ $commande->numero }}</p>
                </div>

                <div>
                    <p class="text-gray-500">Date</p>
                    <p class="font-semibold">{{ $commande->date_commande }}</p>
                </div>

                <div>
                    <p class="text-gray-500">Fournisseur</p>
                    <p class="font-semibold">{{ $commande->fournisseur }}</p>
                </div>

                <div>
                    <p class="text-gray-500">Produit</p>
                    <p class="font-semibold">{{ $commande->produit }}</p>
                </div>

                <!-- Quantité + Unité -->
                <div>
                    <p class="text-gray-500">Quantité</p>
                    <p class="font-semibold">
                        {{ $commande->quantite }} {{ $commande->unite ?: '' }}
                    </p>
                </div>

                <div>
                    <p class="text-gray-500">Prix unitaire</p>
                    <p class="font-semibold">{{ $commande->prix_unitaire }} DH</p>
                </div>

                <div>
                    <p class="text-gray-500">Montant total</p>
                    <p class="font-semibold">{{ $commande->montant_total }} DH</p>
                </div>

                <div>
                    <p class="text-gray-500">Livraison prévue</p>
                    <p class="font-semibold">{{ $commande->date_livraison }}</p>
                </div>

            </div>

            <!-- Désignation -->
            <div>
                <p class="text-gray-500 mb-1">Désignation</p>
                <p class="font-semibold bg-gray-50 border rounded p-3">
                    {{ $commande->designation ?: 'Aucune désignation' }}
                </p>
            </div>

            <!-- Statut -->
            <div>
                <p class="text-gray-500 mb-2">Statut</p>
                <span class="
                    px-4 py-1 rounded-full font-semibold
                    @if($commande->statut == 'En attente') bg-gray-200 text-gray-700
                    @elseif($commande->statut == 'Confirmée') bg-blue-100 text-blue-700
                    @elseif($commande->statut == 'En préparation') bg-orange-100 text-orange-700
                    @elseif($commande->statut == 'En stock') bg-green-100 text-green-700
                    @elseif($commande->statut == 'Sortie pour livraison') bg-violet-100 text-violet-700
                    @elseif($commande->statut == 'Livrée') bg-indigo-100 text-indigo-800
                    @elseif($commande->statut == 'Annulée') bg-red-100 text-red-700
                    @endif
                ">
                    {{ $commande->statut }}
                </span>
            </div>

        </div>

        <!-- Timeline -->
        <div class="mt-8 bg-white shadow rounded p-6">
            <h3 class="text-lg font-semibold mb-4 text-gray-700">
                Évolution de la commande
            </h3>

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

        <!-- Boutons -->
        <div class="mt-6 flex gap-3">
            <a href="/commandes" class="bg-gray-600 text-white px-4 py-2 rounded">
                Retour
            </a>

            <a href="/modifier-commande/{{ $commande->id }}" class="bg-yellow-500 text-white px-4 py-2 rounded">
                Modifier
            </a>
        </div>

    </div>

    @include('partials.footer')

</x-master>