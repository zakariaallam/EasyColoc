<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'EasyColoc') }}</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

    <div class="flex h-screen">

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
                    Reputation
                </a>

                @if (auth()->user()->role->name == 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="block p-2 rounded hover:bg-gray-700 text-red-400">
                        Admin
                    </a>
                @endif

            </nav>

            <form method="POST" action="{{ route('logout') }}" class="p-4 border-t border-gray-700">
                @csrf
                <button class="w-full bg-red-500 py-2 rounded">Logout</button>
            </form>

        </aside>

        <!-- Content -->
        <div class="flex-1 overflow-y-auto">

            <!-- Header -->
            @isset($header)
                <header class="bg-white shadow p-4">
                    {{ $header }}
                </header>
            @endisset

            <!-- Main -->
            <main class="p-6">
                {{ $slot }}
            </main>

        </div>

    </div>
    <script>
        function openModal() {
            document.getElementById('expenseModal').classList.remove('hidden');
            document.getElementById('expenseModal').classList.add('flex');

        }

        function openModalEmail() {
            document.getElementById('memberModal').classList.remove('hidden');
            document.getElementById('memberModal').classList.add('flex');
        }

        function openModalCategorie() {
            document.getElementById('categorieModal').classList.remove('hidden');
            document.getElementById('categorieModal').classList.add('flex');
        }

        function closeModal() {
            document.getElementById('expenseModal').classList.add('hidden');
            document.getElementById('expenseModal').classList.remove('flex');
        }

        function closeModalEmail() {
            document.getElementById('memberModal').classList.add('hidden');
            document.getElementById('memberModal').classList.remove('flex');
        }

        function closeModalCategorie() {
            document.getElementById('categorieModal').classList.add('hidden');
            document.getElementById('categorieModal').classList.remove('flex');
        }
    </script>
</body>

</html>
