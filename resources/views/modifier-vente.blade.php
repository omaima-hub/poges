<x-master>

    @include('partials.nav')

    <div class="p-10 max-w-2xl mx-auto">
        <h1 class="text-3xl font-bold text-yellow-600 mb-6">
            Modifier Vente
        </h1>

        <form action="/vente/update/{{ $vente->id }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block mb-1">Numéro vente</label>
                <input type="text" name="numero" value="{{ old('numero', $vente->numero) }}" class="w-full border p-2 rounded">
                @error('numero')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1">Date vente</label>
                <input type="date" name="date_vente" value="{{ old('date_vente', $vente->date_vente) }}" class="w-full border p-2 rounded">
                @error('date_vente')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1">Client</label>
                <input type="text" name="client" value="{{ old('client', $vente->client) }}" class="w-full border p-2 rounded">
                @error('client')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1">Produit</label>
                <select name="produit" id="produit" class="w-full border p-2 rounded">
                    <option value="">Choisir un produit</option>
                    <option value="Rouleaux plastique" {{ old('produit', $vente->produit) == 'Rouleaux plastique' ? 'selected' : '' }}>Rouleaux plastique</option>
                    <option value="Film plastique" {{ old('produit', $vente->produit) == 'Film plastique' ? 'selected' : '' }}>Film plastique</option>
                    <option value="Sac plastiques" {{ old('produit', $vente->produit) == 'Sac plastiques' ? 'selected' : '' }}>Sac plastiques</option>
                    <option value="Cartons" {{ old('produit', $vente->produit) == 'Cartons' ? 'selected' : '' }}>Cartons</option>
                    <option value="Ruban adhésif" {{ old('produit', $vente->produit) == 'Ruban adhésif' ? 'selected' : '' }}>Ruban adhésif</option>
                </select>
                @error('produit')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1">Quantité</label>

                <div class="flex gap-2">
                    <input type="number" id="quantite" name="quantite" value="{{ old('quantite', $vente->quantite) }}" class="w-2/3 border p-2 rounded">

                    <select name="unite" id="unite" class="w-1/3 border p-2 rounded">
                        <option value="">Unité</option>
                        <option value="kg" {{ old('unite', $vente->unite) == 'kg' ? 'selected' : '' }}>kg</option>
                        <option value="unité" {{ old('unite', $vente->unite) == 'unité' ? 'selected' : '' }}>unité</option>
                        <option value="carton" {{ old('unite', $vente->unite) == 'carton' ? 'selected' : '' }}>carton</option>
                        <option value="litre" {{ old('unite', $vente->unite) == 'litre' ? 'selected' : '' }}>litre</option>
                        <option value="rouleau" {{ old('unite', $vente->unite) == 'rouleau' ? 'selected' : '' }}>rouleau</option>
                    </select>
                </div>

                @error('quantite')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror

                @error('unite')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1">Prix vente</label>
                <input type="number" id="prix_vente" name="prix_vente" value="{{ old('prix_vente', $vente->prix_vente) }}" class="w-full border p-2 rounded">
                @error('prix_vente')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1">Montant total</label>
                <input type="number" id="montant_total" name="montant_total" value="{{ old('montant_total', $vente->montant_total) }}" class="w-full border p-2 rounded bg-gray-100" readonly>
                @error('montant_total')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1">Mode de règlement</label>
                <select name="mode_reglement" id="mode_reglement" class="w-full border p-2 rounded">
                    <option value="Espèces" {{ old('mode_reglement', $vente->mode_reglement) == 'Espèces' ? 'selected' : '' }}>Espèces</option>
                    <option value="Chèque" {{ old('mode_reglement', $vente->mode_reglement) == 'Chèque' ? 'selected' : '' }}>Chèque</option>
                    <option value="Virement" {{ old('mode_reglement', $vente->mode_reglement) == 'Virement' ? 'selected' : '' }}>Virement</option>
                </select>
                @error('mode_reglement')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1">Délai de paiement</label>
                <select name="delai_paiement" id="delai_paiement" class="w-full border p-2 rounded">
                    <option value="Comptant" {{ old('delai_paiement', $vente->delai_paiement) == 'Comptant' ? 'selected' : '' }}>Comptant</option>
                    <option value="30 jours" {{ old('delai_paiement', $vente->delai_paiement) == '30 jours' ? 'selected' : '' }}>30 jours</option>
                    <option value="60 jours" {{ old('delai_paiement', $vente->delai_paiement) == '60 jours' ? 'selected' : '' }}>60 jours</option>
                    <option value="90 jours" {{ old('delai_paiement', $vente->delai_paiement) == '90 jours' ? 'selected' : '' }}>90 jours</option>
                    <option value="120 jours" {{ old('delai_paiement', $vente->delai_paiement) == '120 jours' ? 'selected' : '' }}>120 jours</option>
                </select>
                @error('delai_paiement')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1">Statut</label>
                <select name="statut" class="w-full border p-2 rounded">
                    <option value="En cours" {{ old('statut', $vente->statut) == 'En cours' ? 'selected' : '' }}>En cours</option>
                    <option value="Validée" {{ old('statut', $vente->statut) == 'Validée' ? 'selected' : '' }}>Validée</option>
                    <option value="Livrée" {{ old('statut', $vente->statut) == 'Livrée' ? 'selected' : '' }}>Livrée</option>
                    <option value="Payée" {{ old('statut', $vente->statut) == 'Payée' ? 'selected' : '' }}>Payée</option>
                    <option value="Annulée" {{ old('statut', $vente->statut) == 'Annulée' ? 'selected' : '' }}>Annulée</option>
                </select>
                @error('statut')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block mb-1">Observation</label>
                <textarea name="observation" class="w-full border p-2 rounded">{{ old('observation', $vente->observation) }}</textarea>
                @error('observation')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-3">
                <button class="bg-yellow-500 text-white px-4 py-2 rounded">
                    Mettre à jour
                </button>

                <a href="/ventes" class="bg-gray-500 text-white px-4 py-2 rounded">
                    Annuler
                </a>
            </div>

        </form>
    </div>

    @include('partials.footer')

    <script>
        const produit = document.getElementById('produit');
        const unite = document.getElementById('unite');

        const quantite = document.getElementById('quantite');
        const prixVente = document.getElementById('prix_vente');
        const montantTotal = document.getElementById('montant_total');

        const mode = document.getElementById('mode_reglement');
        const delai = document.getElementById('delai_paiement');

        function choisirUnite() {
            if (produit.value === 'Rouleaux plastique' || produit.value === 'Film plastique') {
                unite.value = 'kg';
            } else if (produit.value === 'Sac plastiques') {
                unite.value = 'unité';
            } else if (produit.value === 'Cartons') {
                unite.value = 'carton';
            } else if (produit.value === 'Ruban adhésif') {
                unite.value = 'rouleau';
            } else {
                unite.value = '';
            }
        }

        function calculerMontant() {
            let q = parseFloat(quantite.value) || 0;
            let p = parseFloat(prixVente.value) || 0;
            montantTotal.value = q * p;
        }

        function verifierDelai() {
            if (mode.value === 'Espèces') {
                delai.value = 'Comptant';

                for (let option of delai.options) {
                    option.disabled = option.value !== 'Comptant';
                }
            } else {
                for (let option of delai.options) {
                    option.disabled = false;
                }

                if (delai.value === 'Comptant') {
                    delai.value = '30 jours';
                }
            }
        }

        produit.addEventListener('change', choisirUnite);
        quantite.addEventListener('input', calculerMontant);
        prixVente.addEventListener('input', calculerMontant);
        mode.addEventListener('change', verifierDelai);

        choisirUnite();
        calculerMontant();
        verifierDelai();
    </script>

</x-master>