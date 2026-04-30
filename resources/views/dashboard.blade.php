@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

{{-- ===== MÉTRIQUES STATISTIQUES ===== --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

    {{-- À faire --}}
    <div class="bg-white rounded-2xl p-5 shadow-card hover:shadow-card-hover
                transition-all duration-200">
        <div class="flex items-start justify-between mb-4">
            <div class="w-10 h-10 rounded-xl bg-warning/10 flex items-center justify-center">
                <svg class="w-5 h-5 text-warning" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
        </div>
        <p class="text-3xl font-bold text-ink">{{ $counts['à faire'] ?? 0 }}</p>
        <p class="text-sm text-ink/50 mt-1">À faire</p>
    </div>

    {{-- En cours --}}
    <div class="bg-white rounded-2xl p-5 shadow-card hover:shadow-card-hover
                transition-all duration-200">
        <div class="flex items-start justify-between mb-4">
            <div class="w-10 h-10 rounded-xl bg-primary/10 flex items-center justify-center">
                <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
        <p class="text-3xl font-bold text-ink">{{ $counts['en cours'] ?? 0 }}</p>
        <p class="text-sm text-ink/50 mt-1">En cours</p>
    </div>

    {{-- Terminées --}}
    <div class="bg-white rounded-2xl p-5 shadow-card hover:shadow-card-hover
                transition-all duration-200">
        <div class="flex items-start justify-between mb-4">
            <div class="w-10 h-10 rounded-xl bg-success/10 flex items-center justify-center">
                <svg class="w-5 h-5 text-success" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
        <p class="text-3xl font-bold text-ink">{{ $counts['terminé'] ?? 0 }}</p>
        <p class="text-sm text-ink/50 mt-1">Terminées</p>
    </div>

    {{-- En retard --}}
    <div class="bg-white rounded-2xl p-5 shadow-card hover:shadow-card-hover
                transition-all duration-200">
        <div class="flex items-start justify-between mb-4">
            <div class="w-10 h-10 rounded-xl bg-danger/10 flex items-center justify-center">
                <svg class="w-5 h-5 text-danger" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
        </div>
        <p class="text-3xl font-bold text-ink">{{ $overdueCount ?? 0 }}</p>
        <p class="text-sm text-ink/50 mt-1">En retard</p>
    </div>

</div>

{{-- ===== CONTENU PRINCIPAL ===== --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- ===== COLONNE GAUCHE : Tâches récentes ===== --}}
    <div class="lg:col-span-2 space-y-4">

        {{-- En-tête --}}
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-base font-bold text-ink">Tâches récentes</h2>
                <p class="text-xs text-ink/40 mt-0.5">Vos 5 dernières tâches</p>
            </div>
            <a href="{{ route('tasks.index') }}"
               class="text-xs font-semibold text-primary hover:text-secondary transition-colors">
                Voir tout →
            </a>
        </div>

        {{-- Liste des tâches --}}
        <div class="space-y-3">

            @php
                $statusClasses = [
                    'à faire'        => 'bg-warning/10 text-warning border-warning/20',
                    'en cours' => 'bg-primary/10 text-primary border-primary/20',
                    'terminé'        => 'bg-success/10 text-success border-success/20',
                ];

                $statusLabels = [
                    'à faire'        => 'À faire',
                    'en cours' => 'En cours',
                    'terminé'        => 'Terminé',
                ];
            @endphp

            @forelse($recentTasks as $task)

                @php
                    $isOverdue = $task->due_date
                              && $task->due_date < now()
                              && $task->status !== 'terminé';
                @endphp

                <div class="bg-white rounded-2xl p-4 shadow-card
                            hover:shadow-card-hover transition-all duration-200
                            border border-purple-50
                            {{ $isOverdue ? 'border-l-4 border-l-danger' : '' }}
                            group">

                    <div class="flex items-center gap-4">

                        {{-- Point statut --}}
                        <div class="w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0
                                    {{ $isOverdue
                                        ? 'border-2 border-danger/30 bg-danger/5'
                                        : 'border-2 border-purple-100 bg-purple-50' }}">
                            <div class="w-2 h-2 rounded-full
                                {{ $task->status === 'terminé'        ? 'bg-success'  :
                                  ($task->status === 'en cours' ? 'bg-primary'  :
                                  ($isOverdue                      ? 'bg-danger'   : 'bg-warning')) }}">
                            </div>
                        </div>

                        {{-- Titre + catégorie --}}
                        <div class="flex-1 min-w-0">
                            <a href="{{ route('tasks.edit', $task) }}"
                               class="text-sm font-semibold text-ink truncate
                                      group-hover:text-primary transition-colors
                                      {{ $task->status === 'terminé' ? 'line-through opacity-60' : '' }}
                                      block">
                                {{ $task->title }}
                            </a>
                            <p class="text-xs text-ink/40 mt-0.5">
                                {{ $task->category->name ?? 'Sans catégorie' }}
                            </p>
                        </div>

                        {{-- Date --}}
                        @if($task->due_date)
                            <div class="text-right flex-shrink-0">
                                <p class="text-[10px] font-semibold uppercase tracking-wide text-ink/30">
                                    Échéance
                                </p>
                                <p class="text-xs font-medium mt-0.5
                                          {{ $isOverdue ? 'text-danger' : 'text-ink/60' }}">
                                    {{ $isOverdue ? '⚠ ' : '' }}{{ \Carbon\Carbon::parse($task->due_date)->format('d/m/Y') }}
                                </p>
                            </div>
                        @endif

                        {{-- Badge statut --}}
                        <span class="px-2.5 py-1 text-[11px] font-semibold rounded-lg border flex-shrink-0
                                     {{ $statusClasses[$task->status] ?? 'bg-gray-100 text-gray-500 border-gray-200' }}">
                            {{ $statusLabels[$task->status] ?? 'Inconnu' }}
                        </span>

                        {{-- Bouton modifier --}}
                        <a href="{{ route('tasks.edit', $task) }}"
                           class="p-1.5 rounded-lg text-ink/20 hover:text-primary
                                  hover:bg-primary/10 transition-all duration-200
                                  opacity-0 group-hover:opacity-100">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0
                                         002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828
                                         15H9v-2.828l8.586-8.586z"/>
                            </svg>
                        </a>

                    </div>
                </div>

            @empty

                {{-- Aucune tâche --}}
                <div class="bg-white rounded-2xl p-8 shadow-card text-center">
                    <div class="w-12 h-12 bg-primary/10 rounded-xl flex items-center
                                justify-center mx-auto mb-3">
                        <svg class="w-6 h-6 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0
                                     002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0
                                     002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                    </div>
                    <p class="text-ink font-semibold mb-1">Aucune tâche</p>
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
    </div>

    {{-- ===== COLONNE DROITE ===== --}}
    <div class="space-y-4">

        {{-- Progression --}}
        <div class="bg-white rounded-2xl p-5 shadow-card">
            <h3 class="text-base font-bold text-ink mb-1">Ma progression</h3>
            <p class="text-xs text-ink/40 mb-5">Taux de complétion global</p>

            {{-- Calcul du pourcentage --}}
            @php
                $total = ($counts['à faire'] ?? 0)
                       + ($counts['en cours'] ?? 0)
                       + ($counts['terminé'] ?? 0);

                $percentage = $total > 0
                    ? round(($counts['terminé'] / $total) * 100)
                    : 0;

                $dasharray = $percentage . ' ' . (100 - $percentage);
            @endphp

            {{-- Donut SVG --}}
            <div class="flex justify-center mb-5">
                <div class="relative w-32 h-32">
                    <svg viewBox="0 0 36 36" class="w-32 h-32 -rotate-90">
                        <circle cx="18" cy="18" r="15.9155" fill="none"
                                stroke="#EDE9FE" stroke-width="3.5"/>
                        <circle cx="18" cy="18" r="15.9155" fill="none"
                                stroke="#8B5CF6" stroke-width="3.5"
                                stroke-dasharray="{{ $dasharray }}"
                                stroke-linecap="round"/>
                    </svg>
                    <div class="absolute inset-0 flex flex-col items-center justify-center">
                        <span class="text-2xl font-bold text-ink">{{ $percentage }}%</span>
                        <span class="text-[10px] font-semibold uppercase tracking-wide text-ink/40">
                            Terminé
                        </span>
                    </div>
                </div>
            </div>

            {{-- Barres par statut --}}
            <div class="space-y-3">

                <div>
                    <div class="flex justify-between mb-1">
                        <span class="text-xs text-ink/60">À faire</span>
                        <span class="text-xs font-bold text-ink">{{ $counts['à faire'] ?? 0 }}</span>
                    </div>
                    <div class="h-1.5 bg-purple-50 rounded-full overflow-hidden">
                        <div class="h-full bg-warning rounded-full"
                             style="width: {{ $total > 0 ? round(($counts['à faire'] / $total) * 100) : 0 }}%">
                        </div>
                    </div>
                </div>

                <div>
                    <div class="flex justify-between mb-1">
                        <span class="text-xs text-ink/60">En cours</span>
                        <span class="text-xs font-bold text-ink">{{ $counts['en cours'] ?? 0 }}</span>
                    </div>
                    <div class="h-1.5 bg-purple-50 rounded-full overflow-hidden">
                        <div class="h-full bg-primary rounded-full"
                             style="width: {{ $total > 0 ? round(($counts['en cours'] / $total) * 100) : 0 }}%">
                        </div>
                    </div>
                </div>

                <div>
                    <div class="flex justify-between mb-1">
                        <span class="text-xs text-ink/60">Terminées</span>
                        <span class="text-xs font-bold text-ink">{{ $counts['terminé'] ?? 0 }}</span>
                    </div>
                    <div class="h-1.5 bg-purple-50 rounded-full overflow-hidden">
                        <div class="h-full bg-success rounded-full"
                             style="width: {{ $percentage }}%">
                        </div>
                    </div>
                </div>

            </div>
        </div>

        {{-- Tâches en retard --}}
        <div class="bg-white rounded-2xl p-5 shadow-card">

            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-bold text-ink">En retard</h3>
                <span class="text-xs font-semibold text-danger bg-danger/10
                             px-2 py-0.5 rounded-full">
                    {{ $overdueCount ?? 0 }} tâche(s)
                </span>
            </div>

            @if(($overdueCount ?? 0) > 0)
                <p class="text-sm text-ink/50 mb-4">
                    Vous avez {{ $overdueCount }} tâche(s) dont la date est dépassée.
                </p>
                <a href="{{ route('tasks.index', ['status' => 'todo']) }}"
                   class="w-full flex items-center justify-center py-2.5 px-4
                          bg-danger/10 text-danger text-sm font-semibold rounded-xl
                          hover:bg-danger/20 transition-colors duration-200">
                    Voir les tâches en retard
                </a>
            @else
                <div class="text-center py-4">
                    <p class="text-2xl mb-2">🎉</p>
                    <p class="text-sm text-ink/50">
                        Aucune tâche en retard !
                    </p>
                </div>
            @endif

        </div>

        {{-- Lien vers toutes les tâches --}}
        <a href="{{ route('tasks.index') }}"
           class="w-full flex items-center justify-center gap-2 py-3 px-4
                  bg-primary text-white text-sm font-semibold rounded-xl
                  hover:bg-secondary transition-all duration-200
                  hover:scale-[1.02] shadow-btn">
            Voir toutes mes tâches →
        </a>

    </div>

</div>

@endsection