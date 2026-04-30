{{--
    ============================================================
    DASHBOARD — resources/views/dashboard/index.blade.php
    Vue d'ensemble du projet avec métriques et tâches récentes (image 2)
    ============================================================
--}}
@extends('layouts.app')
 
@section('title', 'Dashboard')
@section('page-title', 'Project Dashboard')
 
@section('content')
 
{{-- ===== MÉTRIQUES STATISTIQUES ===== --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
 
    @php
        $statCards = [
            [
                'label' => 'Active Tasks',
                'value' => ($stats['active'] ?? 42),
                'trend' => '+12%',
                'up'    => true,
                'color' => 'bg-primary/10 text-primary',
                'icon'  => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2',
            ],
            [
                'label' => 'In Progress',
                'value' => ($stats['progress'] ?? 18),
                'trend' => '+5%',
                'up'    => true,
                'color' => 'bg-warning/10 text-warning',
                'icon'  => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
            ],
            [
                'label' => 'Completed',
                'value' => ($stats['completed'] ?? 124),
                'trend' => '+18%',
                'up'    => true,
                'color' => 'bg-success/10 text-success',
                'icon'  => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
            ],
            [
                'label' => 'Overdue',
                'value' => ($stats['overdue'] ?? 3),
                'trend' => '-2%',
                'up'    => false,
                'color' => 'bg-danger/10 text-danger',
                'icon'  => 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z',
            ],
        ];
    @endphp
 
    @foreach ($statCards as $stat)
        <div class="bg-surface rounded-2xl p-5 shadow-card hover:shadow-card-hover transition-all duration-200 group">
            <div class="flex items-start justify-between mb-4">
                {{-- Icône colorée --}}
                <div class="w-10 h-10 rounded-xl {{ $stat['color'] }} flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $stat['icon'] }}"/>
                    </svg>
                </div>
                {{-- Badge tendance --}}
                <span class="flex items-center gap-1 text-xs font-semibold
                             {{ $stat['up'] ? 'text-success' : 'text-danger' }}">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        @if ($stat['up'])
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                        @else
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"/>
                        @endif
                    </svg>
                    {{ $stat['trend'] }}
                </span>
            </div>
            <p class="text-3xl font-bold text-ink">{{ $stat['value'] }}</p>
            <p class="text-sm text-ink/50 mt-1">{{ $stat['label'] }}</p>
        </div>
    @endforeach
</div>
 
{{-- ===== CONTENU PRINCIPAL : tâches + sidebar droite ===== --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
 
    {{-- ===== COLONNE GAUCHE : Tâches récentes ===== --}}
    <div class="lg:col-span-2 space-y-4">
 
        {{-- En-tête section --}}
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-base font-bold text-ink">Recent Tasks</h2>
                <p class="text-xs text-ink/40 mt-0.5">Keep track of your current workflow</p>
            </div>
            <div class="flex items-center gap-2">
                {{-- Bouton filtre --}}
                <button class="flex items-center gap-1.5 px-3 py-2 text-xs font-medium text-ink/60 border border-purple-100 rounded-xl hover:border-primary hover:text-primary transition-all">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                    </svg>
                    Filter
                </button>
                <a href="{{ route('tasks.index') }}" class="text-xs font-semibold text-primary hover:text-secondary transition-colors">
                    View All
                </a>
            </div>
        </div>
 
        {{-- Liste des tâches --}}
        <div class="space-y-3">
 
            @php
                $taskList = $recentTasks ?? [
                    [
                        'id'       => 1,
                        'title'    => 'Quarterly Financial Audit Report',
                        'team'     => 'Finance Ops',
                        'due'      => 'Yesterday',
                        'priority' => 'High',
                        'overdue'  => true,
                        'avatar'   => 'https://i.pravatar.cc/32?img=5',
                    ],
                    [
                        'id'       => 2,
                        'title'    => 'UI Refresh — Dashboard Components',
                        'team'     => 'Design System',
                        'due'      => 'In 2 days',
                        'priority' => 'Medium',
                        'overdue'  => false,
                        'avatar'   => 'https://i.pravatar.cc/32?img=9',
                    ],
                    [
                        'id'       => 3,
                        'title'    => 'API Endpoint Optimization',
                        'team'     => 'Platform Eng',
                        'due'      => 'In 4 days',
                        'priority' => 'High',
                        'overdue'  => false,
                        'avatar'   => 'https://i.pravatar.cc/32?img=12',
                    ],
                    [
                        'id'       => 4,
                        'title'    => 'User Onboarding Documentation',
                        'team'     => 'Product Marketing',
                        'due'      => 'Next Week',
                        'priority' => 'Low',
                        'overdue'  => false,
                        'avatar'   => 'https://i.pravatar.cc/32?img=15',
                    ],
                ];
            @endphp
 
            @foreach ($taskList as $task)
                @php
                    $priorityClasses = [
                        'High'   => 'bg-red-50 text-danger border-red-100',
                        'Medium' => 'bg-orange-50 text-warning border-orange-100',
                        'Low'    => 'bg-green-50 text-success border-green-100',
                    ];
                    $borderClass = $task['overdue'] ? 'border-l-danger' : 'border-l-transparent';
                @endphp
 
                <div class="bg-surface rounded-2xl p-4 shadow-card hover:shadow-card-hover transition-all duration-200 border border-purple-50 border-l-4 {{ $borderClass }} group">
                    <div class="flex items-center gap-4">
                        {{-- Icône statut --}}
                        <div class="w-8 h-8 rounded-full border-2 {{ $task['overdue'] ? 'border-danger/30 bg-danger/5' : 'border-purple-100 bg-purple-50' }} flex items-center justify-center flex-shrink-0">
                            <div class="w-2 h-2 rounded-full {{ $task['overdue'] ? 'bg-danger' : 'bg-primary/30' }}"></div>
                        </div>
 
                        {{-- Infos tâche --}}
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-ink truncate group-hover:text-primary transition-colors">
                                <a href="{{ route('tasks.edit', $task['id']) }}">{{ $task['title'] }}</a>
                            </p>
                            <p class="text-xs text-ink/40 mt-0.5">{{ $task['team'] }}</p>
                        </div>
 
                        {{-- Due date --}}
                        <div class="text-right flex-shrink-0">
                            <p class="text-[10px] font-semibold uppercase tracking-wide text-ink/30">Due Date</p>
                            <p class="text-xs font-medium {{ $task['overdue'] ? 'text-danger' : 'text-ink/60' }} mt-0.5">
                                {{ $task['due'] }}
                            </p>
                        </div>
 
                        {{-- Badge priorité --}}
                        <span class="px-2.5 py-1 text-[11px] font-semibold rounded-lg border
                                     {{ $priorityClasses[$task['priority']] }}">
                            {{ $task['priority'] }}
                        </span>
 
                        {{-- Avatar assigné --}}
                        <img src="{{ $task['avatar'] }}" alt="Assignee"
                             class="w-8 h-8 rounded-full ring-2 ring-white object-cover flex-shrink-0">
 
                        {{-- Menu contextuel --}}
                        <button class="text-ink/20 hover:text-ink/60 opacity-0 group-hover:opacity-100 transition-all">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 5a1.5 1.5 0 110-3 1.5 1.5 0 010 3zm0 7a1.5 1.5 0 110-3 1.5 1.5 0 010 3zm0 7a1.5 1.5 0 110-3 1.5 1.5 0 010 3z"/>
                            </svg>
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
 
    {{-- ===== COLONNE DROITE : Progression + Deadlines ===== --}}
    <div class="space-y-4">
 
        {{-- === TEAM PROGRESS === --}}
        <div class="bg-surface rounded-2xl p-5 shadow-card">
            <h3 class="text-base font-bold text-ink mb-1">Team Progress</h3>
            <p class="text-xs text-ink/40 mb-5">Overall completion rate this week</p>
 
            {{-- Donut chart SVG --}}
            <div class="flex justify-center mb-5">
                <div class="relative w-32 h-32">
                    <svg viewBox="0 0 36 36" class="w-32 h-32 -rotate-90">
                        {{-- Fond --}}
                        <circle cx="18" cy="18" r="15.9155" fill="none" stroke="#EDE9FE" stroke-width="3.5"/>
                        {{-- Progression 72% = 72% de (2π × 15.9155) ≈ 72.06 --}}
                        <circle cx="18" cy="18" r="15.9155" fill="none"
                                stroke="#8B5CF6" stroke-width="3.5"
                                stroke-dasharray="72 28"
                                stroke-linecap="round"/>
                    </svg>
                    <div class="absolute inset-0 flex flex-col items-center justify-center">
                        <span class="text-2xl font-bold text-ink">{{ $teamProgress['percentage'] ?? 72 }}%</span>
                        <span class="text-[10px] font-semibold uppercase tracking-wide text-ink/40">Done</span>
                    </div>
                </div>
            </div>
 
            {{-- Barres de progression par phase --}}
            @php
                $phases = $teamProgress['phases'] ?? [
                    ['label' => 'Design Phase',  'value' => 90, 'color' => 'bg-primary'],
                    ['label' => 'Development',   'value' => 45, 'color' => 'bg-accent'],
                ];
            @endphp
 
            <div class="space-y-3">
                @foreach ($phases as $phase)
                    <div>
                        <div class="flex justify-between items-center mb-1">
                            <span class="text-xs font-medium text-ink/60">{{ $phase['label'] }}</span>
                            <span class="text-xs font-bold text-ink">{{ $phase['value'] }}%</span>
                        </div>
                        <div class="h-1.5 bg-purple-50 rounded-full overflow-hidden">
                            <div class="h-full {{ $phase['color'] }} rounded-full transition-all duration-700"
                                 style="width: {{ $phase['value'] }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
 
        {{-- === UPCOMING DEADLINES === --}}
        <div class="bg-surface rounded-2xl p-5 shadow-card">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-bold text-ink">Upcoming Deadlines</h3>
                <span class="text-xs font-semibold text-primary bg-primary/10 px-2 py-0.5 rounded-full">
                    {{ count($upcomingDeadlines ?? []) ?: 5 }} Total
                </span>
            </div>
 
            @php
                $deadlines = $upcomingDeadlines ?? [
                    ['title' => 'Client Feedback Loop',  'remaining' => '2 days remaining'],
                    ['title' => 'Final Asset Handoff',   'remaining' => '3 days remaining'],
                    ['title' => 'Stakeholder Review',    'remaining' => '5 days remaining'],
                    ['title' => 'Beta Deployment',       'remaining' => '7 days remaining'],
                ];
            @endphp
 
            <div class="space-y-1">
                @foreach ($deadlines as $dl)
                    <a href="#" class="flex items-center gap-3 px-2 py-2.5 rounded-xl hover:bg-purple-50 transition-colors group">
                        <span class="w-2 h-2 rounded-full bg-danger flex-shrink-0"></span>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-ink truncate">{{ $dl['title'] }}</p>
                            <p class="text-xs text-ink/40">{{ $dl['remaining'] }}</p>
                        </div>
                        <svg class="w-4 h-4 text-ink/20 group-hover:text-primary flex-shrink-0 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                @endforeach
            </div>
 
            <a href="{{ route('tasks.index') }}"
               class="mt-3 w-full flex items-center justify-center py-2.5 text-xs font-bold tracking-wide uppercase text-ink/40 hover:text-primary transition-colors">
                See Full Schedule
            </a>
        </div>
    </div>
</div>
 
{{-- ===== FAB : Nouvelle tâche ===== --}}
<button
    onclick="window.location='{{ route('tasks.create') }}'"
    class="fixed bottom-8 right-8 w-14 h-14 bg-primary hover:bg-secondary text-white rounded-2xl shadow-btn hover:shadow-xl transition-all duration-200 flex items-center justify-center z-40">
    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
    </svg>
</button>
 
@endsection
 