{{--
    ============================================================
    WELCOME — resources/views/welcome.blade.php
    Page d'accueil publique de TaskFlow
    ============================================================
--}}
<!DOCTYPE html>
<html lang="fr" class="h-full scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow — Supercharge your productivity</title>

    {{-- Tailwind CSS CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Alpine.js --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    {{-- Google Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=DM+Serif+Display&display=swap" rel="stylesheet">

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
                        sans:    ['DM Sans', 'sans-serif'],
                        display: ['DM Serif Display', 'serif'],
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
        body {
            font-family: 'DM Sans', sans-serif;
            background-color: #FAF8FF;
            color: #1E1B4B;
        }

        /* Scrollbar personnalisée */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: #FAF8FF; }
        ::-webkit-scrollbar-thumb { background: #A78BFA; border-radius: 9999px; }

        /* Animations */
        @keyframes fadeSlideIn {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50%       { transform: translateY(-10px); }
        }
        @keyframes pulse-soft {
            0%, 100% { opacity: 1; }
            50%       { opacity: 0.7; }
        }

        .animate-in      { animation: fadeSlideIn 0.6s ease both; }
        .animate-in-delay{ animation: fadeSlideIn 0.6s ease 0.2s both; }
        .animate-float   { animation: float 3s ease-in-out infinite; }
        .animate-pulse-soft { animation: pulse-soft 2s ease-in-out infinite; }

        /* Gradient text */
        .gradient-text {
            background: linear-gradient(135deg, #8B5CF6, #6D28D9);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Hero gradient background */
        .hero-gradient {
            background: radial-gradient(ellipse at top left, rgba(139,92,246,0.15) 0%, transparent 60%),
                        radial-gradient(ellipse at bottom right, rgba(109,40,217,0.10) 0%, transparent 60%);
        }
    </style>
</head>

<body class="antialiased hero-gradient">

    {{-- ===================================================== --}}
    {{-- NAVBAR                                                --}}
    {{-- ===================================================== --}}
    <nav class="fixed top-0 left-0 right-0 z-50 bg-white/80 backdrop-blur-md
                border-b border-purple-100/50">
        <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between">

            {{-- Logo --}}
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl flex items-center justify-center"
                     style="background: linear-gradient(135deg, #8B5CF6, #6D28D9);">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0
                                 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0
                                 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                    </svg>
                </div>
                <span class="font-bold text-xl text-ink">TaskFlow</span>
            </div>

            {{-- Actions --}}
            <div class="flex items-center gap-3">
                @auth
                    {{-- Si connecté → aller au dashboard --}}
                    <a href="{{ route('tasks.index') }}"
                       class="px-5 py-2.5 rounded-xl bg-primary text-white
                              text-sm font-medium hover:bg-secondary
                              transition-all duration-200 hover:scale-105 shadow-btn">
                        Mon Dashboard →
                    </a>
                @else
                    {{-- Si non connecté → login / register --}}
                    <a href="{{ route('login') }}"
                       class="px-4 py-2 text-sm font-medium text-ink/70
                              hover:text-primary transition-colors duration-200">
                        Connexion
                    </a>
                    <a href="{{ route('register') }}"
                       class="px-5 py-2.5 rounded-xl bg-primary text-white
                              text-sm font-medium hover:bg-secondary
                              transition-all duration-200 hover:scale-105 shadow-btn">
                        Commencer gratuitement
                    </a>
                @endauth
            </div>

        </div>
    </nav>

    {{-- ===================================================== --}}
    {{-- HERO SECTION                                          --}}
    {{-- ===================================================== --}}
    <section class="min-h-screen flex items-center justify-center pt-16">
        <div class="max-w-7xl mx-auto px-6 py-20">
            <div class="grid lg:grid-cols-2 gap-16 items-center">

                {{-- Texte gauche --}}
                <div class="space-y-8 animate-in">

                    {{-- Badge --}}
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full
                                bg-primary/10 border border-primary/20">
                        <span class="w-2 h-2 rounded-full bg-primary animate-pulse-soft"></span>
                        <span class="text-primary text-sm font-medium">
                            Outil interne de gestion de tâches
                        </span>
                    </div>

                    {{-- Titre principal --}}
                    <h1 class="text-5xl lg:text-6xl font-bold leading-tight">
                        Organisez vos<br>
                        tâches avec
                        <span class="gradient-text"> TaskFlow</span>
                    </h1>

                    {{-- Description --}}
                    <p class="text-lg text-ink/60 leading-relaxed max-w-lg">
                        Une application simple et élégante pour gérer vos tâches
                        quotidiennes. Chaque employé a son propre espace sécurisé
                        pour suivre son avancement.
                    </p>

                    {{-- Boutons CTA --}}
                    <div class="flex flex-wrap gap-4">
                        @auth
                            <a href="{{ route('tasks.index') }}"
                               class="px-8 py-4 rounded-xl bg-primary text-white font-semibold
                                      hover:bg-secondary transition-all duration-200
                                      hover:scale-105 shadow-btn">
                                Accéder à mon espace →
                            </a>
                        @else
                            <a href="{{ route('register') }}"
                               class="px-8 py-4 rounded-xl bg-primary text-white font-semibold
                                      hover:bg-secondary transition-all duration-200
                                      hover:scale-105 shadow-btn">
                                Commencer gratuitement →
                            </a>
                            <a href="{{ route('login') }}"
                               class="px-8 py-4 rounded-xl border-2 border-primary/20
                                      text-primary font-semibold hover:bg-primary/5
                                      transition-all duration-200">
                                Se connecter
                            </a>
                        @endauth
                    </div>

                    {{-- Stats --}}
                    <div class="flex gap-8 pt-4 border-t border-purple-100">
                        <div>
                            <p class="text-2xl font-bold text-ink">Simple</p>
                            <p class="text-sm text-ink/50">Interface intuitive</p>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-ink">Sécurisé</p>
                            <p class="text-sm text-ink/50">Données isolées</p>
                        </div>
                        <div>
                            <p class="text-2xl font-bold text-ink">Efficace</p>
                            <p class="text-sm text-ink/50">Suivi en temps réel</p>
                        </div>
                    </div>

                </div>

                {{-- Illustration droite --}}
                <div class="animate-in-delay animate-float hidden lg:block">

                    {{-- Card Dashboard simulée --}}
                    <div class="bg-white rounded-2xl shadow-card-hover p-6 space-y-4
                                border border-purple-100">

                        {{-- Header card --}}
                        <div class="flex items-center justify-between">
                            <h3 class="font-semibold text-ink">Mes tâches du jour</h3>
                            <span class="text-xs text-primary bg-primary/10
                                         px-3 py-1 rounded-full">
                                4 tâches
                            </span>
                        </div>

                        {{-- Compteurs statuts --}}
                        <div class="grid grid-cols-3 gap-3">
                            <div class="bg-warning/10 rounded-xl p-3 text-center">
                                <p class="text-2xl font-bold text-warning">2</p>
                                <p class="text-xs text-warning/80 mt-1">À faire</p>
                            </div>
                            <div class="bg-primary/10 rounded-xl p-3 text-center">
                                <p class="text-2xl font-bold text-primary">1</p>
                                <p class="text-xs text-primary/80 mt-1">En cours</p>
                            </div>
                            <div class="bg-success/10 rounded-xl p-3 text-center">
                                <p class="text-2xl font-bold text-success">1</p>
                                <p class="text-xs text-success/80 mt-1">Terminé</p>
                            </div>
                        </div>

                        {{-- Liste tâches simulées --}}
                        <div class="space-y-3">

                            {{-- Tâche 1 --}}
                            <div class="flex items-center gap-3 p-3 rounded-xl
                                        bg-gray-50 hover:bg-purple-50
                                        transition-colors duration-200">
                                <div class="w-2 h-2 rounded-full bg-warning flex-shrink-0"></div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-ink">
                                        Préparer la réunion
                                    </p>
                                    <p class="text-xs text-ink/40">Design</p>
                                </div>
                                <span class="text-xs px-2 py-1 rounded-full
                                             bg-warning/10 text-warning font-medium">
                                    À faire
                                </span>
                            </div>

                            {{-- Tâche 2 --}}
                            <div class="flex items-center gap-3 p-3 rounded-xl
                                        bg-gray-50 hover:bg-purple-50
                                        transition-colors duration-200">
                                <div class="w-2 h-2 rounded-full bg-primary flex-shrink-0"></div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-ink">
                                        Développer le module auth
                                    </p>
                                    <p class="text-xs text-ink/40">Développement</p>
                                </div>
                                <span class="text-xs px-2 py-1 rounded-full
                                             bg-primary/10 text-primary font-medium">
                                    En cours
                                </span>
                            </div>

                            {{-- Tâche 3 --}}
                            <div class="flex items-center gap-3 p-3 rounded-xl
                                        bg-gray-50 hover:bg-purple-50
                                        transition-colors duration-200">
                                <div class="w-2 h-2 rounded-full bg-success flex-shrink-0"></div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-ink line-through opacity-60">
                                        Setup Laravel
                                    </p>
                                    <p class="text-xs text-ink/40">Développement</p>
                                </div>
                                <span class="text-xs px-2 py-1 rounded-full
                                             bg-success/10 text-success font-medium">
                                    Terminé
                                </span>
                            </div>

                            {{-- Tâche 4 — En retard --}}
                            <div class="flex items-center gap-3 p-3 rounded-xl
                                        bg-danger/5 border border-danger/10
                                        hover:bg-danger/10 transition-colors duration-200">
                                <div class="w-2 h-2 rounded-full bg-danger flex-shrink-0
                                            animate-pulse"></div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-danger">
                                        Rapport mensuel
                                    </p>
                                    <p class="text-xs text-danger/60">⚠ En retard</p>
                                </div>
                                <span class="text-xs px-2 py-1 rounded-full
                                             bg-danger/10 text-danger font-medium">
                                    En retard
                                </span>
                            </div>

                        </div>

                    </div>

                </div>

            </div>
        </div>
    </section>

    {{-- ===================================================== --}}
    {{-- FEATURES SECTION                                      --}}
    {{-- ===================================================== --}}
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-6">

            {{-- Titre --}}
            <div class="text-center space-y-4 mb-16">
                <h2 class="text-4xl font-bold text-ink">
                    Tout ce dont vous avez besoin
                </h2>
                <p class="text-ink/50 text-lg max-w-xl mx-auto">
                    Une application simple et complète pour gérer
                    vos tâches au quotidien.
                </p>
            </div>

            {{-- Cards features --}}
            <div class="grid md:grid-cols-3 gap-8">

                {{-- Feature 1 --}}
                <div class="p-6 rounded-2xl border border-purple-100
                            hover:shadow-card-hover hover:-translate-y-1
                            transition-all duration-300 group">
                    <div class="w-12 h-12 rounded-xl bg-primary/10 flex items-center
                                justify-center mb-4 group-hover:bg-primary
                                transition-colors duration-300">
                        <svg class="w-6 h-6 text-primary group-hover:text-white
                                    transition-colors duration-300"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6
                                  a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7
                                  a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-ink text-lg mb-2">
                        Espace sécurisé
                    </h3>
                    <p class="text-ink/50 text-sm leading-relaxed">
                        Chaque employé a son propre espace isolé.
                        Vous ne voyez que vos propres tâches.
                    </p>
                </div>

                {{-- Feature 2 --}}
                <div class="p-6 rounded-2xl border border-purple-100
                            hover:shadow-card-hover hover:-translate-y-1
                            transition-all duration-300 group">
                    <div class="w-12 h-12 rounded-xl bg-success/10 flex items-center
                                justify-center mb-4 group-hover:bg-success
                                transition-colors duration-300">
                        <svg class="w-6 h-6 text-success group-hover:text-white
                                    transition-colors duration-300"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0
                                  00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0
                                  012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0
                                  002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0
                                  01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-ink text-lg mb-2">
                        Suivi en temps réel
                    </h3>
                    <p class="text-ink/50 text-sm leading-relaxed">
                        Suivez l'avancement de vos tâches avec
                        des statuts clairs : à faire, en cours, terminé.
                    </p>
                </div>

                {{-- Feature 3 --}}
                <div class="p-6 rounded-2xl border border-purple-100
                            hover:shadow-card-hover hover:-translate-y-1
                            transition-all duration-300 group">
                    <div class="w-12 h-12 rounded-xl bg-warning/10 flex items-center
                                justify-center mb-4 group-hover:bg-warning
                                transition-colors duration-300">
                        <svg class="w-6 h-6 text-warning group-hover:text-white
                                    transition-colors duration-300"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011
                                  1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894
                                  l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z"/>
                        </svg>
                    </div>
                    <h3 class="font-semibold text-ink text-lg mb-2">
                        Filtrage intelligent
                    </h3>
                    <p class="text-ink/50 text-sm leading-relaxed">
                        Filtrez vos tâches par statut ou par catégorie
                        pour vous concentrer sur l'essentiel.
                    </p>
                </div>

            </div>
        </div>
    </section>

    {{-- ===================================================== --}}
    {{-- CTA FINAL                                             --}}
    {{-- ===================================================== --}}
    <section class="py-20">
        <div class="max-w-4xl mx-auto px-6 text-center">
            <div class="bg-white rounded-3xl p-12 shadow-card-hover
                        border border-purple-100 space-y-6">

                <h2 class="text-4xl font-bold text-ink">
                    Prêt à être plus productif ?
                </h2>
                <p class="text-ink/50 text-lg">
                    Rejoignez TaskFlow et organisez vos journées efficacement.
                </p>

                @auth
                    <a href="{{ route('tasks.index') }}"
                       class="inline-flex items-center gap-2 px-8 py-4 rounded-xl
                              bg-primary text-white font-semibold hover:bg-secondary
                              transition-all duration-200 hover:scale-105 shadow-btn">
                        Accéder à mon espace
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                @else
                    <a href="{{ route('register') }}"
                       class="inline-flex items-center gap-2 px-8 py-4 rounded-xl
                              bg-primary text-white font-semibold hover:bg-secondary
                              transition-all duration-200 hover:scale-105 shadow-btn">
                        Créer mon compte gratuitement
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                        </svg>
                    </a>
                @endauth

            </div>
        </div>
    </section>

    {{-- ===================================================== --}}
    {{-- FOOTER                                                --}}
    {{-- ===================================================== --}}
    <footer class="py-8 border-t border-purple-100">
        <div class="max-w-7xl mx-auto px-6 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <div class="w-7 h-7 rounded-lg bg-primary flex items-center justify-center">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0
                                 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0
                                 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                    </svg>
                </div>
                <span class="font-bold text-ink">TaskFlow</span>
            </div>
            <p class="text-ink/40 text-sm">
                © {{ date('Y') }} TaskFlow — Tous droits réservés
            </p>
        </div>
    </footer>

</body>
</html>