<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="p-6">

        <!-- Stats -->
        <div class="grid grid-cols-4 gap-4 mb-6">

            <div class="bg-white p-4 rounded shadow">
                <h3 class="text-gray-500">Colocations</h3>
                <p class="text-2xl font-bold">5</p>
            </div>

            <div class="bg-white p-4 rounded shadow">
                <h3 class="text-gray-500">Members</h3>
                <p class="text-2xl font-bold">12</p>
            </div>

            <div class="bg-white p-4 rounded shadow">
                <h3 class="text-gray-500">Dépenses</h3>
                <p class="text-2xl font-bold">8,500 DH</p>
            </div>

            <div class="bg-white p-4 rounded shadow">
                <h3 class="text-gray-500">Balance</h3>
                <p class="text-2xl font-bold text-green-500">+1,200 DH</p>
            </div>

        </div>

        <!-- Table -->
        <div class="bg-white rounded shadow p-4">

            <div class="flex justify-between mb-4">
                <h2 class="text-lg font-bold">Recent Expenses</h2>

                <button class="bg-blue-500 text-white px-4 py-2 rounded">
                    + Add Expense
                </button>
            </div>

            <table class="w-full text-left">

                <thead class="border-b">
                    <tr>
                        <th class="p-2">Title</th>
                        <th class="p-2">Category</th>
                        <th class="p-2">Amount</th>
                        <th class="p-2">Date</th>
                        <th class="p-2">Payer</th>
                    </tr>
                </thead>

                <tbody>

                    <tr class="border-b">
                        <td class="p-2">Electricity</td>
                        <td class="p-2">Bills</td>
                        <td class="p-2 text-red-500">-300 DH</td>
                        <td class="p-2">01/02/2026</td>
                        <td class="p-2">Zakaria</td>
                    </tr>

                    <tr class="border-b">
                        <td class="p-2">Internet</td>
                        <td class="p-2">Bills</td>
                        <td class="p-2 text-red-500">-200 DH</td>
                        <td class="p-2">03/02/2026</td>
                        <td class="p-2">Yassine</td>
                    </tr>

                </tbody>

            </table>

        </div>

    </div>

</x-app-layout>