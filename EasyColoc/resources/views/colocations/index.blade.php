<x-app-layout>

    <x-slot name="header">
        <h2 class="text-xl font-bold">Colocations</h2>
    </x-slot>

    <div class="flex justify-between mb-4">
        <a href="#" class="bg-blue-500 text-white px-4 py-2 rounded">
            + Add Colocation
        </a>
    </div>

    <div class="grid grid-cols-3 gap-4">

        <a href="{{ route('colocation.show',1) }}">
            <div class="bg-white rounded shadow overflow-hidden 
                        transition duration-300 
                        hover:shadow-xl hover:scale-60 
                        cursor-pointer">

                <div class="p-4">

                    <h3 class="font-bold">Appartement Casa</h3>
                    <p class="text-gray-500">Casablanca</p>

                    <p class="text-green-500 font-bold mt-2">
                        2500 DH
                    </p>

                    <div class="mt-3 flex justify-end">
                        <button class="text-red-500">Delete</button>
                    </div>

                </div>

            </div>
        </a>

    </div>

</x-app-layout>