<header class="flex items-center justify-between px-6 py-4 bg-white
               border-b border-purple-50 flex-shrink-0">

    {{-- TITRE --}}
    <div>
        <h1 class="text-xl font-bold text-ink">
            @yield('page-title', 'Dashboard')
        </h1>
        <p class="text-xs text-ink/40 mt-0.5">
            {{ now()->format('l, F j, Y') }}
        </p>
    </div>

    {{-- ACTIONS --}}
    <div class="flex items-center gap-3">

        {{-- Bouton nouvelle tâche --}}
        <a href="{{ route('tasks.create') }}"
           class="flex items-center gap-2 px-4 py-2 rounded-xl
                  bg-primary text-white text-sm font-medium
                  hover:bg-secondary transition-all duration-200
                  hover:scale-105 shadow-btn">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Nouvelle tâche
        </a>

        {{-- Avatar --}}
        @auth
        <div x-data="{ open: false }" class="relative">

            <button @click="open = !open">
                <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=8B5CF6&color=fff"
                     alt="Avatar"
                     class="w-9 h-9 rounded-full ring-2 ring-primary/20
                            hover:ring-primary transition-all">
            </button>

            <div x-show="open"
                 @click.away="open = false"
                 x-transition:enter="transition ease-out duration-150"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 class="absolute right-0 mt-2 w-48 bg-white rounded-2xl
                        shadow-card-hover border border-purple-50 py-2 z-50">

                <div class="px-4 py-2 border-b border-purple-50 mb-1">
                    <p class="text-sm font-semibold text-ink">
                        {{ auth()->user()->name }}
                    </p>
                    <p class="text-xs text-ink/40">
                        {{ auth()->user()->email }}
                    </p>
                </div>

                <a href="{{ route('tasks.index') }}"
                   class="flex items-center gap-2 px-4 py-2 text-sm
                          text-ink/70 hover:bg-purple-50 hover:text-primary
                          transition-colors duration-200">
                    Mes tâches
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="flex w-full items-center gap-2 px-4 py-2
                                   text-sm text-danger hover:bg-red-50
                                   transition-colors duration-200">
                        Déconnexion
                    </button>
                </form>

            </div>
        </div>
        @endauth

    </div>
</header>