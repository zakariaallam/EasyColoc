<!-- MODAL add member -->
<div id="categorieModal" class="fixed inset-0 bg-black bg-opacity-40 hidden items-center justify-center z-50">

    <!-- MODAL -->
    <div class="bg-white w-full max-w-xl rounded-2xl shadow-lg p-6 relative">

        <!-- TITLE -->
        <h2 class="text-2xl font-bold mb-6">Ajoute Categorie</h2>


        <!-- FORM -->
        <form action="{{ route('categorie.store', $colocation->id) }}" method="POST">
            @csrf

            <!-- TITLE -->
            <div class="mb-4">
                <label class="block text-sm mb-1">Name de categorie</label>
                <input type="text" name="name" class="w-full border rounded p-2" placeholder="facture internet">
            </div>

            <!-- ACTIONS -->
            <div class="flex justify-end gap-3">

                <button type="button" onclick="closeModalCategorie()" class="text-gray-500">
                    Annuler
                </button>

                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">
                    create categorie
                </button>

            </div>

        </form>

        <!-- CLOSE ICON -->
        <button onclick="closeModalCategorie()" class="absolute top-3 right-3 text-gray-400">
            ✕
        </button>

    </div>

</div>
