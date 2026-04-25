<x-master>
    @include('partials.nav')

    <div class="p-10 bg-gray-100 min-h-screen">

        <!-- Header -->
        <div class="text-center mb-12">
            <h1 class="text-4xl font-extrabold text-gray-800 mb-3">
                Bienvenue sur <span class="text-blue-600">POGES</span>
            </h1>
            <p class="text-gray-500 text-lg">
                Plateforme d’Organisation et de Gestion des Entrées et Sorties
            </p>
        </div>

        <!-- Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

            <!-- ACHATS -->
            <a href="/achats" class="group bg-gradient-to-br from-blue-600 to-blue-800 text-white rounded-2xl shadow-xl p-6 transform hover:-translate-y-2 hover:shadow-2xl transition duration-300">
                
                <div class="flex items-center gap-4 mb-4">
                    <div class="bg-white/20 p-3 rounded-full text-2xl">
                        🛒
                    </div>
                    <h2 class="text-2xl font-bold">Achats</h2>
                </div>

                <p class="text-sm text-blue-100 mb-6">
                    Gestion des fournisseurs et suivi des achats de l’entreprise.
                </p>

                <span class="inline-block bg-white text-blue-700 px-4 py-2 rounded font-semibold group-hover:bg-gray-100">
                    Accéder →
                </span>
            </a>

            <!-- COMMANDES -->
            <a href="/commandes" class="group bg-gradient-to-br from-orange-500 to-orange-700 text-white rounded-2xl shadow-xl p-6 transform hover:-translate-y-2 hover:shadow-2xl transition duration-300">
                
                <div class="flex items-center gap-4 mb-4">
                    <div class="bg-white/20 p-3 rounded-full text-2xl">
                        📦
                    </div>
                    <h2 class="text-2xl font-bold">Commandes</h2>
                </div>

                <p class="text-sm text-orange-100 mb-6">
                    Suivi des commandes, des statuts et des livraisons.
                </p>

                <span class="inline-block bg-white text-orange-700 px-4 py-2 rounded font-semibold group-hover:bg-gray-100">
                    Accéder →
                </span>
            </a>

            <!-- VENTES -->
            <a href="/ventes" class="group bg-gradient-to-br from-green-500 to-green-700 text-white rounded-2xl shadow-xl p-6 transform hover:-translate-y-2 hover:shadow-2xl transition duration-300">
                
                <div class="flex items-center gap-4 mb-4">
                    <div class="bg-white/20 p-3 rounded-full text-2xl">
                        💰
                    </div>
                    <h2 class="text-2xl font-bold">Ventes</h2>
                </div>

                <p class="text-sm text-green-100 mb-6">
                    Gestion des ventes et suivi des sorties des produits.
                </p>

                <span class="inline-block bg-white text-green-700 px-4 py-2 rounded font-semibold group-hover:bg-gray-100">
                    Accéder →
                </span>
            </a>

        </div>

    </div>

    @include('partials.footer')
</x-master>