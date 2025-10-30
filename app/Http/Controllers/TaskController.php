<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
     public function index()

    {
        // Récupère toutes les tâches où l'ID utilisateur correspond à l'utilisateur connecté
        // Auth::id() retourne l'ID de l'utilisateur actuellement authentifié
        $tasks= Task::where('user_id', Auth::id())->get();
        // Retourne la vue 'formulaire' avec les données des tâches
        // compact('tasks') crée un tableau associatif ['tasks' => $tasks] pour la vue
        return view ('formulaire', compact('tasks'));
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    { {
        // Valide les données entrantes du formulaire
        // Si la validation échoue, Laravel redirige automatiquement avec les erreurs
        $validated = $request->validate([ // Correction: validate() au lieu de valide()
            'titre' => 'required|string|max:255'
        ]);
        
        $validated['state'] = 0; // Statut par défaut
        $validated['user_id'] = Auth::id(); // Assigner l'utilisateur connecté
        
        Task::create($validated);


        // with() stocke un message flash dans la session pour l'affichage
        return redirect()->route('index.formulaire')->with('success', 'Tâche créée avec succès!');
    }

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task)
    {
        // Vérifie que l'utilisateur connecté est bien le propriétaire de la tâche
        // Cette sécurité empêche les utilisateurs de modifier les tâches d'autres personnes
        if ($task->user_id !== Auth::id()) {
            // Redirige en arrière avec un message d'erreur si non autorisé
            return redirect()->back()->with('error', 'Vous n\'êtes pas autorisé à modifier cette tâche.');
        }
        
        // Met à jour le statut de la tâche à 1 (terminée)
        // Dans une version future, on pourrait permettre plus de champs modifiables
        $task->update(['state' => 1]);
        
        // Redirige vers la liste avec un message de succès
        return redirect()->route('index.formulaire')->with('success', 'Tâche mise à jour!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
     // Vérifie que l'utilisateur connecté est bien le propriétaire de la tâche
        // Sécurité essentielle pour empêcher la suppression de tâches d'autres utilisateurs
        if ($task->user_id !== Auth::id()) {
            return redirect()->back()->with('error', 'Vous n\'êtes pas autorisé à supprimer cette tâche.');
        }
        
        // Supprime la tâche de la base de données
        $task->delete();
        
        // Redirige vers la liste des tâches avec un message de succès
        // NOTE: 'index' doit être remplacé par le nom correct de votre route
        return redirect()->route('index.formulaire')->with('success', 'Tâche supprimée!');
    }
}
