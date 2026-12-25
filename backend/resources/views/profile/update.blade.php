@php
    // S'assurer que les données du Client existent pour éviter les erreurs
    $client = $user->client ?? new \App\Models\Client();
@endphp

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Laravel') }} - Modifier le Profil</title>
    <!-- Inclure le CDN de Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Utiliser la police Inter comme demandé */
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap');
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-slate-900 min-h-screen flex items-center justify-center py-10">

<div class="container mx-auto p-4">
    <div class="max-w-2xl mx-auto">
        <div class="bg-slate-800 text-white rounded-xl shadow-2xl overflow-hidden p-6 lg:p-10">

            <h1 class="text-3xl font-extrabold text-indigo-400 mb-6 border-b border-slate-700 pb-4 text-center">
                Modifier Mon Profil & Infos Client
            </h1>

            <!-- Messages d'erreurs globaux -->
            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-800 bg-opacity-30 border border-red-700 text-red-300 rounded-lg">
                    <p class="font-bold mb-2">Attention, veuillez corriger les erreurs suivantes :</p>
                    <ul class="list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Formulaire de Mise à Jour -->
            <form method="POST" action="{{ route('profile.update') }}" class="space-y-6">
                @csrf
                @method('PATCH')

                <!-- SECTION 1: Informations Utilisateur (User) -->
                <h2 class="text-xl font-semibold text-white border-b border-slate-700 pb-2 mb-4">
                    Compte & Connexion
                </h2>
                
                <!-- Champ Nom (User) -->
                <div>
                    <label for="name" class="block text-sm font-semibold text-slate-300 mb-2">Nom Affiché</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required autocomplete="name"
                           class="w-full px-4 py-3 bg-slate-700 text-white rounded-lg border border-slate-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition duration-300 @error('name') border-red-500 @enderror">
                    @error('name')
                        <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Champ Email (User) -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-300 mb-2">Adresse Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required autocomplete="email"
                           class="w-full px-4 py-3 bg-slate-700 text-white rounded-lg border border-slate-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition duration-300 @error('email') border-red-500 @enderror">
                    @error('email')
                        <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- SECTION 2: Informations Client (Client) -->
                <h2 class="text-xl font-semibold text-white border-b border-slate-700 pt-6 pb-2 mb-4">
                    Informations de Location (Client)
                </h2>

                <!-- Champ Date de Naissance (Client) -->
                <div>
                    <label for="date_naissance" class="block text-sm font-semibold text-slate-300 mb-2">Date de Naissance</label>
                    <input type="date" id="date_naissance" name="date_naissance" value="{{ old('date_naissance', $client->date_naissance) }}" required
                           class="w-full px-4 py-3 bg-slate-700 text-white rounded-lg border border-slate-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition duration-300 @error('date_naissance') border-red-500 @enderror">
                    @error('date_naissance')
                        <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Champ Lieu de Naissance (Client) -->
                <div>
                    <label for="lieu_naissance" class="block text-sm font-semibold text-slate-300 mb-2">Lieu de Naissance</label>
                    <input type="text" id="lieu_naissance" name="lieu_naissance" value="{{ old('lieu_naissance', $client->lieu_naissance) }}" required
                           class="w-full px-4 py-3 bg-slate-700 text-white rounded-lg border border-slate-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition duration-300 @error('lieu_naissance') border-red-500 @enderror">
                    @error('lieu_naissance')
                        <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Champ Pièce d'Identité (Client) -->
                <div>
                    <label for="piece_identite" class="block text-sm font-semibold text-slate-300 mb-2">Numéro de Pièce d'Identité</label>
                    <input type="text" id="piece_identite" name="piece_identite" value="{{ old('piece_identite', $client->piece_identite) }}" required
                           class="w-full px-4 py-3 bg-slate-700 text-white rounded-lg border border-slate-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition duration-300 @error('piece_identite') border-red-500 @enderror">
                    @error('piece_identite')
                        <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Champ Téléphone (Client) -->
                <div>
                    <label for="telephone" class="block text-sm font-semibold text-slate-300 mb-2">Téléphone</label>
                    <input type="tel" id="telephone" name="telephone" value="{{ old('telephone', $client->telephone) }}" required
                           class="w-full px-4 py-3 bg-slate-700 text-white rounded-lg border border-slate-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition duration-300 @error('telephone') border-red-500 @enderror">
                    @error('telephone')
                        <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- SECTION 3: Mot de Passe -->
                <h2 class="text-xl font-semibold text-white border-b border-slate-700 pt-6 pb-2 mb-4">
                    Modification du Mot de Passe (Optionnel)
                </h2>
                <p class="text-sm text-slate-400 mb-4">Laissez les champs vides si vous ne souhaitez pas changer votre mot de passe.</p>

                <!-- Champ Nouveau Mot de Passe -->
                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-300 mb-2">Nouveau Mot de Passe</label>
                    <input type="password" id="password" name="password" autocomplete="new-password"
                           class="w-full px-4 py-3 bg-slate-700 text-white rounded-lg border border-slate-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition duration-300 @error('password') border-red-500 @enderror">
                    @error('password')
                        <p class="text-xs text-red-400 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Champ Confirmation Mot de Passe -->
                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-slate-300 mb-2">Confirmer le Nouveau Mot de Passe</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password"
                           class="w-full px-4 py-3 bg-slate-700 text-white rounded-lg border border-slate-600 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition duration-300">
                </div>

                <!-- Boutons d'Action -->
                <div class="flex justify-end items-center pt-8 border-t border-slate-700">
                    <button type="submit" class="py-3 px-6 border border-transparent rounded-lg shadow-lg text-sm font-bold text-white bg-indigo-600 hover:bg-indigo-700 transition duration-300 ease-in-out transform hover:scale-105">
                        Sauvegarder les Modifications
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>
