<x-app-layout>

    <div class="p-6 bg-gray-100 min-h-screen">

        <!-- Alert -->
        {{-- <div class="bg-green-100 text-green-700 p-3 rounded mb-6">
        ✔ Catégorie ajoutée.
    </div> --}}
        <!-- Top Stats -->
        <div class="grid grid-cols-2 gap-6 mb-6">

            <div class="bg-white p-6 rounded-xl shadow flex items-center justify-between">
                <div>
                    <p class="text-gray-500">total users</p>
                    <h2 class="text-3xl font-bold">{{ $AllUsers }}</h2>
                </div>
                <div class="bg-green-100 p-3 rounded-full">
                    💳
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow flex items-center justify-between">
                <div>
                    <p class="text-gray-500">total colcation</p>
                    <h2 class="text-3xl font-bold">{{ $AllColocation }} </h2>
                </div>
                <div class="bg-blue-100 p-3 rounded-full">
                    🛒
                </div>
            </div>

        </div>

        <!-- Content -->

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
                            <th class="p-2">firstName / Email</th>
                            <th class="p-2">Email</th>
                            <th class="p-2">In colocation</th>
                            <th class="p-2">Coloc</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($adhesionAll as $adhesion)
                            <tr class="border-b">
                                <td class="p-2">
                                    <p class="font-semibold">{{ $adhesion->user->first_name }}</p>
                                    <span class="text-gray-400 text-xs">{{ $adhesion->user->email }}</span>
                                </td>
                                <td class="p-2 text-gray-400">{{ $adhesion->colocation->titel }}</td>
                                <td class="p-2 font-bold">{{ $adhesion->left_at ? 'oui' : 'non' }}</td>
                                <td class="p-2">
                                    <button
                                        class="bg-red-100 text-red-600 px-3 py-1 rounded-full text-xs hover:bg-red-200">
                                        Bannir
                                    </button>
                                </td>
                            </tr>
                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>


    </div>

    </div>

</x-app-layout>
