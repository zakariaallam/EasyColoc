<x-app-layout>

<div class="grid grid-cols-3 gap-4 mb-6">

    <div class="bg-white p-4 rounded shadow">
        <h3>Total Users</h3>
        <p class="text-2xl font-bold">50</p>
    </div>

    <div class="bg-white p-4 rounded shadow">
        <h3>Total Colocations</h3>
        <p class="text-2xl font-bold">12</p>
    </div>

    <div class="bg-white p-4 rounded shadow">
        <h3>Total Expenses</h3>
        <p class="text-2xl font-bold">25,000 DH</p>
    </div>

</div>

<div class="bg-white p-4 rounded shadow">

    <h2 class="font-bold mb-4">Users</h2>

    <table class="w-full">

        <tr class="border-b">
            <th class="p-2">Name</th>
            <th class="p-2">Email</th>
            <th class="p-2">Action</th>
        </tr>

        @for($i=0; $i<5; $i++)
        <tr class="border-b">
            <td class="p-2">Zakaria</td>
            <td class="p-2">zakaria@mail.com</td>
            <td class="p-2">
                <button class="text-red-500">Ban</button>
            </td>
        </tr>
        @endfor

    </table>

</div>

