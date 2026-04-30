<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Category;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // ────────────────────────────────────────
    // Liste des tâches + filtres
    // ────────────────────────────────────────
    public function index(Request $request)
    {
        // On récupère uniquement les tâches de l'utilisateur connecté
        $query = Task::where('user_id', auth()->id())
                     ->with('category');

        // Filtre par statut (optionnel)
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filtre par catégorie (optionnel)
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Récupération avec pagination
        $tasks      = $query->latest()->paginate(8);
        $categories = Category::all();

        // Compteurs par statut
        $counts = [
            'todo'        => Task::where('user_id', auth()->id())
                                 ->where('status', 'todo')->count(),
            'in_progress' => Task::where('user_id', auth()->id())
                                 ->where('status', 'in_progress')->count(),
            'done'        => Task::where('user_id', auth()->id())
                                 ->where('status', 'done')->count(),
        ];

        return view('tasks.index', compact('tasks', 'categories', 'counts'));
    }

    // ────────────────────────────────────────
    // Formulaire de création
    // ────────────────────────────────────────
    public function create()
    {
        $categories = Category::all();
        return view('tasks.create', compact('categories'));
    }

    // ────────────────────────────────────────
    // Enregistrement d'une nouvelle tâche
    // ────────────────────────────────────────
    public function store(Request $request)
    {
        // Validation des données
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'due_date'    => 'nullable|date',
            'status'      => 'in:todo,in_progress,done',
        ]);

        // Création de la tâche
        Task::create([
            'title'       => $validated['title'],
            'description' => $validated['description'],
            'category_id' => $validated['category_id'],
            'due_date'    => $validated['due_date'],
            'status'      => $validated['status'] ?? 'todo',
            'user_id'     => auth()->id(),
        ]);

        return redirect()->route('tasks.index')
                         ->with('success', 'Tâche créée avec succès.');
    }

    // ────────────────────────────────────────
    // Formulaire de modification
    // ────────────────────────────────────────
    public function edit(Task $task)
    {
        // Vérification que la tâche appartient à l'utilisateur connecté
        if ($task->user_id !== auth()->id()) {
            abort(403);
        }

        $categories = Category::all();
        return view('tasks.edit', compact('task', 'categories'));
    }

    // ────────────────────────────────────────
    // Enregistrement des modifications
    // ────────────────────────────────────────
    public function update(Request $request, Task $task)
    {
        // Vérification propriété
        if ($task->user_id !== auth()->id()) {
            abort(403);
        }

        // Validation
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'due_date'    => 'nullable|date',
            'status'      => 'in:todo,in_progress,done',
        ]);

        // Mise à jour
        $task->update([
            'title'       => $validated['title'],
            'description' => $validated['description'],
            'category_id' => $validated['category_id'],
            'due_date'    => $validated['due_date'],
            'status'      => $validated['status'] ?? $task->status,
        ]);

        return redirect()->route('tasks.index')
                         ->with('success', 'Tâche modifiée avec succès.');
    }

    // ────────────────────────────────────────
    // Suppression d'une tâche
    // ────────────────────────────────────────
    public function destroy(Task $task)
    {
        // Vérification propriété
        if ($task->user_id !== auth()->id()) {
            abort(403);
        }

        $task->delete();

        return redirect()->route('tasks.index')
                         ->with('success', 'Tâche supprimée avec succès.');
    }

    // ────────────────────────────────────────
    // Changement rapide de statut (US7)
    // ────────────────────────────────────────
    public function updateStatus(Request $request, Task $task)
    {
        // Vérification propriété
        if ($task->user_id !== auth()->id()) {
            abort(403);
        }

        // Validation
        $request->validate([
            'status' => 'required|in:todo,in_progress,done',
        ]);

        // Mise à jour du statut uniquement
        $task->update(['status' => $request->status]);

        return redirect()->route('tasks.index')
                         ->with('success', 'Statut mis à jour.');
    }
}