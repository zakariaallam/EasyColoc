<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Invitation Colocation</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 flex items-center justify-center h-screen">


    <div class="text-center">

        <!-- Logo -->
        <h1 class="text-2xl font-bold text-indigo-600 mb-6">
            EasyColoc
        </h1>

        <!-- Card -->
        <div class="bg-white p-8 rounded-2xl shadow-md w-80">
            @if (session('error'))
                <div class="bg-red-100 text-red-700 p-3 rounded mb-6">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Icon -->
            <div class="w-14 h-14 mx-auto bg-indigo-500 text-white flex items-center justify-center rounded-xl mb-4">
                📩
            </div>

            <!-- Title -->
            <h2 class="text-lg font-semibold text-gray-800">
                Invitation colocation
            </h2>

            <!-- Description -->
            <p class="text-sm text-gray-500 mt-2">
                Vous êtes invité à rejoindre
            </p>

            <p class="text-indigo-600 font-medium">
                {{ $colocationName }}
            </p>

            <!-- Buttons -->
            <form action="{{ route('invitation.accept', $token) }}" method="POST">
                @csrf
                <div class="mt-6 space-y-3">

                    <!-- Accept -->
                    <button
                        class="block w-full bg-indigo-600 text-white py-2 rounded-lg hover:bg-indigo-700 transition">
                        Accepter l'invitation
                    </button>

                    <!-- Decline -->
                    <a href="{{ route('colocation') }}" class="block text-gray-400 text-sm hover:underline">
                        Décliner
                    </a>

                </div>
            </form>
        </div>
    </div>

</body>

</html>
