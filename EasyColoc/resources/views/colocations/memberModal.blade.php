<!-- MODAL add member -->
<div id="memberModal" class="fixed inset-0 bg-black bg-opacity-40 hidden items-center justify-center z-50">

    <!-- MODAL -->
    <div class="bg-white w-full max-w-xl rounded-2xl shadow-lg p-6 relative">

        <!-- TITLE -->
        <h2 class="text-2xl font-bold mb-6">send Invitation</h2>

        <!-- FORM -->
        <form action="{{ route('send.invitation',$colocation->id) }}" method="POST">
            @csrf

            <!-- TITLE -->
            <div class="mb-4">
                <label class="block text-sm mb-1">Email</label>
                <input type="email" name="email" 
                    class="w-full border rounded p-2"
                    placeholder="facture internet">
            </div>

            <!-- ACTIONS -->
            <div class="flex justify-end gap-3">

                <button type="button" onclick="closeModalEmail()" 
                    class="text-gray-500">
                    Annuler
                </button>

                <button type="submit" 
                    class="bg-blue-600 text-white px-4 py-2 rounded">
                    send invetation
                </button>

            </div>

        </form>

        <!-- CLOSE ICON -->
        <button onclick="closeModalEmail()" 
            class="absolute top-3 right-3 text-gray-400">
            ✕
        </button>

    </div>

</div>