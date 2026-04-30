@extends('layouts.app')
@section('title', 'Mes Tâches')
@section('page-title', 'Mes Tâches')

@section('content')

{{-- MESSAGES --}}
@if(session('success'))
    <div class="mb-4 p-4 bg-success/10 border border-success/20
                rounded-xl text-success text-sm">
        {{ session('success') }}
    </div>
@endif

{{-- COMPTEURS --}}
<div class="grid grid-cols-3 gap-4 mb-6">

    <div class="bg-white rounded-2xl p-4 shadow-card text-center">
        <p class="text-2xl font-bold text-warning">{{ $counts['todo'] }}</p>
        <p class="text-xs text-ink/50 mt-1">À faire</p>
    </div>

    <div class="bg-white rounded-2xl p-4 shadow-card text-center">
        <p class="text-2xl font-bold text-primary">{{ $counts['in_progress'] }}</p>
        <p class="text-xs text-ink/50 mt-1">En cours</p>
    </div>

    <div class="bg-white rounded-2xl p-4 shadow-card text-center">
        <p class="text-2xl font-bold text-success">{{ $counts['done'] }}</p>
        <p class="text-xs text-ink/50 mt-1">Terminées</p>
    </div>

</div>

{{-- FILTRES --}}
<div class="bg-white rounded-2xl p-4 shadow-card mb-6">
    <form method="GET" action="{{ route('tasks.index') }}"
          class="flex flex-wrap gap-3 items-end">

        {{-- Filtre statut --}}
        <div>
            <label class="block text-xs font-medium text-ink/50 mb-1">Statut</label>
            <select name="status"
                    class="px-3 py-2 rounded-xl border border-purple-100 text-sm
                           text-ink outline-none focus:border-primary">
                <option value="">Tous les statuts</option>
                <option value="todo"        {{ request('status') === 'todo'        ? 'selected' : '' }}>À faire</option>
                <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>En cours</option>
                <option value="done"        {{ request('status') === 'done'        ? 'selected' : '' }}>Terminé</option>
            </select>
        </div>

        {{-- Filtre catégorie --}}
        <div>
            <label class="block text-xs font-medium text-ink/50 mb-1">Catégorie</label>
            <select name="category_id"
                    class="px-3 py-2 rounded-xl border border-purple-100 text-sm
                           text-ink outline-none focus:border-primary">
                <option value="">Toutes les catégories</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                            {{ request('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Boutons --}}
        <button type="submit"
                class="px-4 py-2 bg-primary text-white rounded-xl text-sm
                       font-medium hover:bg-secondary transition-all duration-200">
            Filtrer
        </button>

        <a href="{{ route('tasks.index') }}"
           class="px-4 py-2 border border-purple-100 text-ink/60 rounded-xl
                  text-sm hover:border-primary hover:text-primary
                  transition-all duration-200">
            Réinitialiser
        </a>

    </form>
</div>

{{-- LISTE DES TÂCHES --}}
<div class="space-y-3">

    @forelse($tasks as $task)

        @php
            $isOverdue = $task->due_date
                      && $task->due_date < now()
                      && $task->status !== 'done';
        @endphp

        <div class="bg-white rounded-2xl p-4 shadow-card
                    hover:shadow-card-hover transition-all duration-200
                    border border-purple-50
                    {{ $isOverdue ? 'border-l-4 border-l-danger' : '' }}">

            <div class="flex items-center gap-4">

                {{-- Indicateur statut --}}
                <div class="w-3 h-3 rounded-full flex-shrink-0
                    {{ $task->status === 'done'        ? 'bg-success' :
                      ($task->status === 'in_progress' ? 'bg-primary' : 'bg-warning') }}">
                </div>

                {{-- Infos tâche --}}
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-ink
                              {{ $task->status === 'done' ? 'line-through opacity-60' : '' }}">
                        {{ $task->title }}
                    </p>
                    <p class="text-xs text-ink/40 mt-0.5">
                        {{ $task->category->name ?? 'Sans catégorie' }}
                    </p>
                </div>

                {{-- Date échéance --}}
                @if($task->due_date)
                    <span class="text-xs {{ $isOverdue ? 'text-danger font-semibold' : 'text-ink/40' }}">
                        {{ $isOverdue ? '⚠ ' : '' }}{{  old('due_date', $task->due_date ? \Carbon\Carbon::parse($task->due_date)->format('Y-m-d') : '') }}
                    </span>
                @endif

                {{-- Badge statut --}}
                <span class="px-3 py-1 rounded-full text-xs font-semibold
                    {{ $task->status === 'done'        ? 'bg-success/10 text-success'  :
                      ($task->status === 'in_progress' ? 'bg-primary/10 text-primary'  :
                                                         'bg-warning/10 text-warning') }}">
                    {{ $task->status === 'done'        ? 'Terminé'  :
                      ($task->status === 'in_progress' ? 'En cours' : 'À faire') }}
                </span>

                {{-- Changement rapide de statut --}}
                <form method="POST"
                      action="{{ route('tasks.updateStatus', $task) }}">
                    @csrf
                    @method('PATCH')
                    <select name="status"
                            onchange="this.form.submit()"
                            class="text-xs border border-purple-100 rounded-lg px-2 py-1
                                   text-ink outline-none focus:border-primary cursor-pointer">
                        <option value="todo"        {{ $task->status === 'todo'        ? 'selected' : '' }}>À faire</option>
                        <option value="in_progress" {{ $task->status === 'in_progress' ? 'selected' : '' }}>En cours</option>
                        <option value="done"        {{ $task->status === 'done'        ? 'selected' : '' }}>Terminé</option>
                    </select>
                </form>

                {{-- Actions --}}
                <div class="flex items-center gap-2">

                    {{-- Modifier --}}
                    <a href="{{ route('tasks.edit', $task) }}"
                       class="p-1.5 rounded-lg text-ink/30 hover:text-primary
                              hover:bg-primary/10 transition-all duration-200">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0
                                     002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828
                                     15H9v-2.828l8.586-8.586z"/>
                        </svg>
                    </a>

                    {{-- Supprimer --}}
                    <form method="POST"
                          action="{{ route('tasks.destroy', $task) }}"
                          onsubmit="return confirm('Supprimer cette tâche ?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="p-1.5 rounded-lg text-ink/30 hover:text-danger
                                       hover:bg-danger/10 transition-all duration-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0
                                         01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0
                                         00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                        </button>
                    </form>

                </div>

            </div>
        </div>

    @empty
        {{-- Aucune tâche --}}
        <div class="bg-white rounded-2xl p-12 shadow-card text-center">
            <div class="w-16 h-16 bg-primary/10 rounded-2xl flex items-center
                        justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0
                             002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0
                             002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
            <p class="text-ink font-semibold mb-2">Aucune tâche trouvée</p>
            <p class="text-ink/40 text-sm mb-4">
                Commencez par créer votre première tâche !
            </p>
            <a href="{{ route('tasks.create') }}"
               class="inline-flex items-center gap-2 px-4 py-2 bg-primary
                      text-white rounded-xl text-sm font-medium
                      hover:bg-secondary transition-all duration-200">
                Créer une tâche
            </a>
        </div>

    @endforelse

</div>

{{-- PAGINATION --}}
@if($tasks->hasPages())
    <div class="mt-6">
        {{ $tasks->links() }}
    </div>
@endif

{{-- FAB --}}
<a href="{{ route('tasks.create') }}"
   class="fixed bottom-8 right-8 w-14 h-14 bg-primary hover:bg-secondary
          text-white rounded-2xl shadow-btn hover:shadow-xl
          transition-all duration-200 flex items-center justify-center z-40
          hover:scale-110">
    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
    </svg>
</a>

@endsection