@extends('layouts.auth')
@section('title', 'Connexion')

@section('auth-content')

    <div class="mb-8">
        <h1 class="text-2xl font-bold text-ink">Bon retour ! 👋</h1>
        <p class="text-ink/50 text-sm mt-1">Connectez-vous à votre espace TaskFlow</p>
    </div>

    {{-- Erreurs --}}
    @if($errors->any())
        <div class="mb-4 p-4 bg-danger/10 border border-danger/20
                    rounded-xl text-danger text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        {{-- Email --}}
        <div>
            <label class="block text-sm font-medium text-ink mb-1.5">Email</label>
            <input type="email" name="email" value="{{ old('email') }}"
                   placeholder="alice@taskflow.com" required
                   class="w-full px-4 py-3 rounded-xl border text-sm text-ink
                          placeholder:text-ink/30 outline-none transition-all
                          focus:border-primary focus:ring-2 focus:ring-primary/10
                          {{ $errors->has('email') ? 'border-danger' : 'border-purple-100' }}">
            @error('email')
                <p class="text-danger text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Mot de passe --}}
        <div>
            <label class="block text-sm font-medium text-ink mb-1.5">Mot de passe</label>
            <input type="password" name="password"
                   placeholder="••••••••" required
                   class="w-full px-4 py-3 rounded-xl border text-sm text-ink
                          placeholder:text-ink/30 outline-none transition-all
                          focus:border-primary focus:ring-2 focus:ring-primary/10
                          {{ $errors->has('password') ? 'border-danger' : 'border-purple-100' }}">
            @error('password')
                <p class="text-danger text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Se souvenir --}}
        <label class="flex items-center gap-2 cursor-pointer">
            <input type="checkbox" name="remember"
                   class="w-4 h-4 rounded border-purple-200 text-primary">
            <span class="text-sm text-ink/60">Se souvenir de moi</span>
        </label>

        {{-- Bouton --}}
        <button type="submit"
                class="w-full py-3 bg-primary hover:bg-secondary text-white
                       font-semibold rounded-xl transition-all duration-200
                       hover:scale-[1.02] shadow-btn text-sm">
            Se connecter →
        </button>

    </form>

    <p class="text-center text-sm text-ink/50 mt-6">
        Pas encore de compte ?
        <a href="{{ route('register') }}"
           class="text-primary font-semibold hover:text-secondary transition-colors">
            Créer un compte
        </a>
    </p>

@endsection