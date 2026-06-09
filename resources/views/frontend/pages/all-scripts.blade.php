@extends('frontend.layouts.app')
@section('content')
    
<section class="relative z-10 mx-auto max-w-7xl px-3 md:px-6 pb-7 pt-6">
    <!-- title -->
    <div class="mx-auto max-w-3xl text-center mb-10 md:mb-15">
        <h2 class=" font-display text-2xl md:text-3xl font-bold">All Scripts <span class="text-gradient">ScriptNest</span></h2>
        <p class="text-xs mt-2 text-muted-foreground tracking-widest uppercase">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Voluptas tenetur dicta at inventore eius.</p>
    </div>

    <!-- Search box -->
    <div class="mx-auto max-w-3xl mt-5">
        <div class="rounded-md overflow-hidden flex items-center">

            <input type="search" placeholder="Search scripts..." class="w-full bg-card/35 rounded-l-md px-2.5 md:px-4 py-3 md:py-3.5 border-r-0 border border-border outline-none focus:border-primary focus:outline-none">

            <button class="px-4 md:px-6 py-[13px] md:py-[15px] cursor-pointer rounded-r-md tracking-wide bg-gradient-cta text-primary-foreground flex items-center gap-2 hover:opacity-90"><i class="ri-search-2-line"></i> Search</button>
        </div>
    </div>

    <div class="mt-5 md:mt-10 grid gap-8 lg:grid-cols-[320px_1fr]">

        <!-- Filters Sidebar -->

        <!-- Desktop Filters -->
        <aside class="border border-border rounded-xl h-[80vh] hidden lg:block px-3 md:px-6 py-5 md:py-8 bg-card/30 backdrop-blur">
            
            <div class="border-b border-border pb-2 mb-3">
                <h1 class=" text-lg">Categories</h1>
            </div>

            <!-- Category List -->
            <ul class="space-y-2">
                <li>
                    <button type="button" class="w-full flex items-center justify-between cursor-pointer text-sm py-1.5 transition-colors text-brand font-semibold text-primary">
                        <span>All</span>
                        <span class="text-xs opacity-60">6</span>
                    </button>
                </li>
                <li>
                    <button type="button" class="w-full flex items-center justify-between cursor-pointer text-sm py-1.5 transition-colors text-muted-foreground hover:text-foreground">
                        <span>SaaS Dashboard</span>
                        <span class="text-xs opacity-60">1</span>
                    </button>
                </li>
                <li>
                    <button type="button" class="w-full flex items-center justify-between cursor-pointer text-sm py-1.5 transition-colors text-muted-foreground hover:text-foreground">
                        <span>E-commerce</span>
                        <span class="text-xs opacity-60">1</span>
                    </button>
                </li>
                <li>
                    <button type="button" class="w-full flex items-center justify-between cursor-pointer text-sm py-1.5 transition-colors text-muted-foreground hover:text-foreground">
                        <span>Blog / CMS</span>
                        <span class="text-xs opacity-60">1</span>
                    </button>
                </li>
                <li>
                    <button type="button" class="w-full flex items-center justify-between cursor-pointer text-sm py-1.5 transition-colors text-muted-foreground hover:text-foreground">
                        <span>Portfolio</span>
                        <span class="text-xs opacity-60">1</span>
                    </button>
                </li>
                <li>
                    <button type="button" class="w-full flex items-center justify-between cursor-pointer text-sm py-1.5 transition-colors text-muted-foreground hover:text-foreground">
                        <span>Landing Page</span>
                        <span class="text-xs opacity-60">1</span>
                    </button>
                </li>
            </ul>
        </aside>

        <!-- Mobile Filters Toggle -->
        <div class="lg:hidden bg-card/30 backdrop-blur rounded-md p-3">
            <p class="text-sm font-medium mb-1">Filters</p>

            <select name="" class="input bg-card/50 px-2.5! py-2">
                <option value="">All Items</option>
                <option value="1">Item 1</option>
                <option value="2">Item 2</option>
                <option value="3">Item 3</option>
            </select>
        </div>

        <!-- Scripts Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 xl:grid-cols-3 gap-4">
            <!-- Product Card -->
            <div class="group relative h-fit overflow-hidden rounded-xl border border-border bg-card shadow-md shadow-shadow transition-all duration-500 hover:-translate-y-1.5">

                <!-- Product Image -->
                <a href="#" class="relative h-45 flex overflow-hidden bg-red-500">
                    <img src="{{ asset('assets/images/banner1.avif') }}" alt="Product Image" class="w-full h-full object-cover">

                    <!-- Discount Badge -->
                    <div class="absolute right-4 top-4 rounded-full bg-orange px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-white shadow-lg">
                        50% OFF
                    </div>

                </a>

                <!-- Product Details -->
                <div class="space-y-2 p-3">
                    
                    <!-- Product Title and Author -->
                    <div class="space-y-1.5">
                        <a href="#" class="line-clamp-1 md:text-sm lg:text-base font-semibold leading-snug text-foreground transition-colors hover:text-primary">
                            Webby — AI-Powered No-Code Website Builder SaaS Platform
                        </a>
                        <p class="text-xs text-muted-foreground">
                            by <span class="text-foreground/80">TitanSystems</span> in 
                            <span class="text-primary/90">PHP Scripts</span>
                        </p>
                    </div>
                    
                    <!-- Price and Rating -->
                    <div class="space-y-3">

                        <div class="flex items-center justify-between gap-3 lg:flex-col xl:flex-row lg:items-start lg:gap-0.5 xl:gap-3">
                            <div class="flex items-baseline gap-2">
                                <span class="text-xs text-muted-foreground line-through">$ 79</span
                                ><span class="text-base font-bold text-foreground">$ 39</span>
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
                <a href="#" class="relative h-45 flex overflow-hidden bg-red-500">
                    <img src="{{ asset('assets/images/00_Live+Preview+1.avif') }}" alt="Product Image" class="w-full h-full object-cover">

                    <!-- Discount Badge -->
                    <div class="absolute right-4 top-4 rounded-full bg-orange px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-white shadow-lg">
                        50% OFF
                    </div>

                </a>

                <!-- Product Details -->
                <div class="space-y-2 p-3">
                    
                    <!-- Product Title and Author -->
                    <div class="space-y-1.5">
                        <a href="#" class="line-clamp-1 md:text-sm lg:text-base font-semibold leading-snug text-foreground transition-colors hover:text-primary">
                            Webby — AI-Powered No-Code Website Builder SaaS Platform
                        </a>
                        <p class="text-xs text-muted-foreground">
                            by <span class="text-foreground/80">TitanSystems</span> in 
                            <span class="text-primary/90">PHP Scripts</span>
                        </p>
                    </div>
                    
                    <!-- Price and Rating -->
                    <div class="space-y-3">

                        <div class="flex items-center justify-between gap-3 lg:flex-col xl:flex-row lg:items-start lg:gap-0.5 xl:gap-3">
                            <div class="flex items-baseline gap-2">
                                <span class="text-xs text-muted-foreground line-through">$ 79</span
                                ><span class="text-base font-bold text-foreground">$ 39</span>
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
                <a href="#" class="relative h-45 flex overflow-hidden bg-red-500">
                    <img src="{{ asset('assets/images/00_Preview.avif') }}" alt="Product Image" class="w-full h-full object-cover">

                    <!-- Discount Badge -->
                    <div class="absolute right-4 top-4 rounded-full bg-orange px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-white shadow-lg">
                        50% OFF
                    </div>

                </a>

                <!-- Product Details -->
                <div class="space-y-2 p-3">
                    
                    <!-- Product Title and Author -->
                    <div class="space-y-1.5">
                        <a href="#" class="line-clamp-1 md:text-sm lg:text-base font-semibold leading-snug text-foreground transition-colors hover:text-primary">
                            Webby — AI-Powered No-Code Website Builder SaaS Platform
                        </a>
                        <p class="text-xs text-muted-foreground">
                            by <span class="text-foreground/80">TitanSystems</span> in 
                            <span class="text-primary/90">PHP Scripts</span>
                        </p>
                    </div>
                    
                    <!-- Price and Rating -->
                    <div class="space-y-3">

                        <div class="flex items-center justify-between gap-3 lg:flex-col xl:flex-row lg:items-start lg:gap-0.5 xl:gap-3">
                            <div class="flex items-baseline gap-2">
                                <span class="text-xs text-muted-foreground line-through">$ 79</span
                                ><span class="text-base font-bold text-foreground">$ 39</span>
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
                <a href="#" class="relative h-45 flex overflow-hidden bg-red-500">
                    <img src="{{ asset('assets/images/01_Preview.avif') }}" alt="Product Image" class="w-full h-full object-cover">

                    <!-- Discount Badge -->
                    <div class="absolute right-4 top-4 rounded-full bg-orange px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-white shadow-lg">
                        50% OFF
                    </div>

                </a>

                <!-- Product Details -->
                <div class="space-y-2 p-3">
                    
                    <!-- Product Title and Author -->
                    <div class="space-y-1.5">
                        <a href="#" class="line-clamp-1 md:text-sm lg:text-base font-semibold leading-snug text-foreground transition-colors hover:text-primary">
                            Webby — AI-Powered No-Code Website Builder SaaS Platform
                        </a>
                        <p class="text-xs text-muted-foreground">
                            by <span class="text-foreground/80">TitanSystems</span> in 
                            <span class="text-primary/90">PHP Scripts</span>
                        </p>
                    </div>
                    
                    <!-- Price and Rating -->
                    <div class="space-y-3">

                        <div class="flex items-center justify-between gap-3 lg:flex-col xl:flex-row lg:items-start lg:gap-0.5 xl:gap-3">
                            <div class="flex items-baseline gap-2">
                                <span class="text-xs text-muted-foreground line-through">$ 79</span
                                ><span class="text-base font-bold text-foreground">$ 39</span>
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
    
</section>

<!-- footer area -->
@include('frontend.home.inc.footer-section')

@endsection