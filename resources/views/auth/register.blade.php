@extends('layouts.auth')
@section('title', 'Inscription')

@section('auth-content')

    <div class="mb-8">
        <h1 class="text-2xl font-bold text-ink">Créer un compte 🚀</h1>
        <p class="text-ink/50 text-sm mt-1">Rejoignez TaskFlow et organisez vos tâches</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        {{-- Nom --}}
        <div>
            <label class="block text-sm font-medium text-ink mb-1.5">Nom complet</label>
            <input type="text" name="name" value="{{ old('name') }}"
                   placeholder="Alice Dupont" required
                   class="w-full px-4 py-3 rounded-xl border text-sm text-ink
                          placeholder:text-ink/30 outline-none transition-all
                          focus:border-primary focus:ring-2 focus:ring-primary/10
                          {{ $errors->has('name') ? 'border-danger' : 'border-purple-100' }}">
            @error('name')
                <p class="text-danger text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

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

        {{-- Confirmation --}}
        <div>
            <label class="block text-sm font-medium text-ink mb-1.5">
                Confirmer le mot de passe
            </label>
            <input type="password" name="password_confirmation"
                   placeholder="••••••••" required
                   class="w-full px-4 py-3 rounded-xl border border-purple-100
                          text-sm text-ink placeholder:text-ink/30 outline-none
                          transition-all focus:border-primary focus:ring-2
                          focus:ring-primary/10">
        </div>

        {{-- Bouton --}}
        <button type="submit"
                class="w-full py-3 bg-primary hover:bg-secondary text-white
                       font-semibold rounded-xl transition-all duration-200
                       hover:scale-[1.02] shadow-btn text-sm">
            Créer mon compte →
        </button>

    </form>

    <p class="text-center text-sm text-ink/50 mt-6">
        Déjà un compte ?
        <a href="{{ route('login') }}"
           class="text-primary font-semibold hover:text-secondary transition-colors">
            Se connecter
        </a>
    </p>

@endsection