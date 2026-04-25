<x-master>

@include('partials.nav')

<div class="p-10 max-w-3xl mx-auto">

    <h1 class="text-3xl font-bold text-blue-600 mb-6">
        Détails Vente
    </h1>

    <div class="bg-white shadow rounded p-6 space-y-4">

        <p><strong>Numéro:</strong> {{ $vente->numero }}</p>
        <p><strong>Date:</strong> {{ $vente->date_vente }}</p>
        <p><strong>Client:</strong> {{ $vente->client }}</p>
        <p><strong>Produit:</strong> {{ $vente->produit }}</p>
        <p><strong>Quantité:</strong> {{ $vente->quantite }} {{ $vente->unite }}</p>
        <p><strong>Prix:</strong> {{ $vente->prix_vente }} DH</p>
        <p><strong>Total:</strong> {{ $vente->montant_total }} DH</p>
        <p><strong>Mode de règlement:</strong> {{ $vente->mode_reglement }}</p>
        <p><strong>Délai de paiement:</strong> {{ $vente->delai_paiement }}</p>
        <p><strong>Statut:</strong> {{ $vente->statut }}</p>
        <p><strong>Observation:</strong> {{ $vente->observation }}</p>

    </div>

    <div class="mt-6">
        <a href="/ventes" class="bg-gray-600 text-white px-4 py-2 rounded">
            Retour
        </a>
    </div>

</div>

@include('partials.footer')

</x-master>