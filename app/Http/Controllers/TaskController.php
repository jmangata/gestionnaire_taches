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
        $tasks= Task::where('user_id', Auth::id())->get();
        return view ('app', compact('task'));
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
    {
        $validated = $request->valide([
            'titre' => 'required'
        ]);
        $validated['status']= 0;
        $validated['status']= Auth::id();
        Task::create($validated);
        return redirect()->route('index.app');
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
       if (Task::where ($task['user_id'])->exists()); {
        return redirect()->back()->with('error', 'Cet email est déjà utilisé.');
       }          
       $task->update(['state'=> 1]);
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $tasks)
    {
      $task = Task::all();
      $tasks->delete();
      return redirect()->route('index');
        //
    }
}
