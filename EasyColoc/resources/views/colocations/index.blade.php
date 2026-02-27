<x-app-layout>

    <x-slot name="header">
        <h2 class="text-xl font-bold">Colocations</h2>
    </x-slot>

    <div class="flex justify-between mb-4">
        <button onclick="openModal()" class="bg-blue-500 text-white px-4 py-2 rounded">
            + Add Colocation
        </button>
    </div>

    <div class="grid grid-cols-3 gap-4">
        @foreach(auth()->user()->adhesions as $adhesion)
        <a href="{{ route('colocation.show',$adhesion->colocation->id) }}">
            <div class="bg-white rounded shadow overflow-hidden 
                        transition duration-300 
                        hover:shadow-xl hover:scale-60 
                        cursor-pointer">

                <div class="p-4">

                    <h3 class="font-bold">{{ $adhesion->colocation->titel }}</h3>
                    <p class="text-gray-500">{{ $adhesion->colocation->description }}</p>

                    <p class="text-green-500 font-bold mt-2">
                        2500 DH
                    </p>

                    <div class="mt-3 flex justify-end">
                        <button class="text-red-500">Delete</button>
                    </div>

                </div>

            </div>
        </a>
        @endforeach

    </div>

<!-- MODAL Colocation -->
<div id="expenseModal" class="fixed inset-0 bg-black bg-opacity-40 hidden items-center justify-center z-50">

    <!-- MODAL -->
    <div class="bg-white w-full max-w-xl rounded-2xl shadow-lg p-6 relative">

        <!-- TITLE -->
        <h2 class="text-2xl font-bold mb-6">Nouvelle Colocation</h2>

        <!-- FORM -->
        <form action="{{ route('colocation.store') }}" method="POST">
            @csrf

            <!-- TITLE -->
            <div class="mb-4">
                <label class="block text-sm mb-1">Name de colocation</label>
                <input type="text" name="title" 
                    class="w-full border rounded p-2"
                    placeholder="facture internet">
            </div>
            <!-- Description -->
            <div class="mb-4">
                <label class="block text-sm mb-1">description (optionel)</label>
                <input type="text" name="description" 
                    class="w-full border rounded p-2"
                    placeholder="facture internet">
            </div>

            <!-- ACTIONS -->
            <div class="flex justify-end gap-3">

                <button type="button" onclick="closeModal()" 
                    class="text-gray-500">
                    Annuler
                </button>

                <button type="submit" 
                    class="bg-blue-600 text-white px-4 py-2 rounded">
                    cree la colocation
                </button>

            </div>

        </form>

        <!-- CLOSE ICON -->
        <button onclick="closeModal()" 
            class="absolute top-3 right-3 text-gray-400">
            ✕
        </button>

    </div>

</div>
</x-app-layout>