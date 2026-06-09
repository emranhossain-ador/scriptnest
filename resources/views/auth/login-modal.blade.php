
<!-- Login Modal -->
<div class="fixed top-1/2 left-1/2 transform -translate-x-1/2 h-full md:w-full w-[97%] -translate-y-1/2 z-50 flex justify-center items-center opacity-100 after:fixed after:content-[''] after:top-0  after:left-0  after:h-full after:w-full after:z-40 after:bg-black/10 after:backdrop-blur" id="loginModal">
    <div class="bg-background border border-border rounded-lg shadow-lg px-3 py-3 md:px-6 md:py-4 w-full md:w-md relative z-50 animate-modal">
        <!-- Close Button -->
        <button type="button" class="absolute top-4 right-4 w-9 h-9 rounded-full flex items-center justify-center transition-all hover:bg-red-500/10 text-destructive/80 cursor-pointer hover:text-destructive closeModalBtn" aria-label="Close">
            <i class="ri-close-large-line font-black"></i>
        </button>

        <div class="w-10 h-10 flex items-center justify-center rounded-lg bg-gradient-cta text-white shadow-md shadow-shadow-glow">
            <svg xmlns="http://www.w3.org/2000/svg" width="1.5em" height="1.5em" viewBox="0 0 24 24">
                <title xmlns="">user-circle</title>
                <g fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5">
                    <path d="M21 12a9 9 0 1 1-18 0a9 9 0 0 1 18 0"/>
                    <path d="M14.5 9.25a2.5 2.5 0 1 1-5 0a2.5 2.5 0 0 1 5 0M17 19.5c-.317-6.187-9.683-6.187-10 0"/>
                </g>
            </svg>
        </div>

        <div class="mb-4 mt-2">
            <h1 class="font-display text-xl font-bold">Welcome <span class="text-gradient">back</span></h1>
        </div>
        
        <!-- Google Sign In Button -->
        <div class="">
            <button type="button"
                class="inline-flex items-center justify-center gap-2 rounded-md cursor-pointer border border-border bg-secondary px-4 py-2.5 text-sm font-medium hover:bg-accent transition w-full">

                <svg width="20" height="20" viewBox="0 0 24 24">
                    <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a5.06 5.06 0 0 1-2.2 3.32v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.1z" fill="#4285F4"></path>
                    <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"></path>
                    <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"></path>
                    <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"></path>
                </svg>

                Login with Google
            </button>
        </div>

        
        <!-- Divider -->
        <div class="my-4 flex items-center gap-3 text-xs text-muted-foreground">
            <div class="h-px flex-1 bg-border"></div>
            OR 
            <div class="h-px flex-1 bg-border"></div>
        </div>

        <form class="mt-4 space-y-3">

            <!-- Email Input -->
            <label class="relative block">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-mail pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-muted-foreground" aria-hidden="true">
                    <path d="m22 7-8.991 5.727a2 2 0 0 1-2.009 0L2 7"></path>
                    <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                </svg>

                <input placeholder="you@company.com" class="input" type="email"/>
            </label>

            <!-- Password Input -->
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
            
            <!-- Remember Me & Forgot Password -->
            <div class="flex items-center justify-between text-xs">
                <label class="inline-flex items-center cursor-pointer gap-2 mt-2">
                    <input type="checkbox" wire:model="form.remember" class="hidden peer">
                    <div class="w-5 h-5 flex justify-center items-center bg-card border border-border rounded-md 
                        peer-checked:bg-linear-to-r from-primary to-primary/80 
                        relative 
                        before:absolute before:content-['\2713'] before:w-full before:h-full 
                        before:top-0 before:left-0 before:flex before:justify-center before:items-center  
                        before:text-white before:opacity-0 
                        peer-checked:before:opacity-100">
                    </div>
                    <span class="text-foreground font-baloo font-semibold">
                        Remember me
                    </span>
                </label>
                
                <a href="{{ route('forgot_password.index') }}" class="text-primary hover:underline">Forgot password?</a>
            </div>
            
            <!-- Sign In Button -->
            <button type="submit"
                class="mt-2 inline-flex w-full cursor-pointer items-center justify-center gap-2 rounded-md bg-gradient-cta px-6 py-3 text-sm font-semibold text-primary-foreground shadow-glow hover:shadow-none hover:opacity-95 transition shadow-md shadow-primary/40">
                Sign In
                <i class="ri-arrow-right-line"></i>
            </button>
        </form>
        
        <!-- Sign Up Link -->
        <p class="mt-4 text-center text-sm text-muted-foreground">
            Don't have an account?
            <a href="{{ route('register.index') }}" class="font-medium text-primary hover:underline">Sign up</a>
        </p>
    </div>

</div>


@push('scripts')
<script>

    $('.closeModalBtn').on('click', function() {
        $('#loginModal').addClass('opacity-0').removeClass('opacity-100');
        setTimeout(function() {
            $('#loginModal').addClass('hidden').removeClass('flex');
        }, 300); // Match this duration with the CSS transition duration
    });
</script>
@endpush