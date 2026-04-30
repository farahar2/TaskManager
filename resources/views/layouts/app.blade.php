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
                        'card':      '0 2px 8px 0 rgba(139,92,246,0.08)',
                        'card-hover':'0 8px 24px 0 rgba(139,92,246,0.16)',
                        'btn':       '0 4px 14px 0 rgba(139,92,246,0.35)',
                    }
                }
            }
        }
    </script>

    <style>
        body { font-family: 'DM Sans', sans-serif; background-color: #FAF8FF; }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #FAF8FF; }
        ::-webkit-scrollbar-thumb { background: #A78BFA; border-radius: 9999px; }
        @keyframes fadeSlideIn {
            from { opacity: 0; transform: translateY(8px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .animate-in { animation: fadeSlideIn 0.35s ease both; }
    </style>
</head>
<body class="h-full antialiased">

    <div class="flex h-screen overflow-hidden bg-bg">

        {{-- SIDEBAR --}}
        @include('layouts.partials.sidebar')

        <div class="flex flex-col flex-1 overflow-hidden">

            {{-- TOPBAR --}}
            @include('layouts.partials.topbar')

            {{-- CONTENU --}}
            <main class="flex-1 overflow-y-auto p-6 animate-in">
                @yield('content')
            </main>

        </div>
    </div>

</body>
</html>