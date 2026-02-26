<x-app-layout>
<div class="p-6 bg-gray-100 min-h-screen">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-6">

        <h1 class="text-2xl font-bold">{{ $colocation->titel }}</h1>

        <div class="flex items-center gap-3">

            <div class="text-right">
                <p class="text-sm font-semibold">{{ auth()->user()->first_name }}</p>
                <span class="text-green-500 text-xs">EN LIGNE</span>
            </div>

            <div class="w-10 h-10 bg-blue-600 text-white flex items-center justify-center rounded-full">
                {{ strtoupper(substr(auth()->user()->first_name, 0, 1)) }}
            </div>

        </div>

    </div>

    <!-- ACTIONS -->
    <div class="flex justify-end gap-3 mb-6">

        <button class="bg-red-100 text-red-500 px-4 py-2 rounded">
            Quitter
        </button>

        <a href="#" class="bg-gray-800 text-white px-4 py-2 rounded">
            ← Retour
        </a>

    </div>

    <!-- CONTENT -->
    <div class="grid grid-cols-3 gap-6">

        <!-- LEFT -->
        <div class="col-span-2">

            <!-- TITLE + FILTER -->
            <div class="flex justify-between items-center mb-4">

                <h2 class="text-lg font-bold">Dépenses récentes</h2>

                <button onclick="openModal()" 
                       class="bg-blue-600 text-white px-4 py-2 rounded">
                    + Nouvelle dépense
                </button>

                

            </div>

            <div class="mb-4">
                <select class="border p-2 rounded text-sm">
                    <option>Tous les mois</option>
                </select>
            </div>

            <!-- TABLE -->
            <div class="bg-white rounded-xl shadow p-4">

                <table class="w-full text-sm">

                    <thead>
                        <tr class="border-b text-gray-400 text-left">
                            <th class="p-2">Titre / Catégorie</th>
                            <th class="p-2">Payeur</th>
                            <th class="p-2">Montant</th>
                            <th class="p-2">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        <tr>
                            <td class="p-2">
                                <p class="font-semibold">facture internet</p>
                                <span class="text-gray-400 text-xs">Internet</span>
                            </td>

                            <td class="p-2">
                                <span class="bg-blue-100 text-blue-600 px-3 py-1 rounded-full text-xs">
                                    U
                                </span>
                            </td>

                            <td class="p-2 font-bold">249,00 €</td>

                            <td class="p-2">
                                <button class="text-red-500">🗑</button>
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

        <!-- RIGHT -->
        <div class="space-y-6">

            <!-- WHO OWES WHO -->
            <div class="bg-white p-5 rounded-xl shadow">

                <h3 class="font-bold mb-3">Qui doit à qui ?</h3>

                <div class="bg-gray-100 p-4 rounded flex justify-between items-center">

                    <span class="text-sm">user 2 ➜ user 1</span>

                    <span class="text-green-500 font-bold text-lg">
                        124,50 €
                    </span>

                </div>

            </div>

            <!-- MEMBERS -->
            <div class="bg-gradient-to-r from-blue-900 to-blue-700 text-white p-5 rounded-xl shadow">

                <div class="flex justify-between mb-3">
                    <h3 class="font-bold">Membres de la coloc</h3>
                    <span class="text-xs bg-white text-blue-800 px-2 py-1 rounded">
                        ACTIFS
                    </span>
                </div>

                <!-- MEMBER -->
                @foreach($colocation->adhesions as $adhesions)
                   <div class="flex justify-between items-center">

                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 bg-gray-500 rounded-full flex items-center justify-center">
                            {{ strtoupper(substr($adhesions->user->first_name, 0, 1)) }}
                        </div>
                        <div>
                            <span>{{ $adhesions->user->first_name }}</span>
                            <p class="text-xs text-yellow-300">{{ $adhesions->role }}</p>
                        </div>
                    </div>

                    <span class="text-red-300">-1</span>

                </div>
                @endforeach
                {{-- <div class="flex justify-between items-center mb-3">

                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 bg-gray-500 rounded-full flex items-center justify-center">
                            U
                        </div>
                        <span>user1</span>
                    </div>

                    <span class="text-red-300">-1</span>

                </div> --}}

                {{-- <div class="flex justify-between items-center">

                    <div class="flex items-center gap-2">
                        <div class="w-8 h-8 bg-gray-500 rounded-full flex items-center justify-center">
                            U
                        </div>
                        <div>
                            <span>user2</span>
                            <p class="text-xs text-yellow-300">OWNER</p>
                        </div>
                    </div>

                    <span class="text-red-300">-1</span>

                </div> --}}

            </div>

        </div>

    </div>

</div>

@include('colocations.modal')
</x-app-layout>