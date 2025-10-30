<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Gestion des Tâches</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <!-- En-tête -->
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">Gestionnaire de Tâches</h1>
            <p class="text-gray-600">Organisez votre quotidien en toute simplicité</p>
        </div>

        <div class="max-w-4xl mx-auto">
            <!-- Carte du formulaire de création -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-8">
                <h2 class="text-xl font-semibold text-gray-700 mb-4">➕ Créer une nouvelle tâche</h2>
                
                <form method="POST" action="{{ route('tasks.store') }}" class="space-y-4">
                    @csrf
                    <div class="flex gap-4">
                        <input 
                            type="text" 
                            name="titre" 
                            placeholder="Quelle est votre prochaine tâche ?" 
                            required
                            class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition-all duration-200"
                        >
                        <button 
                            type="submit"
                            class="px-6 py-2 bg-blue-500 text-white font-medium rounded-lg hover:bg-blue-600 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all duration-200 transform hover:scale-105"
                        >
                            ➕ Ajouter
                        </button>
                    </div>
                </form>
            </div>

            <!-- Section des messages -->
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6 transition-all duration-300">
                    ✅ {{ session('success') }}
                </div>
            @endif
            
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6 transition-all duration-300">
                    ❌ {{ session('error') }}
                </div>
            @endif

            <!-- Section des tâches -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="bg-gray-50 px-6 py-4 border-b">
                    <h2 class="text-xl font-semibold text-gray-700">📋 Mes Tâches</h2>
                </div>
                
                <div class="divide-y divide-gray-100">
                    @forelse ($tasks as $task)
                        <div class="p-6 hover:bg-gray-50 transition-all duration-200">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-4">
                                    <!-- Statut -->
                                    <div class="flex-shrink-0">
                                        @if($task->state)
                                            <span class="px-3 py-1 bg-green-100 text-green-800 text-sm font-medium rounded-full">
                                                ✅ Terminée
                                            </span>
                                        @else
                                            <span class="px-3 py-1 bg-yellow-100 text-yellow-800 text-sm font-medium rounded-full">
                                                ⏳ En cours
                                            </span>
                                        @endif
                                    </div>
                                    
                                    <!-- Titre de la tâche -->
                                    <div class="flex-1">
                                        <h3 class="text-lg font-medium text-gray-800 @if($task->state) line-through text-gray-500 @endif">
                                            {{ $task->titre }}
                                        </h3>
                                        <p class="text-sm text-gray-500 mt-1">
                                            {{-- Créée le {{ $task->created_at->format('d/m/Y à H:i') }} --}}
                                        </p>
                                    </div>
                                </div>
                                
                                <!-- Actions -->
                                <div class="flex items-center space-x-2">
                                    @if(!$task->state)
                                        <form method="POST" action="{{ route('tasks.update', $task) }}">
                                            @csrf
                                            @method('PUT')
                                            <button 
                                                type="submit"
                                                class="px-4 py-2 bg-green-500 text-white text-sm font-medium rounded-lg hover:bg-green-600 focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition-all duration-200 transform hover:scale-105"
                                            >
                                                ✅ Terminer
                                            </button>
                                        </form>
                                    @endif
                                    
                                    <form method="POST" action="{{ route('tasks.destroy', $task) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button 
                                            type="submit" 
                                            onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette tâche ?')"
                                            class="px-4 py-2 bg-red-500 text-white text-sm font-medium rounded-lg hover:bg-red-600 focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition-all duration-200 transform hover:scale-105"
                                        >
                                            🗑️ Supprimer
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <!-- État vide -->
                        <div class="text-center py-12">
                            <div class="text-gray-400 text-6xl mb-4">📝</div>
                            <h3 class="text-xl font-medium text-gray-500 mb-2">Aucune tâche pour le moment</h3>
                            <p class="text-gray-400">Commencez par créer votre première tâche ci-dessus !</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Statistiques -->
            @if($tasks->count() > 0)
                <div class="mt-6 bg-blue-50 rounded-lg p-4">
                    <div class="flex justify-between items-center text-sm text-blue-800">
                        <span>📊 Total : {{ $tasks->count() }} tâche(s)</span>
                        <span>
                            ✅ {{ $tasks->where('state', 1)->count() }} terminée(s) • 
                            ⏳ {{ $tasks->where('state', 0)->count() }} en cours
                        </span>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Footer -->
    <footer class="mt-12 text-center text-gray-500 text-sm py-4">
        <p>Gestionnaire de tâches • {{ date('Y') }}</p>
    </footer>
</body>
</html>