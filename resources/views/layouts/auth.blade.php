<!DOCTYPE html>
<html lang="fr" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'TaskFlow')</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary:   '#8B5CF6',
                        secondary: '#6D28D9',
                        accent:    '#A78BFA',
                        bg:        '#FAF8FF',
                        surface:   '#FFFFFF',
                        ink:       '#1E1B4B',
                        success:   '#10B981',
                        danger:    '#F43F5E',
                        warning:   '#F59E0B',
                    },
                    fontFamily: {
                        sans: ['DM Sans', 'sans-serif'],
                    },
                    boxShadow: {
                        'btn': '0 4px 14px 0 rgba(139,92,246,0.35)',
                    }
                }
            }
        }
    </script>

    <style>
        body { font-family: 'DM Sans', sans-serif; }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .animate-in { animation: fadeIn 0.4s ease both; }
    </style>
</head>
<body class="min-h-screen bg-bg flex items-center justify-center p-4">

    <div class="w-full max-w-4xl bg-white rounded-3xl shadow-xl
                overflow-hidden flex min-h-[600px] animate-in">

        {{-- PANNEAU GAUCHE --}}
        <div class="hidden md:flex flex-col w-5/12 p-8 text-white relative overflow-hidden"
             style="background: linear-gradient(135deg, #6D28D9 0%, #8B5CF6 100%);">

            {{-- Décors --}}
            <div class="absolute -top-16 -right-16 w-64 h-64 rounded-full bg-white/5"></div>
            <div class="absolute -bottom-20 -left-10 w-80 h-80 rounded-full bg-black/10"></div>

            {{-- Logo --}}
            <div class="flex items-center gap-2.5 relative z-10">
                <div class="w-8 h-8 rounded-xl bg-white/20 flex items-center justify-center">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0
                                 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0
                                 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                    </svg>
                </div>
                <span class="font-bold text-xl">TaskFlow</span>
            </div>

            {{-- Texte central --}}
            <div class="flex-1 flex flex-col justify-center relative z-10">
                <h2 class="text-3xl font-bold leading-tight mb-4">
                    Gérez vos tâches<br>simplement.
                </h2>
                <p class="text-white/70 text-sm leading-relaxed">
                    Organisez votre travail, suivez vos progrès
                    et atteignez vos objectifs quotidiens.
                </p>

                {{-- Stats --}}
                <div class="flex gap-6 mt-8">
                    <div>
                        <p class="text-2xl font-bold">Simple</p>
                        <p class="text-white/60 text-xs">Interface intuitive</p>
                    </div>
                    <div>
                        <p class="text-2xl font-bold">Sécurisé</p>
                        <p class="text-white/60 text-xs">Données isolées</p>
                    </div>
                </div>
            </div>

            <p class="text-white/30 text-xs relative z-10">
                © {{ date('Y') }} TaskFlow
            </p>
        </div>

        {{-- PANNEAU DROIT --}}
        <div class="flex-1 flex flex-col justify-center px-8 md:px-12 py-10">
            @yield('auth-content')
        </div>

    </div>

</body>
</html>