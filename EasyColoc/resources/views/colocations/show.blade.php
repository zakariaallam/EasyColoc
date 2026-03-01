<x-app-layout>
    <!-- Alert -->
    @if (session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-6">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="bg-red-100 text-red-700 p-3 rounded mb-6">
            {{ session('error') }}
        </div>
    @endif
    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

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

            <form action="{{ route('colocation.quitter', $colocation) }}" method="POST">
                @csrf
                <button class="bg-red-100 text-red-500 px-4 py-2 rounded">
                    Quitter
                </button>
            </form>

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

                    <button onclick="openModal()" class="bg-blue-600 text-white px-4 py-2 rounded">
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

                        @foreach ($colocation->depensers as $depenser)
                            <tbody>

                                <tr>
                                    <td class="p-2">
                                        <p class="font-semibold">{{ $depenser->titel }}</p>
                                        <span class="text-gray-400 text-xs">{{ $depenser->categorie->name }}</span>
                                    </td>

                                    <td class="p-2">
                                        <span class="bg-blue-100 text-blue-600 px-3 py-1 rounded-full text-xs">
                                            {{ $depenser->user->first_name }}
                                        </span>
                                    </td>

                                    <td class="p-2 font-bold">{{ $depenser->montant }}</td>

                                    <td class="p-2">
                                        <button class="text-red-500">🗑</button>
                                    </td>
                                </tr>

                            </tbody>
                        @endforeach

                    </table>

                </div>

            </div>

            <!-- RIGHT -->
            <div class="space-y-6">
                <!-- WHO OWES WHO -->
                <div class="bg-white p-5 rounded-xl shadow">

                    <h3 class="font-bold mb-3">Qui doit à qui ?</h3>

                    @foreach ($colocation->depensers as $depenser)
                        @foreach ($depenser->apayers as $apayer)
                            @if ($depenser->user_id != $apayer->user_id && $apayer->status == 'pending' && $apayer->user_id == auth()->id())
                                <div class="bg-gray-100 p-4 mt-1 rounded flex justify-between items-center">

                                    <span class="text-sm">{{ $depenser->user->first_name }} ➜
                                        {{ $apayer->user->first_name }}</span>

                                    <span class="text-red-500 font-bold text-lg">
                                        {{ $apayer->montant }}
                                    </span>

                                    <form action="{{ route('stripe.pay',$apayer) }}" method="POST">
                                        @csrf
                                    <button
                                        class="bg-green-400 hover:bg-green-600 text-white font-semibold px-4 py-1 rounded-lg shadow transition duration-200">
                                        Pay
                                    </button>
                                    </form>
                                </div>
                            @endif
                        @endforeach
                    @endforeach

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
                    @foreach ($colocation->adhesions as $adhesions)
                        @if ($adhesions->left_at == null)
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

                                <span
                                    class="text-red-300">{{ auth()->user()->reputations()->sum('reputation') }}</span>

                            </div>
                        @endif
                    @endforeach

                    <button onclick="openModalEmail()"
                        class="mt-4 w-full bg-white text-blue-800 font-semibold py-2 rounded-lg hover:bg-blue-100 transition duration-200 shadow-md">
                        + Ajouter membre
                    </button>
                </div>

                <!-- Categories -->
                <div class="bg-white p-5 rounded-xl shadow">

                    <div class="flex justify-between items-center mb-4">
                        <h3 class="font-bold">Catégories</h3>

                        @if (auth()->user()->adhesions()->where('colocation_id', $colocation->id)->where('role', 'owner')->whereNull('left_at')->exists())
                            <button onclick="openModalCategorie()"
                                class="bg-blue-500 text-white px-3 py-1 rounded text-sm">
                                + Ajouter
                            </button>
                        @endif
                    </div>

                    <!-- List -->
                    <div class="space-y-3 ">
                        @foreach ($colocation->categories as $categorie)
                            <div class="flex justify-between items-center">
                                <span>🏷 {{ $categorie->name }}</span>
                                <button class="text-red-500">🗑</button>
                            </div>
                        @endforeach

                        {{-- <div class="flex justify-between items-center">
                        <span>🏷 Courses</span>
                        <button class="text-red-500">🗑</button>
                    </div> --}}

                        {{-- <div class="flex justify-between items-center">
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
                    </div> --}}

                    </div>


                </div>


            </div>

        </div>

        @include('colocations.modal', ['colocation' => $colocation])
        @include('colocations.memberModal', ['colocation' => $colocation])
        @include('colocations.categorieModal', ['colocation' => $colocation])
</x-app-layout>
