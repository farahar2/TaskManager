@extends('layouts.app')

@section('title', 'Profile')
@section('page-title', 'Profile Settings')

@section('content')

<div class="max-w-2xl mx-auto space-y-5">

    {{-- ===== UPDATE PROFILE INFO ===== --}}
    <div class="bg-surface rounded-2xl shadow-card p-6">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 rounded-xl bg-primary/10 flex items-center justify-center">
                <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
            </div>
            <div>
                <h2 class="text-base font-bold text-ink">Profile Information</h2>
                <p class="text-xs text-ink/40">Update your name and email address.</p>
            </div>
        </div>
        @include('profile.partials.update-profile-information-form')
    </div>

    {{-- ===== UPDATE PASSWORD ===== --}}
    <div class="bg-surface rounded-2xl shadow-card p-6">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 rounded-xl bg-warning/10 flex items-center justify-center">
                <svg class="w-5 h-5 text-warning" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                </svg>
            </div>
            <div>
                <h2 class="text-base font-bold text-ink">Update Password</h2>
                <p class="text-xs text-ink/40">Use a strong password of at least 8 characters.</p>
            </div>
        </div>
        @include('profile.partials.update-password-form')
    </div>

    {{-- ===== DELETE ACCOUNT ===== --}}
    <div class="bg-surface rounded-2xl shadow-card border border-red-100 p-6">
        <div class="flex items-center gap-3 mb-6">
            <div class="w-10 h-10 rounded-xl bg-danger/10 flex items-center justify-center">
                <svg class="w-5 h-5 text-danger" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <h2 class="text-base font-bold text-danger">Delete Account</h2>
                <p class="text-xs text-ink/40">Permanently delete your account and all your data.</p>
            </div>
        </div>
        @include('profile.partials.delete-user-form')
    </div>

</div>

@endsection
