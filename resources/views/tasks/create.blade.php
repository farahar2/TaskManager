@extends('layouts.app')
@section('title', 'Nouvelle Tâche')
@section('page-title', 'Nouvelle Tâche')

@section('content')

<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-2xl shadow-card p-6">

        <h2 class="text-lg font-bold text-ink mb-6">
            Créer une nouvelle tâche
        </h2>

        <form method="POST" action="{{ route('tasks.store') }}" class="space-y-5">
            @csrf

            {{-- Titre --}}
            <div>
                <label class="block text-sm font-medium text-ink mb-1.5">
                    Titre <span class="text-danger">*</span>
                </label>
                <input type="text" name="title" value="{{ old('title') }}"
                       placeholder="Ex: Préparer la réunion..."
                       class="w-full px-4 py-3 rounded-xl border text-sm text-ink
                              placeholder:text-ink/30 outline-none transition-all
                              focus:border-primary focus:ring-2 focus:ring-primary/10
                              {{ $errors->has('title') ? 'border-danger' : 'border-purple-100' }}">
                @error('title')
                    <p class="text-danger text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Description --}}
            <div>
                <label class="block text-sm font-medium text-ink mb-1.5">
                    Description
                </label>
                <textarea name="description" rows="4"
                          placeholder="Décrivez votre tâche..."
                          class="w-full px-4 py-3 rounded-xl border text-sm text-ink
                                 placeholder:text-ink/30 outline-none transition-all
                                 focus:border-primary focus:ring-2 focus:ring-primary/10
                                 border-purple-100 resize-none">{{ old('description') }}</textarea>
            </div>

            {{-- Catégorie + Statut --}}
            <div class="grid grid-cols-2 gap-4">

                {{-- Catégorie --}}
                <div>
                    <label class="block text-sm font-medium text-ink mb-1.5">
                        Catégorie <span class="text-danger">*</span>
                    </label>
                    <select name="category_id"
                            class="w-full px-4 py-3 rounded-xl border text-sm text-ink
                                   outline-none transition-all focus:border-primary
                                   {{ $errors->has('category_id') ? 'border-danger' : 'border-purple-100' }}">
                        <option value="">Choisir...</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="text-danger text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Statut --}}
                <div>
                    <label class="block text-sm font-medium text-ink mb-1.5">
                        Statut
                    </label>
                    <select name="status"
                            class="w-full px-4 py-3 rounded-xl border border-purple-100
                                   text-sm text-ink outline-none transition-all
                                   focus:border-primary">
                        <option value="todo"        {{ old('status') === 'todo'        ? 'selected' : '' }}>À faire</option>
                        <option value="in_progress" {{ old('status') === 'in_progress' ? 'selected' : '' }}>En cours</option>
                        <option value="done"        {{ old('status') === 'done'        ? 'selected' : '' }}>Terminé</option>
                    </select>
                </div>

            </div>

            {{-- Date d'échéance --}}
            <div>
                <label class="block text-sm font-medium text-ink mb-1.5">
                    Date d'échéance
                </label>
                <input type="date" name="due_date" value="{{ old('due_date') }}"
                       class="w-full px-4 py-3 rounded-xl border border-purple-100
                              text-sm text-ink outline-none transition-all
                              focus:border-primary focus:ring-2 focus:ring-primary/10">
                @error('due_date')
                    <p class="text-danger text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Boutons --}}
            <div class="flex gap-3 pt-2">
                <button type="submit"
                        class="flex-1 py-3 bg-primary hover:bg-secondary text-white
                               font-semibold rounded-xl transition-all duration-200
                               hover:scale-[1.02] shadow-btn text-sm">
                    Créer la tâche
                </button>
                <a href="{{ route('tasks.index') }}"
                   class="px-6 py-3 border border-purple-100 text-ink/60 rounded-xl
                          text-sm hover:border-primary hover:text-primary
                          transition-all duration-200">
                    Annuler
                </a>
            </div>

        </form>
    </div>
</div>

@endsection