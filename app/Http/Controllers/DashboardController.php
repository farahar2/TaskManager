<?php

namespace App\Http\Controllers;

use App\Models\Task;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        // Tâches récentes de l'utilisateur
        $recentTasks = Task::where('user_id', $userId)
                           ->with('category')
                           ->latest()
                           ->take(5)
                           ->get();

        // Compteurs par statut
        $counts = [
            'todo'        => Task::where('user_id', $userId)
                                 ->where('status', 'à faire')->count(),
            'in_progress' => Task::where('user_id', $userId)
                                 ->where('status', 'en cours')->count(),
            'done'        => Task::where('user_id', $userId)
                                 ->where('status', 'terminé')->count(),
        ];

        // Tâches en retard
        $overdueCount = Task::where('user_id', $userId)
                            ->where('due_date', '<', now())
                            ->where('status', '!=', 'terminé')
                            ->count();

        return view('dashboard.index', compact(
            'recentTasks',
            'counts',
            'overdueCount'
        ));
    }
}