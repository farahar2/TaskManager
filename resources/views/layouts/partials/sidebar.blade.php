<aside x-data="{ collapsed: false }"
       :class="collapsed ? 'w-16' : 'w-60'"
       class="flex flex-col border-r border-purple-100
              transition-all duration-300 flex-shrink-0 h-full"
       style="background: linear-gradient(180deg, #6D28D9 0%, #4C1D95 100%);">

    {{-- LOGO --}}
    <div class="flex items-center gap-3 px-5 py-5 border-b border-white/10">

        <div class="w-9 h-9 rounded-xl bg-white/20 flex items-center justify-center flex-shrink-0">
            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0
                         002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0
                         002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
            </svg>
        </div>

        <span x-show="!collapsed" class="font-bold text-lg text-white">
            TaskFlow
        </span>

        <button @click="collapsed = !collapsed"
                class="ml-auto text-white/40 hover:text-white transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/>
            </svg>
        </button>

    </div>

    {{-- NAVIGATION --}}
    <nav class="flex-1 px-3 py-4 space-y-1">

        {{-- Dashboard --}}
        <a href="{{ route('dashboard') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
                  {{ request()->routeIs('dashboard')
                     ? 'bg-white/20 text-white'
                     : 'text-white/60 hover:bg-white/10 hover:text-white' }}
                  transition-all duration-200">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2
                         m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0
                         011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            <span x-show="!collapsed">Dashboard</span>
        </a>

        {{-- Mes Tâches --}}
        <a href="{{ route('tasks.index') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
                  {{ request()->routeIs('tasks.*')
                     ? 'bg-white/20 text-white'
                     : 'text-white/60 hover:bg-white/10 hover:text-white' }}
                  transition-all duration-200">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0
                         002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0
                         002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            <span x-show="!collapsed">Mes Tâches</span>
        </a>

        {{-- Nouvelle Tâche --}}
        <a href="{{ route('tasks.create') }}"
           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium
                  {{ request()->routeIs('tasks.create')
                     ? 'bg-white/20 text-white'
                     : 'text-white/60 hover:bg-white/10 hover:text-white' }}
                  transition-all duration-200">
            <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M12 4v16m8-8H4"/>
            </svg>
            <span x-show="!collapsed">Nouvelle Tâche</span>
        </a>

    </nav>

    {{-- UTILISATEUR --}}
    @auth
    <div class="px-3 py-4 border-t border-white/10">

        <div x-show="!collapsed"
             class="flex items-center gap-3 px-3 py-2 rounded-xl mb-2">
            <div class="w-9 h-9 rounded-full bg-white/20 flex items-center justify-center flex-shrink-0">
                <span class="text-white font-bold text-sm">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </span>
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-white text-sm font-medium truncate">
                    {{ auth()->user()->name }}
                </p>
                <p class="text-white/50 text-xs truncate">
                    {{ auth()->user()->email }}
                </p>
            </div>
        </div>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl
                           text-white/60 hover:bg-white/10 hover:text-white
                           text-sm font-medium transition-all duration-200">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3
                             3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                <span x-show="!collapsed">Déconnexion</span>
            </button>
        </form>

    </div>
    @endauth

</aside>