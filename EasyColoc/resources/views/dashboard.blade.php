<x-app-layout>

<div class="p-6 bg-gray-100 min-h-screen">

    <!-- Alert -->
    <div class="bg-green-100 text-green-700 p-3 rounded mb-6">
        ✔ Catégorie ajoutée.
    </div>
    <!-- Top Stats -->
    <div class="grid grid-cols-2 gap-6 mb-6">

        <div class="bg-white p-6 rounded-xl shadow flex items-center justify-between">
            <div>
                <p class="text-gray-500">Mon score réputation</p>
                <h2 class="text-3xl font-bold">0</h2>
            </div>
            <div class="bg-green-100 p-3 rounded-full">
                💳
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow flex items-center justify-between">
            <div>
                <p class="text-gray-500">Dépenses Globales (Feb)</p>
                <h2 class="text-3xl font-bold">389,00 €</h2>
            </div>
            <div class="bg-blue-100 p-3 rounded-full">
                🛒
            </div>
        </div>

    </div>

    <!-- Content -->
    <div class="grid grid-cols-3 gap-6">

        <!-- LEFT -->
        <div class="col-span-2">

            <!-- Title -->
            <div class="flex justify-between mb-4">
                <h2 class="text-lg font-bold">Dépenses récentes</h2>
                <a href="#" class="text-blue-500">Voir tout</a>
            </div>

            <!-- Table -->
            <div class="bg-white rounded-xl shadow p-4">

                <table class="w-full text-sm">

                    <thead>
                        <tr class="text-gray-400 text-left border-b">
                            <th class="p-2">Titre / Catégorie</th>
                            <th class="p-2">Payeur</th>
                            <th class="p-2">Montant</th>
                            <th class="p-2">Coloc</th>
                        </tr>
                    </thead>

                    <tbody>

                        <tr class="border-b">
                            <td class="p-2">
                                <p class="font-semibold">facture wifi</p>
                                <span class="text-gray-400 text-xs">Internet</span>
                            </td>
                            <td class="p-2">
                                <span class="bg-blue-100 text-blue-600 px-3 py-1 rounded-full text-xs">A</span>
                            </td>
                            <td class="p-2 font-bold">90,00 €</td>
                            <td class="p-2 text-gray-400">coloc 1</td>
                        </tr>

                        <tr class="border-b">
                            <td class="p-2">
                                <p class="font-semibold">facture electricité</p>
                                <span class="text-gray-400 text-xs">Electricité</span>
                            </td>
                            <td class="p-2">
                                <span class="bg-blue-100 text-blue-600 px-3 py-1 rounded-full text-xs">U</span>
                            </td>
                            <td class="p-2 font-bold">50,00 €</td>
                            <td class="p-2 text-gray-400">coloc 1</td>
                        </tr>

                        <tr>
                            <td class="p-2">
                                <p class="font-semibold">facture internet</p>
                                <span class="text-gray-400 text-xs">Internet</span>
                            </td>
                            <td class="p-2">
                                <span class="bg-blue-100 text-blue-600 px-3 py-1 rounded-full text-xs">U</span>
                            </td>
                            <td class="p-2 font-bold">249,00 €</td>
                            <td class="p-2 text-gray-400">coloc 2</td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

        <!-- RIGHT SIDEBAR -->
        <div class="space-y-6">

            <!-- Members -->
            <div class="bg-gradient-to-r from-blue-900 to-blue-700 text-white p-5 rounded-xl shadow">

                <div class="flex justify-between mb-2">
                    <h3 class="font-bold">Membres de la coloc</h3>
                    <span class="text-xs bg-white text-blue-800 px-2 py-1 rounded">ACTIFS</span>
                </div>

                <p class="text-sm">user 2 (Owner)</p>

                <p class="text-right text-green-400 font-bold mt-2">0</p>

            </div>

            <!-- Categories -->
            <div class="bg-white p-5 rounded-xl shadow">

                <div class="flex justify-between items-center mb-4">
                    <h3 class="font-bold">Catégories</h3>

                    <button class="bg-blue-500 text-white px-3 py-1 rounded text-sm">
                        + Ajouter
                    </button>
                </div>

                <!-- List -->
                <div class="space-y-3">

                    <div class="flex justify-between items-center">
                        <span>🏷 cat</span>
                        <button class="text-red-500">🗑</button>
                    </div>

                    <div class="flex justify-between items-center">
                        <span>🏷 Courses</span>
                        <button class="text-red-500">🗑</button>
                    </div>

                    <div class="flex justify-between items-center">
                        <span>🏷 Electricité</span>
                        <button class="text-red-500">🗑</button>
                    </div>

                    <div class="flex justify-between items-center">
                        <span>🏷 Internet</span>
                        <button class="text-red-500">🗑</button>
                    </div>

                    <div class="flex justify-between items-center">
                        <span>🏷 Loyer</span>
                        <button class="text-red-500">🗑</button>
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</x-app-layout>