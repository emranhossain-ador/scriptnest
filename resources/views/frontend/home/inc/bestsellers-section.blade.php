<section class="lative overflow-hidden px-3 md:py-24 py-12 md:px-12 lg:px-13 xl:px-20">
    <div class="mx-auto max-w-7xl">

        <div class="mx-auto max-w-3xl text-center mb-15">
            <p class="text-xs text-muted-foreground tracking-widest uppercase">Best Sellers</p>
            <h2 class="mt-2 font-display text-4xl md:text-5xl font-bold">Best Sellers <span class="text-gradient">ScriptNest</span></h2>
        </div>

        <div class="grid gap-10 lg:grid-cols-[360px_1fr] lg:gap-8 xl:gap-12">
            <!-- left sidebar -->
            <aside class="relative flex flex-col justify-between rounded-3xl border border-border bg-card px-4 py-6 md:px-8 md:py-8 backdrop-blur-xl">
                <div class="absolute -left-1 -top-4 flex h-12 w-12 items-center bg-gradient-hero justify-center rounded-2xl text-primary-foreground shadow-lg md:h-14 md:w-14 md:-left-6 md:-top-6">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        class="lucide lucide-flame"
                        aria-hidden="true">
                        <path
                            d="M12 3q1 4 4 6.5t3 5.5a1 1 0 0 1-14 0 5 5 0 0 1 1-3 1 1 0 0 0 5 0c0-2-1.5-3-1.5-5q0-2 2.5-4"
                        ></path>
                    </svg>
                </div>
                <div class="space-y-5 pt-6">
                    <div class="inline-flex items-center gap-2 rounded-full border border-border bg-muted px-3 py-1 text-[11px] font-medium uppercase tracking-wider text-muted-foreground">
                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-tag text-[#ff9710]" aria-hidden="true">
                            <path
                                d="M12.586 2.586A2 2 0 0 0 11.172 2H4a2 2 0 0 0-2 2v7.172a2 2 0 0 0 .586 1.414l8.704 8.704a2.426 2.426 0 0 0 3.42 0l6.58-6.58a2.426 2.426 0 0 0 0-3.42z"
                            ></path>
                            <circle cx="7.5" cy="7.5" r=".5" fill="currentColor"></circle>
                        </svg>
                        Bestselling Scripts
                    </div>
                    <h2 class="text-3xl md:text-4xl font-bold leading-tight font-heading tracking-tight text-foreground">
                        Top-rated<!-- -->
                        <span class="bg-clip-text text-transparent bg-gradient-hero">code &amp; scripts</span>
                        <!-- -->of the week
                    </h2>
                    <p class="text-sm leading-relaxed text-foreground/80">
                        Hand-picked by our editors. The most loved SaaS platforms, automations and AI-powered scripts
                        our community can't stop buying right now.
                    </p>
                </div>
                <div class="mt-10 space-y-4">
                    <div class="grid grid-cols-2 gap-3">
                        <div class="rounded-xl border border-border bg-popover p-3">
                            <div class="text-lg md:text-2xl font-bold text-foreground">2.4k+</div>
                            <div class="text-[11px] uppercase tracking-wider text-foreground/70">Scripts</div>
                        </div>
                        <div class="rounded-xl border border-border bg-popover p-3">
                            <div class="text-lg md:text-2xl font-bold text-foreground">98%</div>
                            <div class="text-[11px] uppercase tracking-wider text-foreground/70">Happy buyers</div>
                        </div>
                    </div>
                    <button type="button"
                        class="group flex w-full items-center justify-center gap-2 rounded-xl px-5 py-3 md:py-3.5 text-[15px] font-medium cursor-pointer text-[#ede7ff] tracking-wide transition-transform hover:scale-[1.02] bg-gradient-cta duration-300 ">
                        View all bestsellers
                        <i class="ri-arrow-right-line"></i>
                    </button>
                </div>
            </aside>

            <div class="grid gap-6 lg:gap-4 xl:gap-6 sm:grid-cols-2">

                <!-- Product Card -->
                <div class="group relative h-fit overflow-hidden rounded-xl border border-border bg-card shadow-md shadow-shadow transition-all duration-500 hover:-translate-y-1.5">

                    <!-- Product Image -->
                    <a href="#" class="relative h-52 overflow-hidden bg-red-500">
                        <img src="{{ asset('assets/images/banner1.avif') }}" alt="Product Image" class="w-full h-full object-cover">

                        <!-- Discount Badge -->
                        <div class="absolute right-4 top-4 rounded-full bg-orange px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-white shadow-lg">
                            50% OFF
                        </div>

                    </a>

                    <!-- Product Details -->
                    <div class="space-y-2.5 p-3 xl:p-5">
                        
                        <!-- Product Title and Author -->
                        <div class="space-y-1.5">
                            <a href="#" class="line-clamp-2 md:text-sm lg:text-[15px] xl:text-base font-semibold leading-snug text-foreground transition-colors hover:text-primary">
                                Webby — AI-Powered No-Code Website Builder SaaS Platform
                            </a>
                            <p class="text-xs text-muted-foreground">
                                by <span class="text-foreground/80">TitanSystems</span> in 
                                <span class="text-primary/90">PHP Scripts</span>
                            </p>
                        </div>
                        
                        <!-- Price and Rating -->
                        <div class="space-y-3.5">

                            <div class="flex items-center justify-between gap-3 lg:flex-col xl:flex-row lg:items-start lg:gap-0.5 xl:gap-3">
                                <div class="flex items-baseline gap-2">
                                    <span class="text-sm text-muted-foreground line-through">$ 79</span
                                    ><span class="text-xl lg:text-2xl md:text-2xl font-bold text-foreground">$ 39</span>
                                </div>
                                <div class="flex items-center gap-1 md:gap-2">
                                    <div class="flex items-center gap-0.5">
                                        <i class="ri-star-s-fill text-[#ff9710]"></i>
                                        <i class="ri-star-s-fill text-[#ff9710]"></i>
                                        <i class="ri-star-s-fill text-[#ff9710]"></i>
                                        <i class="ri-star-s-fill text-[#ff9710]"></i>
                                        <i class="ri-star-s-fill "></i>
                                    </div>
                                    <span class="text-[11px] text-muted-foreground">
                                        (10) · 140 sales
                                    </span>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex items-center gap-2">
                                <button aria-label="Add to cart" class="flex h-10 w-full gap-1.5 items-center justify-center rounded-md border border-border bg-transparent text-foreground transition-colors hover:border-primary hover:text-primary cursor-pointer text-sm font-medium">
                                    <i class="ri-shopping-cart-line"></i>
                                    <span class="hidden sm:inline">Add to Cart</span>
                                    <span class="sm:hidden">Cart</span>
                                </button>
                                
                                <a href="#" class="flex h-10 items-center gap-1.5 rounded-md bg-primary px-4 lg:px-2 text-sm font-medium text-primary-foreground transition-all hover:bg-primary/90 w-full justify-center">
                                    <i class="ri-eye-line"></i>
                                    <span class="hidden xl:inline tracking-wide">Live Preview</span>
                                    <span class="xl:hidden">Preview</span>
                                </a>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- Product Card -->
                <div class="group relative h-fit overflow-hidden rounded-xl border border-border bg-card shadow-md shadow-shadow transition-all duration-500 hover:-translate-y-1.5">

                    <!-- Product Image -->
                    <a href="#" class="relative h-52 overflow-hidden bg-red-500">
                        <img src="{{ asset('assets/images/00_Live+Preview+1.avif') }}" alt="Product Image" class="w-full h-full object-cover">

                        <!-- Discount Badge -->
                        <div class="absolute right-4 top-4 rounded-full bg-orange px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-white shadow-lg">
                            50% OFF
                        </div>

                    </a>

                    <!-- Product Details -->
                    <div class="space-y-2.5 p-3 xl:p-5">
                        
                        <!-- Product Title and Author -->
                        <div class="space-y-1.5">
                            <a href="#" class="line-clamp-2 md:text-sm lg:text-[15px] xl:text-base font-semibold leading-snug text-foreground transition-colors hover:text-primary">
                                Webby — AI-Powered No-Code Website Builder SaaS Platform
                            </a>
                            <p class="text-xs text-muted-foreground">
                                by <span class="text-foreground/80">TitanSystems</span> in 
                                <span class="text-primary/90">PHP Scripts</span>
                            </p>
                        </div>
                        
                        <!-- Price and Rating -->
                        <div class="space-y-3.5">

                            <div class="flex items-center justify-between gap-3 lg:flex-col xl:flex-row lg:items-start lg:gap-0.5 xl:gap-3">
                                <div class="flex items-baseline gap-2">
                                    <span class="text-sm text-muted-foreground line-through">$ 79</span
                                    ><span class="text-xl lg:text-2xl md:text-2xl font-bold text-foreground">$ 39</span>
                                </div>
                                <div class="flex items-center gap-1 md:gap-2">
                                    <div class="flex items-center gap-0.5">
                                        <i class="ri-star-s-fill text-[#ff9710]"></i>
                                        <i class="ri-star-s-fill text-[#ff9710]"></i>
                                        <i class="ri-star-s-fill text-[#ff9710]"></i>
                                        <i class="ri-star-s-fill text-[#ff9710]"></i>
                                        <i class="ri-star-s-fill "></i>
                                    </div>
                                    <span class="text-[11px] text-muted-foreground">
                                        (10) · 140 sales
                                    </span>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex items-center gap-2">
                                <button aria-label="Add to cart" class="flex h-10 w-full gap-1.5 items-center justify-center rounded-md border border-border bg-transparent text-foreground transition-colors hover:border-primary hover:text-primary cursor-pointer text-sm font-medium">
                                    <i class="ri-shopping-cart-line"></i>
                                    <span class="hidden sm:inline">Add to Cart</span>
                                    <span class="sm:hidden">Cart</span>
                                </button>
                                
                                <a href="#" class="flex h-10 items-center gap-1.5 rounded-md bg-primary px-4 lg:px-2 text-sm font-medium text-primary-foreground transition-all hover:bg-primary/90 w-full justify-center">
                                    <i class="ri-eye-line"></i>
                                    <span class="hidden xl:inline tracking-wide">Live Preview</span>
                                    <span class="xl:hidden">Preview</span>
                                </a>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- Product Card -->
                <div class="group relative h-fit overflow-hidden rounded-xl border border-border bg-card shadow-md shadow-shadow transition-all duration-500 hover:-translate-y-1.5">

                    <!-- Product Image -->
                    <a href="#" class="relative h-52 overflow-hidden bg-red-500">
                        <img src="{{ asset('assets/images/00_Preview.avif') }}" alt="Product Image" class="w-full h-full object-cover">

                        <!-- Discount Badge -->
                        <div class="absolute right-4 top-4 rounded-full bg-orange px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-white shadow-lg">
                            50% OFF
                        </div>

                    </a>

                    <!-- Product Details -->
                    <div class="space-y-2.5 p-3 xl:p-5">
                        
                        <!-- Product Title and Author -->
                        <div class="space-y-1.5">
                            <a href="#" class="line-clamp-2 md:text-sm lg:text-[15px] xl:text-base font-semibold leading-snug text-foreground transition-colors hover:text-primary">
                                Webby — AI-Powered No-Code Website Builder SaaS Platform
                            </a>
                            <p class="text-xs text-muted-foreground">
                                by <span class="text-foreground/80">TitanSystems</span> in 
                                <span class="text-primary/90">PHP Scripts</span>
                            </p>
                        </div>
                        
                        <!-- Price and Rating -->
                        <div class="space-y-3.5">

                            <div class="flex items-center justify-between gap-3 lg:flex-col xl:flex-row lg:items-start lg:gap-0.5 xl:gap-3">
                                <div class="flex items-baseline gap-2">
                                    <span class="text-sm text-muted-foreground line-through">$ 79</span
                                    ><span class="text-xl lg:text-2xl md:text-2xl font-bold text-foreground">$ 39</span>
                                </div>
                                <div class="flex items-center gap-1 md:gap-2">
                                    <div class="flex items-center gap-0.5">
                                        <i class="ri-star-s-fill text-[#ff9710]"></i>
                                        <i class="ri-star-s-fill text-[#ff9710]"></i>
                                        <i class="ri-star-s-fill text-[#ff9710]"></i>
                                        <i class="ri-star-s-fill text-[#ff9710]"></i>
                                        <i class="ri-star-s-fill "></i>
                                    </div>
                                    <span class="text-[11px] text-muted-foreground">
                                        (10) · 140 sales
                                    </span>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex items-center gap-2">
                                <button aria-label="Add to cart" class="flex h-10 w-full gap-1.5 items-center justify-center rounded-md border border-border bg-transparent text-foreground transition-colors hover:border-primary hover:text-primary cursor-pointer text-sm font-medium">
                                    <i class="ri-shopping-cart-line"></i>
                                    <span class="hidden sm:inline">Add to Cart</span>
                                    <span class="sm:hidden">Cart</span>
                                </button>
                                
                                <a href="#" class="flex h-10 items-center gap-1.5 rounded-md bg-primary px-4 lg:px-2 text-sm font-medium text-primary-foreground transition-all hover:bg-primary/90 w-full justify-center">
                                    <i class="ri-eye-line"></i>
                                    <span class="hidden xl:inline tracking-wide">Live Preview</span>
                                    <span class="xl:hidden">Preview</span>
                                </a>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- Product Card -->
                <div class="group relative h-fit overflow-hidden rounded-xl border border-border bg-card shadow-md shadow-shadow transition-all duration-500 hover:-translate-y-1.5">

                    <!-- Product Image -->
                    <a href="#" class="relative h-52 overflow-hidden bg-red-500">
                        <img src="{{ asset('assets/images/01_Preview.avif') }}" alt="Product Image" class="w-full h-full object-cover">

                        <!-- Discount Badge -->
                        <div class="absolute right-4 top-4 rounded-full bg-orange px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-white shadow-lg">
                            50% OFF
                        </div>

                    </a>

                    <!-- Product Details -->
                    <div class="space-y-2.5 p-3 xl:p-5">
                        
                        <!-- Product Title and Author -->
                        <div class="space-y-1.5">
                            <a href="#" class="line-clamp-2 md:text-sm lg:text-[15px] xl:text-base font-semibold leading-snug text-foreground transition-colors hover:text-primary">
                                Webby — AI-Powered No-Code Website Builder SaaS Platform
                            </a>
                            <p class="text-xs text-muted-foreground">
                                by <span class="text-foreground/80">TitanSystems</span> in 
                                <span class="text-primary/90">PHP Scripts</span>
                            </p>
                        </div>
                        
                        <!-- Price and Rating -->
                        <div class="space-y-3.5">

                            <div class="flex items-center justify-between gap-3 lg:flex-col xl:flex-row lg:items-start lg:gap-0.5 xl:gap-3">
                                <div class="flex items-baseline gap-2">
                                    <span class="text-sm text-muted-foreground line-through">$ 79</span
                                    ><span class="text-xl lg:text-2xl md:text-2xl font-bold text-foreground">$ 39</span>
                                </div>
                                <div class="flex items-center gap-1 md:gap-2">
                                    <div class="flex items-center gap-0.5">
                                        <i class="ri-star-s-fill text-[#ff9710]"></i>
                                        <i class="ri-star-s-fill text-[#ff9710]"></i>
                                        <i class="ri-star-s-fill text-[#ff9710]"></i>
                                        <i class="ri-star-s-fill text-[#ff9710]"></i>
                                        <i class="ri-star-s-fill "></i>
                                    </div>
                                    <span class="text-[11px] text-muted-foreground">
                                        (10) · 140 sales
                                    </span>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex items-center gap-2">
                                <button aria-label="Add to cart" class="flex h-10 w-full gap-1.5 items-center justify-center rounded-md border border-border bg-transparent text-foreground transition-colors hover:border-primary hover:text-primary cursor-pointer text-sm font-medium">
                                    <i class="ri-shopping-cart-line"></i>
                                    <span class="hidden sm:inline">Add to Cart</span>
                                    <span class="sm:hidden">Cart</span>
                                </button>
                                
                                <a href="#" class="flex h-10 items-center gap-1.5 rounded-md bg-primary px-4 lg:px-2 text-sm font-medium text-primary-foreground transition-all hover:bg-primary/90 w-full justify-center">
                                    <i class="ri-eye-line"></i>
                                    <span class="hidden xl:inline tracking-wide">Live Preview</span>
                                    <span class="xl:hidden">Preview</span>
                                </a>
                            </div>

                        </div>
                    </div>
                </div>
               
            </div>
        </div>
    </div>
</section>