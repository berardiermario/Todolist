<?php

namespace App\Http\Controllers;

use App\Models\Todolist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TodolistController extends Controller
{
    

    public function __construct()
    {
        $this->middleware('auth');
    }

    // Liste des todos de l'utilisateur connecté
    public function index()
    {
        $todos = Auth::user()
            ->todolists()
            ->latest()
            ->get();

        return view('index', compact('todos'));
    }

    // Création
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $todolist = Todolist::create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('todolist.index')->with('success', 'Tâche créée avec succès!');
    }

    // Affichage d'une todolist
    public function show(Todolist $todolist)
    {
        $this->authorizeTodolist($todolist);

        return response()->json($todolist);
    }

    // Mise à jour
    public function update(Request $request, Todolist $todolist)
    {
        $this->authorizeTodolist($todolist);

        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'is_completed' => 'boolean',
        ]);

        $todolist->update($validated);

        return redirect()->route('todolist.index')->with('success', 'Tâche mise à jour!');
    }

    // Suppression
    public function destroy(Todolist $todolist)
    {
        $this->authorizeTodolist($todolist);

        $todolist->delete();
        return redirect()->route('todolist.index')->with('success', 'Tâche supprimée!');
    }

    // Sécurité : vérifie le propriétaire
    private function authorizeTodolist(Todolist $todolist): void
    {
        if ($todolist->user_id !== Auth::id()) {
            abort(403, 'Accès interdit');
        }
    }




}
