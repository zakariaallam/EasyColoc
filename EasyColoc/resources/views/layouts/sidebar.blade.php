<!-- Sidebar -->
    <aside class="w-64 bg-gray-900 text-white flex flex-col">

        <div class="p-4 text-xl font-bold border-b border-gray-700">
            EasyColoc
        </div>

        <nav class="flex-1 p-4 space-y-2">

            <a href="{{ route('dashboard') }}" class="block p-2 rounded hover:bg-gray-700">
                Dashboard
            </a>

            <a href="{{ route('colocation') }}" class="block p-2 rounded hover:bg-gray-700">
                Colocations
            </a>

            <a href="#" class="block p-2 rounded hover:bg-gray-700">
                Expenses
            </a>

            <a href="#" class="block p-2 rounded hover:bg-gray-700">
                Settlements
            </a>

            @dd(auth()->user()->role)
            @if(auth()->user()->role->name === 'admin')
            <a href="#" class="block p-2 rounded hover:bg-gray-700 text-red-400">
                Admin
            </a>
            @endif

        </nav>

        <form method="POST" action="{{ route('logout') }}" class="p-4 border-t border-gray-700">
            @csrf
            <button class="w-full bg-red-500 py-2 rounded">Logout</button>
        </form>

    </aside>