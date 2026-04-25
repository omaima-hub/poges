<x-master>

    @include('partials.nav')

    <div class="p-10 max-w-2xl mx-auto">
        <h1 class="text-3xl font-bold text-yellow-600 mb-6">
            Modifier Commande
        </h1>

        <form action="/modifier-commande/{{ $commande->id }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block mb-1">Numéro commande</label>
                <input type="text" name="numero" value="{{ old('numero', $commande->numero) }}" class="w-full border p-2 rounded">
                @error('numero')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1">Date commande</label>
                <input type="date" name="date_commande" value="{{ old('date_commande', $commande->date_commande) }}" class="w-full border p-2 rounded">
                @error('date_commande')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1">Fournisseur</label>
                <select name="fournisseur" class="w-full border p-2 rounded">
                    <option value="">Choisir un fournisseur</option>
                    <option value="Atlas Emballage" {{ old('fournisseur', $commande->fournisseur) == 'Atlas Emballage' ? 'selected' : '' }}>Atlas Emballage</option>
                    <option value="Maroc Fournitures" {{ old('fournisseur', $commande->fournisseur) == 'Maroc Fournitures' ? 'selected' : '' }}>Maroc Fournitures</option>
                    <option value="Nova Pack" {{ old('fournisseur', $commande->fournisseur) == 'Nova Pack' ? 'selected' : '' }}>Nova Pack</option>
                </select>
                @error('fournisseur')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1">Produit</label>
                <select name="produit" id="produit" class="w-full border p-2 rounded">
                    <option value="">Choisir un produit</option>
                    <option value="Rouleaux plastique" {{ old('produit', $commande->produit) == 'Rouleaux plastique' ? 'selected' : '' }}>Rouleaux plastique</option>
                    <option value="Film plastique" {{ old('produit', $commande->produit) == 'Film plastique' ? 'selected' : '' }}>Film plastique</option>
                    <option value="Cartons" {{ old('produit', $commande->produit) == 'Cartons' ? 'selected' : '' }}>Cartons</option>
                    <option value="Ruban adhésif" {{ old('produit', $commande->produit) == 'Ruban adhésif' ? 'selected' : '' }}>Ruban adhésif</option>
                </select>
                @error('produit')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1">Désignation</label>
                <input type="text" name="designation" value="{{ old('designation', $commande->designation) }}" class="w-full border p-2 rounded">
                @error('designation')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1">Quantité</label>
                <input type="number" name="quantite" id="quantite" value="{{ old('quantite', $commande->quantite) }}" class="w-full border p-2 rounded">
                @error('quantite')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1">Unité</label>
                <select name="unite" id="unite" class="w-full border p-2 rounded">
                    <option value="">Choisir unité</option>
                    <option value="kg" {{ old('unite', $commande->unite) == 'kg' ? 'selected' : '' }}>kg</option>
                    <option value="litre" {{ old('unite', $commande->unite) == 'litre' ? 'selected' : '' }}>litre</option>
                    <option value="unité" {{ old('unite', $commande->unite) == 'unité' ? 'selected' : '' }}>unité</option>
                    <option value="carton" {{ old('unite', $commande->unite) == 'carton' ? 'selected' : '' }}>carton</option>
                    <option value="rouleau" {{ old('unite', $commande->unite) == 'rouleau' ? 'selected' : '' }}>rouleau</option>
                </select>
                @error('unite')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1">Prix unitaire</label>
                <input type="number" name="prix_unitaire" id="prix" value="{{ old('prix_unitaire', $commande->prix_unitaire) }}" class="w-full border p-2 rounded">
                @error('prix_unitaire')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1">Montant total</label>
                <input type="number" name="montant_total" id="total" value="{{ old('montant_total', $commande->montant_total) }}" class="w-full border p-2 rounded bg-gray-100" readonly>
                @error('montant_total')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1">Date de livraison prévue</label>
                <input type="date" name="date_livraison" value="{{ old('date_livraison', $commande->date_livraison) }}" class="w-full border p-2 rounded">
                @error('date_livraison')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block mb-1">Statut commande</label>
                <select name="statut" class="w-full border p-2 rounded">
                    <option value="En attente" {{ old('statut', $commande->statut) == 'En attente' ? 'selected' : '' }}>En attente</option>
                    <option value="Confirmée" {{ old('statut', $commande->statut) == 'Confirmée' ? 'selected' : '' }}>Confirmée</option>
                    <option value="En préparation" {{ old('statut', $commande->statut) == 'En préparation' ? 'selected' : '' }}>En préparation</option>
                    <option value="En stock" {{ old('statut', $commande->statut) == 'En stock' ? 'selected' : '' }}>En stock</option>
                    <option value="Sortie pour livraison" {{ old('statut', $commande->statut) == 'Sortie pour livraison' ? 'selected' : '' }}>Sortie pour livraison</option>
                    <option value="Livrée" {{ old('statut', $commande->statut) == 'Livrée' ? 'selected' : '' }}>Livrée</option>
                    <option value="Annulée" {{ old('statut', $commande->statut) == 'Annulée' ? 'selected' : '' }}>Annulée</option>
                </select>
                @error('statut')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="bg-yellow-500 text-white px-4 py-2 rounded">
                Mettre à jour
            </button>
        </form>
    </div>

    @include('partials.footer')

    <script>
        const quantite = document.getElementById('quantite');
        const prix = document.getElementById('prix');
        const total = document.getElementById('total');
        const produit = document.getElementById('produit');
        const unite = document.getElementById('unite');

        function calculerTotal() {
            let q = parseFloat(quantite.value) || 0;
            let p = parseFloat(prix.value) || 0;
            total.value = q * p;
        }

        function choisirUnite() {
            if (produit.value === 'Rouleaux plastique' || produit.value === 'Film plastique') {
                unite.value = 'kg';
            } else if (produit.value === 'Cartons') {
                unite.value = 'carton';
            } else if (produit.value === 'Ruban adhésif') {
                unite.value = 'rouleau';
            } else {
                unite.value = '';
            }
        }

        quantite.addEventListener('input', calculerTotal);
        prix.addEventListener('input', calculerTotal);
        produit.addEventListener('change', choisirUnite);

        calculerTotal();
        choisirUnite();
    </script>

</x-master>