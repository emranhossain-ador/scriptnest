@extends('frontend.layouts.app')
@section('content')
    <main class="mx-auto max-w-7xl px-3 md:px-6 py-10">
        <header class="flex flex-wrap items-start justify-between gap-6 pb-6">
            <div>
                <h1 class="font-display text-2xl md:text-3xl  font-bold tracking-wide">
                    Three Sided Box| Phaser 4 HTML5 Game</span>
                </h1>
                <div class="mt-3 flex flex-wrap items-center gap-3 text-sm">
                    <span class="text-muted-foreground">By</span><a href="#"
                        class="font-medium text-violet hover:underline">gridmazestudio</a>
                    <span
                        class="inline-flex items-center gap-1.5 rounded-full border border-emerald-500/30 bg-emerald-500/10 px-2.5 py-1 text-xs font-semibold text-emerald-400">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" class="lucide lucide-badge-check w-3.5 h-3.5" aria-hidden="true">
                            <path
                                d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76Z">
                            </path>
                            <path d="m9 12 2 2 4-4"></path>
                        </svg>
                        Recently Updated
                    </span>

                    <span class="inline-flex items-center gap-1 text-[13px] text-muted-foreground">
                        <i class="ri-star-fill text-amber-400"></i>
                        <i class="ri-star-fill text-amber-400"></i>
                        <i class="ri-star-fill text-amber-400"></i>
                        <i class="ri-star-line"></i>
                        <i class="ri-star-line"></i>
                        4.9 (1.2k)
                    </span>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <!-- Save -->
                <button
                    class="grid place-items-center w-10 h-10 rounded-full border border-border bg-card/50 hover:bg-accent transition">
                    <i class="ri-heart-line text-lg"></i>
                </button>

                <!-- Share -->
                <button
                    class="grid place-items-center w-10 h-10 rounded-full border border-border bg-card/50 hover:bg-accent transition">
                    <i class="ri-share-line"></i>
                </button>
            </div>
        </header>

        <div x-data="{ activeTab: 'details' }" class="mt-6">

            <!-- Items Details -->
            <div class=" flex items-center gap-1 border-b border-border">
                <button x-on:click="activeTab = 'details'"
                    :class="activeTab === 'details' ? 'bg-gradient-cta text-white' : 'text-foreground hover:text-violet'"
                    class="relative inline-flex items-center cursor-pointer gap-2 px-4 py-3 text-sm font-medium transition">
                    <i class="ri-information-line"></i>
                    Item Details
                </button>

                <button x-on:click="activeTab = 'comments'"
                    :class="activeTab === 'comments' ? 'bg-gradient-cta text-white' : 'text-foreground hover:text-violet'"
                    class="relative inline-flex items-center cursor-pointer gap-2 px-4 py-3 text-sm font-medium transition ">
                    <i class="ri-message-2-line"></i>
                    Comments
                    <span :class="activeTab === 'comments' ? 'bg-white/10 text-white' : 'bg-violet/20 text-violet'"
                        class="ml-1 rounded-md bg-violet/20 px-1.5 py-0.5 text-[10px] font-bold text-violet">10</span>
                </button>
            </div>


            <!-------------- Tab Content -------------->
            <div class="mt-8 grid grid-cols-1 lg:grid-cols-3 gap-8 ">
                <div class="lg:col-span-2">

                    <!-- Details -->
                    <div x-show="activeTab === 'details'" x-cloak class="space-y-6">
                        <!-- Banner -->
                        <div class="relative overflow-hidden rounded-2xl border border-border bg-card/40 backdrop-blur-xl">
                            <div class="w-full h-90 md:h-110">
                                <img src="{{ asset('assets/images/banner1.avif') }}" alt="banner"
                                    class="w-full h-full object-cover">
                            </div>
                        </div>

                        <div x-data="{ showScreenShort: false }" class="flex flex-col gap-6">
                            <div class="flex flex-wrap gap-3">
                                <!-- Screenshots -->
                                <button x-on:click="showScreenShort = !showScreenShort"
                                    class="inline-flex items-center gap-2 rounded-md text-white bg-gradient-cta px-3 py-1 text-xs md:px-5 md:py-2 md:text-sm font-medium md:font-semibold shadow-shadow-glow cursor-pointer hover:opacity-95 transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-image w-4 h-4 text-white" aria-hidden="true">
                                        <rect width="18" height="18" x="3" y="3" rx="2" ry="2">
                                        </rect>
                                        <circle cx="9" cy="9" r="2"></circle>
                                        <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"></path>
                                    </svg>
                                    Screenshots
                                </button>

                                <!-- Live Preview -->
                                <button
                                    class="inline-flex items-center gap-2 rounded-md text-white bg-gradient-cta px-3 py-1 text-xs md:px-5 md:py-2 md:text-sm font-medium md:font-semibold shadow-shadow-glow cursor-pointer hover:opacity-95 transition">
                                    <i class="ri-play-large-fill text-lg"></i>
                                    Live Preview
                                </button>
                            </div>

                            <div x-show="showScreenShort" x-transition x-cloak
                                class="rounded-2xl border border-border bg-card/40 backdrop-blur-xl p-4 md:p-5">
                                <!-- Screenshots -->
                                <div class="flex items-center gap-2 mb-4">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round"
                                        class="lucide lucide-image w-4 h-4 text-muted-foreground" aria-hidden="true">
                                        <rect width="18" height="18" x="3" y="3" rx="2" ry="2">
                                        </rect>
                                        <circle cx="9" cy="9" r="2"></circle>
                                        <path d="m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21"></path>
                                    </svg>

                                    <h3 class="text-sm font-semibold text-foreground">Screenshots</h3>
                                    <span class="ml-auto text-xs text-muted-foreground">4 images</span>
                                </div>

                                <!-- Screenshot Grid -->
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-3">

                                    <button
                                        class="group relative aspect-video overflow-hidden rounded-xl border border-border bg-background/60 focus:outline-none focus:ring-2 focus:ring-violet/50 transition cursor-pointer"
                                        aria-label="Open screenshot 1">
                                        <img src="{{ asset('assets/images/banner1.avif') }}"
                                            alt="Gameplay screenshot — isometric cube puzzle"
                                            class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-110" />

                                        <!-- Zoom Indicator -->
                                        <div
                                            class="absolute inset-0 flex items-center justify-center bg-black/0 group-hover:bg-black/30 transition duration-300">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="lucide lucide-maximize2 lucide-maximize-2 w-6 h-6 text-white opacity-0 group-hover:opacity-100 transition duration-300 drop-shadow-lg"
                                                aria-hidden="true">
                                                <path d="M15 3h6v6"></path>
                                                <path d="m21 3-7 7"></path>
                                                <path d="m3 21 7-7"></path>
                                                <path d="M9 21H3v-6"></path>
                                            </svg>
                                        </div>
                                    </button>

                                    <button
                                        class="group relative aspect-video overflow-hidden rounded-xl border border-border bg-background/60 focus:outline-none focus:ring-2 focus:ring-violet/50 transition cursor-pointer"
                                        aria-label="Open screenshot 1">
                                        <img src="{{ asset('assets/images/banner1.avif') }}"
                                            alt="Gameplay screenshot — isometric cube puzzle"
                                            class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-110" />

                                        <!-- Zoom Indicator -->
                                        <div
                                            class="absolute inset-0 flex items-center justify-center bg-black/0 group-hover:bg-black/30 transition duration-300">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="lucide lucide-maximize2 lucide-maximize-2 w-6 h-6 text-white opacity-0 group-hover:opacity-100 transition duration-300 drop-shadow-lg"
                                                aria-hidden="true">
                                                <path d="M15 3h6v6"></path>
                                                <path d="m21 3-7 7"></path>
                                                <path d="m3 21 7-7"></path>
                                                <path d="M9 21H3v-6"></path>
                                            </svg>
                                        </div>
                                    </button>

                                    <button
                                        class="group relative aspect-video overflow-hidden rounded-xl border border-border bg-background/60 focus:outline-none focus:ring-2 focus:ring-violet/50 transition cursor-pointer"
                                        aria-label="Open screenshot 1">
                                        <img src="{{ asset('assets/images/banner1.avif') }}"
                                            alt="Gameplay screenshot — isometric cube puzzle"
                                            class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-110" />

                                        <!-- Zoom Indicator -->
                                        <div
                                            class="absolute inset-0 flex items-center justify-center bg-black/0 group-hover:bg-black/30 transition duration-300">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="lucide lucide-maximize2 lucide-maximize-2 w-6 h-6 text-white opacity-0 group-hover:opacity-100 transition duration-300 drop-shadow-lg"
                                                aria-hidden="true">
                                                <path d="M15 3h6v6"></path>
                                                <path d="m21 3-7 7"></path>
                                                <path d="m3 21 7-7"></path>
                                                <path d="M9 21H3v-6"></path>
                                            </svg>
                                        </div>
                                    </button>

                                    <button
                                        class="group relative aspect-video overflow-hidden rounded-xl border border-border bg-background/60 focus:outline-none focus:ring-2 focus:ring-violet/50 transition cursor-pointer"
                                        aria-label="Open screenshot 1">
                                        <img src="{{ asset('assets/images/banner1.avif') }}"
                                            alt="Gameplay screenshot — isometric cube puzzle"
                                            class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-110" />

                                        <!-- Zoom Indicator -->
                                        <div
                                            class="absolute inset-0 flex items-center justify-center bg-black/0 group-hover:bg-black/30 transition duration-300">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="lucide lucide-maximize2 lucide-maximize-2 w-6 h-6 text-white opacity-0 group-hover:opacity-100 transition duration-300 drop-shadow-lg"
                                                aria-hidden="true">
                                                <path d="M15 3h6v6"></path>
                                                <path d="m21 3-7 7"></path>
                                                <path d="m3 21 7-7"></path>
                                                <path d="M9 21H3v-6"></path>
                                            </svg>
                                        </div>
                                    </button>

                                    <button
                                        class="group relative aspect-video overflow-hidden rounded-xl border border-border bg-background/60 focus:outline-none focus:ring-2 focus:ring-violet/50 transition cursor-pointer"
                                        aria-label="Open screenshot 1">
                                        <img src="{{ asset('assets/images/banner1.avif') }}"
                                            alt="Gameplay screenshot — isometric cube puzzle"
                                            class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-110" />

                                        <!-- Zoom Indicator -->
                                        <div
                                            class="absolute inset-0 flex items-center justify-center bg-black/0 group-hover:bg-black/30 transition duration-300">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="lucide lucide-maximize2 lucide-maximize-2 w-6 h-6 text-white opacity-0 group-hover:opacity-100 transition duration-300 drop-shadow-lg"
                                                aria-hidden="true">
                                                <path d="M15 3h6v6"></path>
                                                <path d="m21 3-7 7"></path>
                                                <path d="m3 21 7-7"></path>
                                                <path d="M9 21H3v-6"></path>
                                            </svg>
                                        </div>
                                    </button>

                                    <button
                                        class="group relative aspect-video overflow-hidden rounded-xl border border-border bg-background/60 focus:outline-none focus:ring-2 focus:ring-violet/50 transition cursor-pointer"
                                        aria-label="Open screenshot 1">
                                        <img src="{{ asset('assets/images/banner1.avif') }}"
                                            alt="Gameplay screenshot — isometric cube puzzle"
                                            class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-110" />

                                        <!-- Zoom Indicator -->
                                        <div
                                            class="absolute inset-0 flex items-center justify-center bg-black/0 group-hover:bg-black/30 transition duration-300">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="lucide lucide-maximize2 lucide-maximize-2 w-6 h-6 text-white opacity-0 group-hover:opacity-100 transition duration-300 drop-shadow-lg"
                                                aria-hidden="true">
                                                <path d="M15 3h6v6"></path>
                                                <path d="m21 3-7 7"></path>
                                                <path d="m3 21 7-7"></path>
                                                <path d="M9 21H3v-6"></path>
                                            </svg>
                                        </div>
                                    </button>

                                    <button
                                        class="group relative aspect-video overflow-hidden rounded-xl border border-border bg-background/60 focus:outline-none focus:ring-2 focus:ring-violet/50 transition cursor-pointer"
                                        aria-label="Open screenshot 1">
                                        <img src="{{ asset('assets/images/banner1.avif') }}"
                                            alt="Gameplay screenshot — isometric cube puzzle"
                                            class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-110" />

                                        <!-- Zoom Indicator -->
                                        <div
                                            class="absolute inset-0 flex items-center justify-center bg-black/0 group-hover:bg-black/30 transition duration-300">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="lucide lucide-maximize2 lucide-maximize-2 w-6 h-6 text-white opacity-0 group-hover:opacity-100 transition duration-300 drop-shadow-lg"
                                                aria-hidden="true">
                                                <path d="M15 3h6v6"></path>
                                                <path d="m21 3-7 7"></path>
                                                <path d="m3 21 7-7"></path>
                                                <path d="M9 21H3v-6"></path>
                                            </svg>
                                        </div>
                                    </button>

                                    <button
                                        class="group relative aspect-video overflow-hidden rounded-xl border border-border bg-background/60 focus:outline-none focus:ring-2 focus:ring-violet/50 transition cursor-pointer"
                                        aria-label="Open screenshot 1">
                                        <img src="{{ asset('assets/images/banner1.avif') }}"
                                            alt="Gameplay screenshot — isometric cube puzzle"
                                            class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-110" />

                                        <!-- Zoom Indicator -->
                                        <div
                                            class="absolute inset-0 flex items-center justify-center bg-black/0 group-hover:bg-black/30 transition duration-300">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                class="lucide lucide-maximize2 lucide-maximize-2 w-6 h-6 text-white opacity-0 group-hover:opacity-100 transition duration-300 drop-shadow-lg"
                                                aria-hidden="true">
                                                <path d="M15 3h6v6"></path>
                                                <path d="m21 3-7 7"></path>
                                                <path d="m3 21 7-7"></path>
                                                <path d="M9 21H3v-6"></path>
                                            </svg>
                                        </div>
                                    </button>

                                </div>
                            </div>
                        </div>


                        <div class="pt-4">
                            <h1 class="text-2xl font-extrabold text-gradient tracking-wide">Overview</h1>
                        </div>

                        <article
                            class="rounded-2xl border border-border bg-card/40 backdrop-blur-xl p-6 md:p-8 leading-relaxed text-muted-foreground">
                            <p class="text-foreground">
                                <strong class="font-semibold">Three Sided Box</strong> is a brain-teasing isometric puzzle
                                game
                                template (built with <strong>Phaser 4 + TypeScript</strong>) where players activate box
                                faces by
                                drawing connected paths across a 3D grid.
                            </p>
                            <p class="mt-4">
                                Strategically navigate branching paths, avoid dead ends, and complete every level by
                                activating all
                                visible faces — all rendered in a stunning
                                <strong class="text-foreground">2.5D isometric projection</strong> using purely
                                <strong class="text-foreground">2D sprite assets</strong> (no 3D models or rendering
                                required).
                            </p>

                        </article>
                    </div>

                    <!-- Comments -->
                    <div x-show="activeTab === 'comments'" x-cloak class="space-y-6">
                        <h1 class="text-2xl font-extrabold text-gradient tracking-wide">558 comments found.</h1>
                        <div class="space-y-4">

                            <div class="bg-card/30 border border-border rounded-lg">
                                <!-- Comment Header -->
                                <div class="bg-background flex items-center justify-between rounded-t-lg p-4">
                                    <div class="flex items-center gap-1 5">
                                        <i class="ri-star-fill text-amber-500"></i>
                                        <i class="ri-star-fill text-amber-500"></i>
                                        <i class="ri-star-fill text-amber-500"></i>
                                        <i class="ri-star-line"></i>
                                        <i class="ri-star-line"></i>
                                    </div>
                                    <span class="text-sm text-muted-foreground"><i class="ri-time-line"></i> 5 hours
                                        ago</span>
                                </div>

                                <!-- User Comment Content -->
                                <div class="border-b border-border px-4 py-3 space-y-3">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ asset('assets/images/avatar.png') }}" alt="User Avatar"
                                            class="w-10 h-10 rounded-full object-cover shadow shadow-emerald-500/20">

                                        <div>
                                            <div class="space-y-1">
                                                <a href="" class="text-base font-semibold text-blue-500">
                                                    John Doe
                                                </a>
                                                &nbsp;
                                                <span
                                                    class="text-xs text-white rounded-md px-2 py-1 tracking-wide font-medium bg-amber-500 shadow shadow-amber-500/20">User</span>
                                            </div>
                                            <span class="text-xs text-muted-foreground"><i class="ri-time-line"></i> 5
                                                hours ago</span>
                                        </div>

                                    </div>
                                    <p class="text-sm text-muted-foreground">
                                        This is an amazing template! The isometric design is stunning and the gameplay
                                        mechanics are really engaging. Highly recommend it to anyone looking to create a
                                        unique puzzle game.
                                    </p>
                                </div>

                                <!-- Author Comment Content -->
                                <div class="border-b border-border bg-card/40 px-4 py-3 pl-8 space-y-3">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ asset('assets/images/avatar.png') }}" alt="User Avatar"
                                            class="w-10 h-10 rounded-full object-cover shadow shadow-emerald-500/20">

                                        <div>
                                            <div class="space-y-1">
                                                <a href="" class="text-base font-semibold text-blue-500">
                                                    John Doe
                                                </a>
                                                &nbsp;
                                                <span
                                                    class="text-xs text-white rounded-md px-2 py-1 tracking-wide font-medium bg-primary shadow shadow-shadow-glow">Author</span>
                                            </div>
                                            <span class="text-xs text-muted-foreground"><i class="ri-time-line"></i> 5
                                                hours ago</span>
                                        </div>

                                    </div>
                                    <p class="text-sm text-muted-foreground">
                                        This is an amazing template! The isometric design is stunning and the gameplay
                                        mechanics are really engaging. Highly recommend it to anyone looking to create a
                                        unique puzzle game.
                                    </p>
                                </div>

                            </div>

                        </div>
                    </div>

                </div>


                <!-- Sidebar Tab -->

                <div x-data="{ sidebarTab: 'regular' }" class="space-y-6">
                    <div class="flex items-center gap-4  rounded-md bg-card/40 border border-border">
                        <button @click="sidebarTab = 'regular'"
                            :class="{ 'bg-gradient-cta text-white': sidebarTab === 'regular' }"
                            class="w-full  px-3 py-2.5 text-white rounded-md cursor-pointer transition">
                            Regular License
                        </button>
                        <button @click="sidebarTab = 'extended'"
                            :class="{ 'bg-gradient-cta text-white': sidebarTab === 'extended' }"
                            class="w-full px-3 py-2.5 text-white rounded-md cursor-pointer transition">
                            Extended License
                        </button>
                    </div>

                    <!------------ License Content ------------>

                    <!-- Regular License -->
                    <aside x-show="sidebarTab === 'regular'" x-transition x-clock class="space-y-6">
                        <form action="">
                            <div
                                class="rounded-2xl border border-border bg-card/60 backdrop-blur-xl p-3 md:p-6 lg:px-3 xl:p-6 shadow-shadow-glow">

                                <div class="flex items-start justify-between">
                                    <div>
                                        <h1 class="font-semibold">
                                            Regular License
                                        </h1>
                                        <p class="mt-1 text-xs text-muted-foreground">Use in one end product, paid or free.
                                        </p>
                                    </div>

                                    <div class="text-right leading-none">
                                        <span class="align-top text-[15px] font-medium text-muted-foreground">$</span><span
                                            class="font-display text-4xl font-bold tracking-tight">29</span>
                                    </div>
                                </div>

                                <div class="my-5 h-px bg-border"></div>

                                <ul class="space-y-2.5 text-sm">
                                    <li class="flex items-start gap-2.5">
                                        <i class="ri-check-fill text-emerald-400 font-black"></i>
                                        Quality checked by Saka
                                    </li>
                                    <li class="flex items-start gap-2.5">
                                        <i class="ri-check-fill text-emerald-400 font-black"></i>
                                        Future updates
                                    </li>
                                    <li class="flex items-start gap-2.5">
                                        <i class="ri-check-fill text-emerald-400 font-black"></i>
                                        6 months support from gridmazestudio
                                    </li>
                                </ul>

                                <label
                                    class="mt-5 flex items-start gap-3 rounded-xl border border-border bg-background/40 p-3 cursor-pointer hover:border-violet/40 transition">
                                    <input class="mt-0.5 h-4 w-4 rounded border-border accent-violet " type="checkbox" />

                                    <div class="flex-1 text-sm"><span class="text-foreground">Extend support to 12
                                            months</span></div>

                                    <div class="text-sm text-right">
                                        <span class="text-muted-foreground line-through mr-1.5">$22.75</span>
                                        <span class="font-semibold">$9.75</span>
                                    </div>
                                </label>

                                <div class="mt-5">
                                    <div class="text-sm font-medium mb-2">Quantity</div>
                                    <div class="flex items-center gap-2">
                                        <button
                                            class="grid place-items-center cursor-pointer w-10 h-10 rounded-lg border border-border bg-background/60 hover:bg-accent transition">
                                            <i class="ri-add-large-line"></i>
                                        </button>

                                        <input readonly
                                            class="flex-1 text-center rounded-lg border border-border bg-background/60 py-2 text-sm focus:outline-none "
                                            value="1" />

                                        <button
                                            class="grid place-items-center cursor-pointer w-10 h-10 rounded-lg border border-border bg-background/60 hover:bg-accent transition">
                                            <i class="ri-subtract-line"></i>
                                        </button>
                                    </div>
                                </div>

                                <!-- Total Price -->
                                <div
                                    class="mt-5 flex items-center justify-between rounded-md border border-border bg-background/40 px-4 py-3">
                                    <span class="text-sm text-muted-foreground">Total</span><span
                                        class="font-display text-2xl font-bold tracking-wide text-gradient">$ 29.00</span>
                                </div>

                                <a href="/checkout"
                                    class="mt-5 flex items-center justify-center gap-2 rounded-md text-white bg-gradient-cta px-5 py-3 text-sm font-semibold shadow-shadow-glow hover:opacity-95 transition">
                                    <i class="ri-shopping-cart-line font-normal"></i>
                                    Add to Cart
                                </a>

                                <p class="mt-3 text-center text-xs italic text-muted-foreground">
                                    Price is in US dollars and excludes tax and handling fees
                                </p>
                            </div>
                        </form>
                    </aside>

                    <!-- Extended License -->
                    <aside x-show="sidebarTab === 'extended'" x-transition x-clock class="space-y-6">
                        <form action="">
                            <div
                                class="rounded-2xl border border-border bg-card/60 backdrop-blur-xl p-3 md:p-6 lg:px-3 xl:p-6 shadow-shadow-glow">

                                <div class="flex items-start justify-between">
                                    <div>
                                        <h1 class="font-semibold">
                                            Extended License
                                        </h1>
                                        <p class="mt-1 text-xs text-muted-foreground">Use in multiple end products, paid or
                                            free.</p>
                                    </div>

                                    <div class="text-right leading-none">
                                        <span class="align-top text-[15px] font-medium text-muted-foreground">$</span><span
                                            class="font-display text-4xl font-bold tracking-tight">59</span>
                                    </div>
                                </div>

                                <div class="my-5 h-px bg-border"></div>

                                <ul class="space-y-2.5 text-sm">
                                    <li class="flex items-start gap-2.5">
                                        <i class="ri-check-fill text-emerald-400 font-black"></i>
                                        Quality checked by Saka
                                    </li>
                                    <li class="flex items-start gap-2.5">
                                        <i class="ri-check-fill text-emerald-400 font-black"></i>
                                        Future updates
                                    </li>
                                    <li class="flex items-start gap-2.5">
                                        <i class="ri-check-fill text-emerald-400 font-black"></i>
                                        6 months support from gridmazestudio
                                    </li>
                                </ul>

                                <label
                                    class="mt-5 flex items-start gap-3 rounded-xl border border-border bg-background/40 p-3 cursor-pointer hover:border-violet/40 transition">
                                    <input class="mt-0.5 h-4 w-4 rounded border-border accent-violet " type="checkbox" />

                                    <div class="flex-1 text-sm"><span class="text-foreground">Extend support to 12
                                            months</span></div>

                                    <div class="text-sm text-right">
                                        <span class="text-muted-foreground line-through mr-1.5">$22.75</span>
                                        <span class="font-semibold">$9.75</span>
                                    </div>
                                </label>

                                <div class="mt-5">
                                    <div class="text-sm font-medium mb-2">Quantity</div>
                                    <div class="flex items-center gap-2">
                                        <button
                                            class="grid place-items-center cursor-pointer w-10 h-10 rounded-lg border border-border bg-background/60 hover:bg-accent transition">
                                            <i class="ri-add-large-line"></i>
                                        </button>

                                        <input readonly
                                            class="flex-1 text-center rounded-lg border border-border bg-background/60 py-2 text-sm focus:outline-none "
                                            value="1" />

                                        <button
                                            class="grid place-items-center cursor-pointer w-10 h-10 rounded-lg border border-border bg-background/60 hover:bg-accent transition">
                                            <i class="ri-subtract-line"></i>
                                        </button>
                                    </div>
                                </div>

                                <!-- Total Price -->
                                <div
                                    class="mt-5 flex items-center justify-between rounded-md border border-border bg-background/40 px-4 py-3">
                                    <span class="text-sm text-muted-foreground">Total</span><span
                                        class="font-display text-2xl font-bold tracking-wide text-gradient">$ 70.00</span>
                                </div>

                                <a href="/checkout"
                                    class="mt-5 flex items-center justify-center gap-2 rounded-md text-white bg-gradient-cta px-5 py-3 text-sm font-semibold shadow-shadow-glow hover:opacity-95 transition">
                                    <i class="ri-shopping-cart-line font-normal"></i>
                                    Add to Cart
                                </a>

                                <p class="mt-3 text-center text-xs italic text-muted-foreground">
                                    Price is in US dollars and excludes tax and handling fees
                                </p>
                            </div>
                        </form>
                    </aside>

                </div>


            </div>

        </div>
    </main>
@endsection
