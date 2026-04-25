<x-master>

    @include('partials.nav')

    <div class="p-10 max-w-2xl mx-auto">

        <h1 class="text-3xl font-bold text-blue-600 mb-6">
            Détails Fournisseur
        </h1>

        <div class="bg-white shadow p-6 rounded">

            <p><strong>Nom:</strong> Atlas Emballage</p>
            <p><strong>Contact:</strong> Youssef</p>
            <p><strong>Téléphone:</strong> 0661234567</p>
            <p><strong>Ville:</strong> Bouznika</p>
            <p><strong>Email:</strong> contact@atlas.ma</p>
            <p><strong>Adresse:</strong> Zone Industrielle</p>
            <p><strong>Type produit:</strong> Emballage plastique</p>
            <p><strong>Date ajout:</strong> 2026-04-01</p>
            <p><strong>Statut:</strong> <span class="text-green-600 font-bold">Actif</span></p>

        </div>

        <a href="/achats" class="inline-block mt-6 bg-gray-600 text-white px-4 py-2 rounded">
            ← Retour
        </a>

    </div>

    @include('partials.footer')

</x-master>