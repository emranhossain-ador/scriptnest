<header class="relative md:fixed top-0 left-0 z-40 h-14 w-full px-5 md:px-2 py-2 backdrop-blur transition bg-card border-b border-border">
    <div class="mx-auto flex max-w-7xl items-center justify-between h-full">
        <a href="{{ route('home') }}" class="flex items-center gap-1.5 font-display text-gradient font-bold text-xl">
            <span>ScriptNest</span>
        </a>

        <nav class="hidden md:flex items-center gap-8 text-sm text-muted-foreground">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-primary' : 'transition-colors hover:text-foreground' }}">Home</a>
            <a href="{{ route('all_script.index') }}" class="{{ request()->routeIs('all_script.index') ? 'text-primary' : 'transition-colors hover:text-foreground' }}">All Scripts</a>
            <a href="{{ route('checkout.index') }}" class="hover:text-foreground transition-colors">checkout</a>
        </nav>

        <div class="items-center gap-3 flex">

            <!-- Dark Mode Toggle -->
            <div x-data="{ dark: false }"
                x-init="dark = localStorage.getItem('theme') === 'dark';
                document.documentElement.classList.toggle('dark', dark)" class="h-9">

                <button @click=" dark = !dark;
                    localStorage.setItem('theme', dark ? 'dark' : 'light');
                    document.documentElement.classList.toggle('dark', dark); "
                    x-cloak
                    class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-border bg-card/50 backdrop-blur transition hover:bg-accent cursor-pointer">

                    <!-- Sun Icon -->
                    <span class="absolute transition-all duration-500"
                        :class="dark ? 'opacity-0 scale-50 rotate-90' : 'opacity-100 scale-100 rotate-0'">
                        <i class="ri-sun-line text-lg text-yellow-500"></i>
                    </span>

                    <!-- Moon Icon -->
                    <span class="absolute transition-all duration-500"
                        :class="dark ? 'opacity-100 scale-100 rotate-0' : 'opacity-0 scale-50 -rotate-90'" x-cloak>
                        <i class="ri-moon-clear-line text-lg text-blue-400"></i>
                    </span>
                </button>
            </div>

            <!-- Cart -->
            <a href="{{ route('shopping_cart.index') }}" 
                class="hidden md:inline-flex items-center gap-1.5 rounded-md text-white bg-gradient-cta px-3 py-1 md:px-4 md:py-1.5 text-sm font-medium backdrop-blur hover:opacity-80 transition">
                <i class="ri-shopping-cart-line text-lg md:text-base"></i>
                Cart
            </a>

            <!-- Account Btn -->
            <!-- <a href="{{ route('profile.index') }}" class="md:inline-flex hidden items-center gap-1.5 px-3 py-2 bg-gradient-cta rounded-md transition-all hover:opacity-90 text-sm text-white">
                <i class="ri-user-3-line"></i>
                Account
            </a> -->

            <!-- Sign In -->
            <a href="{{ route('login.index') }}" 
                class="md:inline-flex hidden items-center gap-1.5 rounded-full border border-border bg-card/50 px-4 py-2 text-sm font-medium backdrop-blur hover:bg-accent transition">
                <i class="ri-user-shared-line"></i> 
                Sign In
            </a>
        </div>

    </div>
</header>


<!-- Mobile Menu -->
<div class="fixed bottom-2 mx-auto w-[95%] left-0 right-0 z-50 md:hidden">
    <div class="border border-border w-full bg-card/80 backdrop-blur-2xl shadow-md shadow-accent rounded-xl">
        <nav class="flex items-center justify-between gap-2 py-2.5 px-5 ">

            <a href="{{ route('home') }}" class=" text-sm flex flex-col items-center {{ request()->routeIs('home') ? 'text-primary' : 'transition-colors hover:text-primary' }}">
                <span class="w-5.5 h-5.5 flex items-center justify-center">
                    <i class="ri-home-5-line text-lg"></i>
                </span>
                <span>Home</span>
            </a>
            
            <a href="{{ route('all_script.index') }}" class="text-sm flex flex-col items-center {{ request()->routeIs('all_script.index') ? 'text-primary' : 'transition-colors hover:text-primary' }} ">
                <span class="w-5.5 h-5.5 flex items-center justify-center">
                    <i class="ri-gallery-view-2 text-lg"></i>
                </span>
                <span>Browse</span>
            </a>

            <a href="{{ route('shopping_cart.index') }}" class="text-sm flex flex-col items-center {{ request()->routeIs('shopping_cart.index') ? 'text-primary' : 'transition-colors hover:text-primary' }}">
                <span class="w-5.5 h-5.5 flex items-center justify-center"><i class="ri-shopping-cart-line text-lg"></i></span>
                <span>Cart</span>
            </a>

            <a href="{{ route('login.index') }}" class="text-sm flex flex-col items-center {{ request()->routeIs('login.index') ? 'text-primary' : 'transition-colors hover:text-primary' }} ">
                <span class="w-5.5 h-5.5 flex items-center justify-center"><i class="ri-user-3-line text-lg"></i></span>
                <span>Account</span>
            </a>

        </nav>
    </div>
</div>