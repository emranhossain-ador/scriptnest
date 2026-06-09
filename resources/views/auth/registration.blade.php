@extends('frontend.layouts.app')
@section('content')

<main class="relative mx-auto flex max-w-2xl flex-col md:px-6 px-4 pb-3 h-full min-h-[90vh] justify-center">
    <div class="rounded-lg border border-border bg-card/70 p-4 md:p-8 shadow-md backdrop-blur">
    
        <div class="text-center">
            <h1 class="font-display text-3xl font-bold">Create Your <span class="text-gradient">Account</span></h1>
            <p class="mt-2 text-sm text-muted-foreground">Sign up to get started with our platform.</p>
        </div>

        <form class="mt-6 space-y-4">

            <!-- name Input -->
            <div>
                <label for="name" class="block text-sm font-medium text-foreground mb-1 pl-1">Name <span class="text-destructive ">*</span></label>
                <label class="relative block">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        class="lucide lucide-user pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-muted-foreground"
                        aria-hidden="true">
                        <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                    <input placeholder=" Enter your name" class="input" type="text" />
                </label>
            </div>

            <!-- email Input -->
            <div>
                <label for="email" class="block text-sm font-medium text-foreground mb-1 pl-1">Email <span class="text-destructive ">*</span></label>
                <label class="relative block">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-mail pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-muted-foreground" aria-hidden="true">
                        <path d="m22 7-8.991 5.727a2 2 0 0 1-2.009 0L2 7"></path>
                        <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                    </svg>

                    <input placeholder="you@company.com" class="input" type="email"/>
                </label>
            </div>

            <!-- Username Input -->
            <div>
                <label for="username" class="block text-sm font-medium text-foreground mb-1 pl-1">Username <span class="text-destructive ">*</span></label>
                <label class="relative block">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        class="lucide lucide-user pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-muted-foreground"
                        aria-hidden="true">
                        <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                    <input placeholder="Enter your username" class="input" type="text" />
                </label>
            </div>

            <!-- Password Input -->

            <div class="flex gap-4 flex-col md:flex-row">
                

                <div class="w-full md:w-1/2">
                    <label for="password" class="block text-sm font-medium text-foreground mb-1 pl-1">Password <span class="text-destructive ">*</span></label>
                    <div x-data="{ showPassword: false }" class="relative">
                        <label class="relative block">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                class="lucide lucide-lock pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-muted-foreground"
                                aria-hidden="true">
                                <rect width="18" height="11" x="3" y="11" rx="2" ry="2"></rect>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                            </svg>

                            <input placeholder="Password" class="input" type="password" x-bind:type="showPassword ? 'text' : 'password'" />
                        </label>
                        <button type="button" class="absolute right-3 top-1/2 cursor-pointer -translate-y-1/2 text-muted-foreground hover:text-foreground" x-on:click="showPassword = !showPassword">
                            <i class="ri-eye-off-line" x-show="!showPassword"></i>
                            <i class="ri-eye-close-line" x-show="showPassword"></i>
                        </button>
                    </div>
                </div>

                <!-- Password Input -->
                <div class="w-full md:w-1/2">
                    <label for="password" class="block text-sm font-medium text-foreground mb-1 pl-1">Confirm Password <span class="text-destructive ">*</span></label>
                    <div x-data="{ showPassword: false }" class="relative">
                        <label class="relative block">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                class="lucide lucide-lock pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-muted-foreground"
                                aria-hidden="true">
                                <rect width="18" height="11" x="3" y="11" rx="2" ry="2"></rect>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                            </svg>

                            <input placeholder="Password" class="input" type="password" x-bind:type="showPassword ? 'text' : 'password'" />
                        </label>
                        <button type="button" class="absolute right-3 top-1/2 cursor-pointer -translate-y-1/2 text-muted-foreground hover:text-foreground" x-on:click="showPassword = !showPassword">
                            <i class="ri-eye-off-line" x-show="!showPassword"></i>
                            <i class="ri-eye-close-line" x-show="showPassword"></i>
                        </button>
                    </div>
                </div>
            
            </div>
            
            <!-- Sign In Button -->
            <button type="submit"
                class="mt-2 inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-md bg-gradient-cta px-6 py-3 text-sm font-semibold text-primary-foreground shadow-glow hover:shadow-none hover:opacity-95 transition shadow-md shadow-primary/40">
                Sign Up
                <i class="ri-arrow-right-line"></i>
            </button>
        </form>
        
        <!-- Sign In Link -->
        <p class="mt-6 text-center text-sm text-muted-foreground">
            Already have an account?
            <a href="{{ route('login.index') }}" class="font-medium text-primary hover:underline">Sign in</a>
        </p>
    </div>
</main>


@endsection