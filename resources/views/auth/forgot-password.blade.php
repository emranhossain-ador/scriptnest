@extends('frontend.layouts.app')
@section('content')

<main class="relative mx-auto flex max-w-lg flex-col md:px-6 px-4 pb-3 h-full min-h-[90vh] justify-center">
    <div class="rounded-lg border border-border bg-card/70 p-4 md:p-8 shadow-md backdrop-blur">

        <h1 class="font-display text-3xl font-bold">Forgot <span class="text-gradient">Password ?</span></h1>
        <p class="mt-2 text-sm text-muted-foreground">Enter your email and we'll send you a reset link.</p>

        <form class="mt-6 space-y-4">

            <!-- Email Input -->
            <div class="space-y-2">
                <span class="text-sm text-foreground">Email</span>
                <label class="relative block">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-mail pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-muted-foreground" aria-hidden="true">
                        <path d="m22 7-8.991 5.727a2 2 0 0 1-2.009 0L2 7"></path>
                        <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                    </svg>

                    <input placeholder="you@company.com" class="input" type="email"/>
                </label>
            </div>
            
            <!-- Sign In Button -->
            <button type="submit"
                class="mt-2 inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-md bg-gradient-cta px-6 py-3 text-sm font-semibold text-primary-foreground shadow-glow hover:shadow-none hover:opacity-95 transition shadow-md shadow-primary/40">
                Send Reset Link
                <i class="ri-arrow-right-line"></i>
            </button>
        </form>
        
        <!-- Sign Up Link -->
        <p class="mt-6 text-center text-sm text-muted-foreground">
            Remember your password? 
            <a href="{{ route('login.index') }}" class="font-medium text-primary hover:underline">Back To Login</a>
        </p>
    </div>
</main>


@endsection