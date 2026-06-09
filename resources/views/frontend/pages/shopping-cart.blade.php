@extends('frontend.layouts.app')
@section('content')

<div class="mx-auto max-w-7xl px-3 md:px-6 pb-7 pt-4 space-y-5 md:space-y-8">
    
    <!-- Header Title -->
    <div class="mx-auto flex max-w-7xl items-center justify-between px-4 pb-6 sm:px-6 lg:px-8">

        <div class="flex items-center gap-3">
            <div class="flex h-11 w-11 items-center shrink-0 justify-center bg-gradient-cta rounded-xl text-primary-foreground shadow-shadow-glow">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"  fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-shopping-bag h-5 w-5" aria-hidden="true">
                    <path d="M16 10a4 4 0 0 1-8 0"></path>
                    <path d="M3.103 6.034h17.794"></path>
                    <path
                        d="M3.4 5.467a2 2 0 0 0-.4 1.2V20a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6.667a2 2 0 0 0-.4-1.2l-2-2.667A2 2 0 0 0 17 2H7a2 2 0 0 0-1.6.8z"
                    ></path>
                </svg>
            </div>

            <div>
                <h1 class="font-display text-xl md:text-xl font-semibold tracking-tight">Your Cart</h1>
                <p class="text-sm text-muted-foreground">
                    2 items ready for checkout
                </p>
            </div>
        </div>
        
    </div>
        
    <!-- Card Info -->
    <main>
        <div class="grid gap-6 lg:grid-cols-[1fr_380px]">
            <section class="space-y-4">

                <div class="flex items-center justify-between px-3 md:px-5 py-2.5 md:py-3.5 bg-card backdrop-blur-2xl shadow rounded-md">
                    <a href="{{ route('all_script.index') }}"
                        class="flex items-center justify-center gap-1 md:gap-2 whitespace-nowrap rounded-md text-sm font-medium cursor-pointer transition-all hover:bg-accent/10 bg-accent border border-accent hover:text-accent-foreground px-2.5 md:px-4 py-2 ">
                        <i class="ri-arrow-left-line"></i> 
                        Continue shopping
                    </a>

                    <button type="button" class="inline-flex items-center justify-center gap-2 whitespace-nowrap cursor-pointer transition-colors text-destructive/80 hover:text-destructive text-sm md:text-base">
                        <i class="ri-delete-bin-5-line md:text-lg"></i>
                        Empty cart
                    </button>
                </div>

                <ul class="space-y-4">
                    <li class="group relative overflow-hidden rounded-2xl border bg-card/30 p-5 backdrop-blur border-border transition-all duration-300 hover:-translate-y-0.5 animate-fade-in sm:p-6 shadow-md">

                        <div class="flex flex-col gap-5 md:flex-row relative">
                            
                            <div
                                class="relative h-24 w-24 shrink-0 overflow-hidden rounded-xl p-0.5 shadow-md">
                                <img src="{{ asset('assets/images/banner1.avif') }}" alt="image" width="96" height="96" loading="lazy" class="h-full w-full rounded-[10px] object-cover" />
                            </div>

                            <div class="min-w-0 flex-1">

                                <div class="flex items-center justify-between gap-3">
                                    <a href="#" class="line-clamp-1 md:text-sm lg:text-base font-semibold leading-snug text-foreground transition-colors hover:text-primary">
                                        Webby — AI-Powered No-Code Website Builder SaaS Platform
                                    </a>
                                    <button type="button" class="rounded-full w-8 h-8 cursor-pointer text-destructive transition-colors hover:bg-destructive/10 hover:text-destructive md:relative absolute top-0 right-0 shrink-0">
                                        <i class="ri-close-large-line"></i>
                                    </button>
                                </div>

                                <p class="text-xs text-muted-foreground">
                                    by <span class="text-foreground/80">TitanSystems</span> in 
                                    <span class="text-primary/90">PHP Scripts</span>
                                </p>

                                <div class="mt-3 flex flex-wrap gap-2">
                                    <span class="inline-flex items-center rounded-full bg-accent px-3 py-1 text-xs font-medium text-accent-foreground">Regular License</span>
                                    <span class="inline-flex items-center rounded-full bg-muted px-3 py-1 text-xs font-medium text-muted-foreground">12 months support</span>                                </div>

                                <div class="mt-5 flex flex-wrap items-end justify-between gap-4">
                                    <div class="flex items-center gap-2">
                                        <div class="flex h-10 items-center rounded-lg border overflow-hidden border-border bg-background">

                                            <button type="button" class="flex h-full w-9 items-center justify-center text-lg text-muted-foreground bg-accent transition-colors hover:text-foreground cursor-pointer">
                                                <i class="ri-subtract-line"></i>
                                            </button>
                                            
                                            <input type="text" oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="focus:outline-none w-12 text-center" value="1">

                                            <button type="button" class="flex h-full w-9 items-center justify-center text-lg text-muted-foreground bg-accent transition-colors hover:text-foreground cursor-pointer">
                                                <i class="ri-add-line"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <p class="text-2xl font-bold tracking-tight text-foreground">$51.75</p>
                                </div>

                                <!-- Support -->
                                <label for="ext-schedulex" class="mt-4 flex cursor-pointer items-start gap-3 rounded-xl border p-3 text-sm transition-all border-dashed hover:border-primary/30 bg-accent/40 hover:bg-accent/10 border-border">

                                    <input type="checkbox" name="extend_support" id="ext-schedulex" class="hidden peer">

                                    <div class="w-5 h-5 flex justify-center items-center bg-card border border-border rounded-md shadow 
                                            peer-checked:bg-linear-to-r from-primary to-primary/80 
                                            relative 
                                            before:absolute before:content-['\2713'] before:w-full before:h-full 
                                            before:top-0 before:left-0 before:flex before:justify-center before:items-center  
                                            before:text-white before:opacity-0 
                                            peer-checked:before:opacity-100">
                                        </div>

                                    <div class="flex-1">
                                        <p class="font-medium text-foreground">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-sparkles mr-1 inline h-3.5 w-3.5 text-primary" aria-hidden="true">
                                                <path d="M11.017 2.814a1 1 0 0 1 1.966 0l1.051 5.558a2 2 0 0 0 1.594 1.594l5.558 1.051a1 1 0 0 1 0 1.966l-5.558 1.051a2 2 0 0 0-1.594 1.594l-1.051 5.558a1 1 0 0 1-1.966 0l-1.051-5.558a2 2 0 0 0-1.594-1.594l-5.558-1.051a1 1 0 0 1 0-1.966l5.558-1.051a2 2 0 0 0 1.594-1.594z"></path>
                                                <path d="M20 2v4"></path>
                                                <path d="M22 4h-4"></path>
                                                <circle cx="4" cy="20" r="2"></circle>
                                            </svg>
                                            Extend support to 12 months
                                        </p>
                                        <p class="mt-0.5 text-muted-foreground">
                                            <span class="font-semibold text-foreground">+$ 16.50</span>
                                            · Save $22
                                        </p>
                                    </div>
                                </label>

                            </div>
                        </div>
                    </li>
                    
                </ul>
            </section>
            <aside class="lg:sticky lg:top-6 lg:self-start">
                <div class="overflow-hidden rounded-2xl border border-border bg-card/30 shadow-md animate-scale-in backdrop-blur">

                    <div class="px-6 py-3 text-foreground">
                        <p class="text-xl font-medium opacity-90">Order Summary</p>
                    </div>

                    <div class="space-y-3 p-3 md:p-6">
                        <div class="space-y-2.5 text-sm">
                            <div class="flex justify-between">
                                <span class="text-muted-foreground">Subtotal</span
                                ><span class="font-medium text-foreground">$ 100.75</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-muted-foreground">Taxes &amp; handling</span
                                ><span class="text-xs text-muted-foreground">Calculated at checkout</span>
                            </div>
                        </div>

                        <div data-orientation="horizontal" role="none" class="shrink-0 bg-border h-[1px] w-full"></div>

                        <div class="flex items-center justify-between">
                            <span class="font-semibold text-foreground">Total</span
                            ><span class="text-xl text-gradient font-bold tracking-tight">$ 100.75</span>
                        </div>

                        <button type="submit" class="inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md cursor-pointer bg-gradient-cta text-primary-foreground shadow hover:opacity-90 px-4 py-2 h-12 w-full text-base font-semibold">
                            <i class="ri-lock-2-line"></i>
                            Secure Checkout
                        </button>

                        <div class="grid grid-cols-3 gap-2 pt-2 text-center text-xs text-muted-foreground">

                            <div class="rounded-lg bg-muted/60 p-2">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    width="24"
                                    height="24"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="lucide lucide-shield-check mx-auto mb-1 h-4 w-4 text-success"
                                    aria-hidden="true"
                                >
                                    <path
                                        d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"
                                    ></path>
                                    <path d="m9 12 2 2 4-4"></path>
                                </svg>
                                SSL Secure
                            </div>

                            <div class="rounded-lg bg-muted/60 p-2">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    width="24"
                                    height="24"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="lucide lucide-sparkles mx-auto mb-1 h-4 w-4 text-primary"
                                    aria-hidden="true"
                                >
                                    <path
                                        d="M11.017 2.814a1 1 0 0 1 1.966 0l1.051 5.558a2 2 0 0 0 1.594 1.594l5.558 1.051a1 1 0 0 1 0 1.966l-5.558 1.051a2 2 0 0 0-1.594 1.594l-1.051 5.558a1 1 0 0 1-1.966 0l-1.051-5.558a2 2 0 0 0-1.594-1.594l-5.558-1.051a1 1 0 0 1 0-1.966l5.558-1.051a2 2 0 0 0 1.594-1.594z"
                                    ></path>
                                    <path d="M20 2v4"></path>
                                    <path d="M22 4h-4"></path>
                                    <circle cx="4" cy="20" r="2"></circle>
                                </svg>
                                Instant access
                            </div>

                            <div class="rounded-lg bg-muted/60 p-2">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                    width="24"
                                    height="24"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    class="lucide lucide-shopping-bag mx-auto mb-1 h-4 w-4 text-foreground"
                                    aria-hidden="true"
                                >
                                    <path d="M16 10a4 4 0 0 1-8 0"></path>
                                    <path d="M3.103 6.034h17.794"></path>
                                    <path
                                        d="M3.4 5.467a2 2 0 0 0-.4 1.2V20a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6.667a2 2 0 0 0-.4-1.2l-2-2.667A2 2 0 0 0 17 2H7a2 2 0 0 0-1.6.8z"
                                    ></path>
                                </svg>
                                14-day refund
                            </div>

                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </main>
</div>


@endsection