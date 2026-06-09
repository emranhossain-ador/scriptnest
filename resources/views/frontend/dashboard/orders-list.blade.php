@extends('frontend.layouts.app')
@section('content')

<section class="mx-auto max-w-7xl md:px-6 px-3 pb-6 pt-4">

    <!-- header -->
    @include('frontend.dashboard.inc.header')

    <div class="grid grid-cols-1 lg:grid-cols-[310px_1fr] gap-8">
        
        <!-- Sidebar -->
        @include('frontend.dashboard.inc.sidebar')

        <!-- Content -->
        <div class="bg-card/30 shadow rounded-md border border-border py-3 md:py-6">
            <div class="mb-3 px-3 md:px-6">
                <h2 class="font-display text-lg font-semibold tracking-wide">My Order List</h2>
                <p class="text-sm text-muted-foreground">View and manage your orders.</p>
            </div>


            <div class="mt-5 px-3 md:px-5 space-y-4">

                <!-- Order Item Card -->
                <div class="p-3 md:p-5 rounded-xl border border-border bg-accent/10 shadow-md shadow-accent/60">
                    <div class="flex items-start gap-4 flex-col xl:flex-row">

                        <div class="w-52 h-32 rounded-lg overflow-hidden shrink-0">
                            <img src="{{ asset('assets/images/banner1.avif') }}" alt="banner" class="w-full h-full rounded-lg object-cover">
                        </div>

                        <!-- Order Details -->
                        <div>
                            <div class="space-y-2">
                                <div class="mb-3">
                                    <span class="px-2 py-1 text-amber-500 bg-amber-500/5 rounded text-base border border-amber-500/50 tracking-wider font-semibold whitespace-nowrap"># 39845345</span> 
                                </div>

                                <h1 class="text-sm md:text-base font-semibold text-foreground">
                                    Webby — AI-Powered No-Code Website Builder SaaS Platform
                                </h1>
                                <div class="flex items-center gap-2 md:gap-4">
                                    <p class="text-xs md:text-sm text-muted-foreground">Category: eCommerce</p>
                                    <p class="text-xs md:text-sm text-muted-foreground">Price: <span class="text-base font-semibold">$ 50</span></p>
                                    <p class="text-xs md:text-sm text-muted-foreground">Qty: 5</p>
                                </div>

                                <div class="flex items-center flex-wrap md:flex-nowrap gap-2 md:gap-5 lg:gap-3 xl:gap-5">
                                    <p class="text-[15px] lg:text-sm xl:text-base text-muted-foreground">12 months support $ 15</p>

                                    <div class="flex items-center gap-2">
                                        <span class="text-[15px] lg:text-sm xl:text-base text-muted-foreground">Status :</span>
                                        <label wire:click="changeStatus(2)" class="px-2 py-0.5 bg-green-600 shadow-md rounded text-[13px] tracking-wider text-white font-semibold cursor-pointer whitespace-nowrap">
                                            <i class="ri-check-line font-black"></i> Delivered
                                        </label> 
                                    </div>

                                    <p class="text-[15px] lg:text-sm xl:text-base text-muted-foreground">Created at: <i class="ri-time-line"></i> 20-5-2025 20:40</p>
                                </div>

                            </div>
                            <!-- Action -->
                            <div class="flex items-center justify-between mt-3">
                                <a href="" class="px-3 py-1.5 text-[15px] font-medium bg-destructive text-white rounded-md hover:bg-destructive/80 transition-all"><i class="ri-prohibited-2-line"></i> Order Cancel</a>
                                <a href="" class="px-3 py-1.5 text-[15px] font-medium bg-green-500 text-white rounded-md hover:bg-green-500/80 transition-all"><i class="ri-download-line"></i> Download</a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Order Item Card -->
                <div class="p-3 md:p-5 rounded-xl border border-border bg-accent/10 shadow-md shadow-accent/60">
                    <div class="flex items-start gap-4 flex-col xl:flex-row">

                        <div class="w-52 h-32 rounded-lg overflow-hidden shrink-0">
                            <img src="{{ asset('assets/images/00_Live+Preview+1.avif') }}" alt="banner" class="w-full h-full rounded-lg object-cover">
                        </div>

                        <!-- Order Details -->
                        <div>
                            <div class="space-y-2">
                                <div class="mb-3">
                                    <span class="px-2 py-1 text-amber-500 bg-amber-500/5 rounded text-base border border-amber-500/50 tracking-wider font-semibold whitespace-nowrap"># 39845345</span> 
                                </div>

                                <h1 class="text-sm md:text-base font-semibold text-foreground">
                                    Webby — AI-Powered No-Code Website Builder SaaS Platform
                                </h1>
                                <div class="flex items-center gap-2 md:gap-4">
                                    <p class="text-xs md:text-sm text-muted-foreground">Category: eCommerce</p>
                                    <p class="text-xs md:text-sm text-muted-foreground">Price: <span class="text-base font-semibold">$ 50</span></p>
                                    <p class="text-xs md:text-sm text-muted-foreground">Qty: 5</p>
                                </div>

                                <div class="flex items-center flex-wrap md:flex-nowrap gap-2 md:gap-5 lg:gap-3 xl:gap-5">
                                    <p class="text-[15px] lg:text-sm xl:text-base text-muted-foreground">12 months support $ 15</p>

                                    <div class="flex items-center gap-2">
                                        <span class="text-[15px] lg:text-sm xl:text-base text-muted-foreground">Status :</span>
                                        <label wire:click="changeStatus(2)" class="px-2 py-0.5 bg-green-600 shadow-md rounded text-[13px] tracking-wider text-white font-semibold cursor-pointer whitespace-nowrap">
                                            <i class="ri-check-line font-black"></i> Delivered
                                        </label> 
                                    </div>

                                    <p class="text-[15px] lg:text-sm xl:text-base text-muted-foreground">Created at: <i class="ri-time-line"></i> 20-5-2025 20:40</p>
                                </div>

                            </div>
                            <!-- Action -->
                            <div class="flex items-center justify-between mt-3">
                                <a href="" class="px-3 py-1.5 text-[15px] font-medium bg-destructive text-white rounded-md hover:bg-destructive/80 transition-all"><i class="ri-prohibited-2-line"></i> Order Cancel</a>
                                <a href="" class="px-3 py-1.5 text-[15px] font-medium bg-green-500 text-white rounded-md hover:bg-green-500/80 transition-all"><i class="ri-download-line"></i> Download</a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Order Item Card -->
                <div class="p-3 md:p-5 rounded-xl border border-border bg-accent/10 shadow-md shadow-accent/60">
                    <div class="flex items-start gap-4 flex-col xl:flex-row">

                        <div class="w-52 h-32 rounded-lg overflow-hidden shrink-0">
                            <img src="{{ asset('assets/images/00_Preview.avif') }}" alt="banner" class="w-full h-full rounded-lg object-cover">
                        </div>

                        <!-- Order Details -->
                        <div>
                            <div class="space-y-2">
                                <div class="mb-3">
                                    <span class="px-2 py-1 text-amber-500 bg-amber-500/5 rounded text-base border border-amber-500/50 tracking-wider font-semibold whitespace-nowrap"># 39845345</span> 
                                </div>

                                <h1 class="text-sm md:text-base font-semibold text-foreground">
                                    Webby — AI-Powered No-Code Website Builder SaaS Platform
                                </h1>
                                <div class="flex items-center gap-2 md:gap-4">
                                    <p class="text-xs md:text-sm text-muted-foreground">Category: eCommerce</p>
                                    <p class="text-xs md:text-sm text-muted-foreground">Price: <span class="text-base font-semibold">$ 50</span></p>
                                    <p class="text-xs md:text-sm text-muted-foreground">Qty: 5</p>
                                </div>

                                <div class="flex items-center flex-wrap md:flex-nowrap gap-2 md:gap-5 lg:gap-3 xl:gap-5">
                                    <p class="text-[15px] lg:text-sm xl:text-base text-muted-foreground">12 months support $ 15</p>

                                    <div class="flex items-center gap-2">
                                        <span class="text-[15px] lg:text-sm xl:text-base text-muted-foreground">Status :</span>
                                        <label wire:click="changeStatus(2)" class="px-2 py-0.5 bg-green-600 shadow-md rounded text-[13px] tracking-wider text-white font-semibold cursor-pointer whitespace-nowrap">
                                            <i class="ri-check-line font-black"></i> Delivered
                                        </label> 
                                    </div>

                                    <p class="text-[15px] lg:text-sm xl:text-base text-muted-foreground">Created at: <i class="ri-time-line"></i> 20-5-2025 20:40</p>
                                </div>

                            </div>
                            <!-- Action -->
                            <div class="flex items-center justify-between mt-3">
                                <a href="" class="px-3 py-1.5 text-[15px] font-medium bg-destructive text-white rounded-md hover:bg-destructive/80 transition-all"><i class="ri-prohibited-2-line"></i> Order Cancel</a>
                                <a href="" class="px-3 py-1.5 text-[15px] font-medium bg-green-500 text-white rounded-md hover:bg-green-500/80 transition-all"><i class="ri-download-line"></i> Download</a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>

</section>

@endsection

