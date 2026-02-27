<!-- MODAL BACKDROP -->
<div id="expenseModal" class="fixed inset-0 bg-black bg-opacity-40 hidden items-center justify-center z-50">

    <!-- MODAL -->
    <div class="bg-white w-full max-w-xl rounded-2xl shadow-lg p-6 relative">

        <!-- TITLE -->
        <h2 class="text-2xl font-bold mb-6">Nouvelle dépense</h2>

        <!-- FORM -->
        <form action="#" method="POST">
            @csrf

            <!-- TITLE -->
            <div class="mb-4">
                <label class="block text-sm mb-1">Titre</label>
                <input type="text" name="title" 
                    class="w-full border rounded p-2"
                    placeholder="facture internet">
            </div>

            <!-- AMOUNT + DATE -->
            <div class="grid grid-cols-2 gap-4 mb-4">

                <div>
                    <label class="block text-sm mb-1">Montant (€)</label>
                    <input type="number" name="amount" 
                        class="w-full border rounded p-2"
                        placeholder="249">
                </div>

                <div>
                    <label class="block text-sm mb-1">Date</label>
                    <input type="date" name="date" 
                        class="w-full border rounded p-2">
                </div>

            </div>

            <!-- PAYER + CATEGORY -->
            <div class="grid grid-cols-2 gap-4 mb-6">

                <div>
                    <label class="block text-sm mb-1">Payé par</label>
                    <select name="payer_id" class="w-full border rounded p-2">

                        {{-- @foreach($members as $member)
                            <option value="{{ $member->id }}">
                                {{ $member->name }}
                            </option>
                        @endforeach --}}

                    </select>
                </div>

                <div>
                    <label class="block text-sm mb-1">Catégorie</label>
                    <select name="category_id" class="w-full border rounded p-2">

                        {{-- @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">
                                {{ $cat->name }}
                            </option>
                        @endforeach --}}

                    </select>
                </div>

            </div>

            <!-- ACTIONS -->
            <div class="flex justify-end gap-3">

                <button type="button" onclick="closeModal()" 
                    class="text-gray-500">
                    Annuler
                </button>

                <button type="submit" 
                    class="bg-blue-600 text-white px-4 py-2 rounded">
                    Enregistrer la dépense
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