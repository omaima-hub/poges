<x-master>

    @include('partials.nav')

    <div class="p-10 max-w-2xl mx-auto">
        <h1 class="text-3xl font-bold text-green-600 mb-6">
            Ajouter Vente
        </h1>

        <form action="/ventes/store" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block mb-1">Numéro vente</label>
                <input type="text" name="numero" value="{{ old('numero') }}" class="w-full border p-2 rounded">
                @error('numero')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1">Date vente</label>
                <input type="date" name="date_vente" value="{{ old('date_vente') }}" class="w-full border p-2 rounded">
                @error('date_vente')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1">Client</label>
                <input type="text" name="client" value="{{ old('client') }}" class="w-full border p-2 rounded">
                @error('client')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1">Produit</label>
                <select name="produit" id="produit" class="w-full border p-2 rounded">
                    <option value="">Choisir un produit</option>
                    <option value="Rouleaux plastique" {{ old('produit') == 'Rouleaux plastique' ? 'selected' : '' }}>Rouleaux plastique</option>
                    <option value="Film plastique" {{ old('produit') == 'Film plastique' ? 'selected' : '' }}>Film plastique</option>
                    <option value="Sac plastiques" {{ old('produit') == 'Sac plastiques' ? 'selected' : '' }}>Sac plastiques</option>
                    <option value="Cartons" {{ old('produit') == 'Cartons' ? 'selected' : '' }}>Cartons</option>
                    <option value="Ruban adhésif" {{ old('produit') == 'Ruban adhésif' ? 'selected' : '' }}>Ruban adhésif</option>
                </select>
                @error('produit')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1">Quantité</label>

                <div class="flex gap-2">
                    <input type="number" name="quantite" id="quantite" value="{{ old('quantite') }}" class="w-2/3 border p-2 rounded">

                    <select name="unite" id="unite" class="w-1/3 border p-2 rounded">
                        <option value="">Unité</option>
                        <option value="kg" {{ old('unite') == 'kg' ? 'selected' : '' }}>kg</option>
                        <option value="unité" {{ old('unite') == 'unité' ? 'selected' : '' }}>unité</option>
                        <option value="carton" {{ old('unite') == 'carton' ? 'selected' : '' }}>carton</option>
                        <option value="litre" {{ old('unite') == 'litre' ? 'selected' : '' }}>litre</option>
                        <option value="rouleau" {{ old('unite') == 'rouleau' ? 'selected' : '' }}>rouleau</option>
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
                <input type="number" name="prix_vente" id="prix_vente" value="{{ old('prix_vente') }}" class="w-full border p-2 rounded">
                @error('prix_vente')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1">Montant total</label>
                <input type="number" name="montant_total" id="montant_total" value="{{ old('montant_total') }}" class="w-full border p-2 rounded bg-gray-100" readonly>
            </div>

            <div class="mb-4">
                <label class="block mb-1">Mode de règlement</label>
                <select name="mode_reglement" id="mode_reglement" class="w-full border p-2 rounded">
                    <option value="Espèces" {{ old('mode_reglement') == 'Espèces' ? 'selected' : '' }}>Espèces</option>
                    <option value="Chèque" {{ old('mode_reglement') == 'Chèque' ? 'selected' : '' }}>Chèque</option>
                    <option value="Virement" {{ old('mode_reglement') == 'Virement' ? 'selected' : '' }}>Virement</option>
                </select>
                @error('mode_reglement')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1">Délai de paiement</label>
                <select name="delai_paiement" id="delai_paiement" class="w-full border p-2 rounded">
                    <option value="Comptant" {{ old('delai_paiement') == 'Comptant' ? 'selected' : '' }}>Comptant</option>
                    <option value="30 jours" {{ old('delai_paiement') == '30 jours' ? 'selected' : '' }}>30 jours</option>
                    <option value="60 jours" {{ old('delai_paiement') == '60 jours' ? 'selected' : '' }}>60 jours</option>
                    <option value="90 jours" {{ old('delai_paiement') == '90 jours' ? 'selected' : '' }}>90 jours</option>
                    <option value="120 jours" {{ old('delai_paiement') == '120 jours' ? 'selected' : '' }}>120 jours</option>
                </select>
                @error('delai_paiement')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-1">Statut</label>
                <select name="statut" class="w-full border p-2 rounded">
                    <option value="En cours" {{ old('statut') == 'En cours' ? 'selected' : '' }}>En cours</option>
                    <option value="Validée" {{ old('statut') == 'Validée' ? 'selected' : '' }}>Validée</option>
                    <option value="Livrée" {{ old('statut') == 'Livrée' ? 'selected' : '' }}>Livrée</option>
                    <option value="Payée" {{ old('statut') == 'Payée' ? 'selected' : '' }}>Payée</option>
                    <option value="Annulée" {{ old('statut') == 'Annulée' ? 'selected' : '' }}>Annulée</option>
                </select>
                @error('statut')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block mb-1">Observation</label>
                <textarea name="observation" class="w-full border p-2 rounded">{{ old('observation') }}</textarea>
                @error('observation')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">
                Enregistrer
            </button>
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