@extends('frontend.layouts.app')
@section('content')
<section class="relative z-10 mx-auto max-w-7xl px-3 md:px-6 pb-7">
        
    <h1 class="mt-4 font-display text-xl md:text-4xl font-semibold tracking-tight">Checkout</h1>
    <p class="mt-2 text-muted-foreground">Review your order and complete your purchase.</p>
    <div class="mt-5 md:mt-10 grid gap-8 lg:grid-cols-[1fr_420px]">
        <form class="space-y-6">

            <!-- Billing Details -->
            <section class="rounded-2xl border border-border bg-card/30 p-4 md:p-6 backdrop-blur">

                <div class="mb-5 flex items-center gap-3">
                    <span class="flex h-7 w-7 items-center justify-center rounded-full bg-gradient-cta text-xs font-semibold text-white shadow-glow">1</span>
                    <h2 class="font-display text-lg font-semibold">Billing Details</h2>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <label class="block">
                        <span class="mb-1.5 flex items-center gap-1 text-xs font-medium text-muted-foreground">First name <span class="text-red-500">*</span></span>

                        <input type="text" class="input px-4!" placeholder="Jane" />
                    </label>

                    <label class="block">
                        <span class="mb-1.5 flex items-center gap-1 text-xs font-medium text-muted-foreground">
                            Last name <span class="text-red-500">*</span>
                        </span>
                        <input type="text" class="input px-4!" placeholder="Doe" />
                    </label>

                    <label class="block">
                        <span class="mb-1.5 flex items-center gap-1 text-xs font-medium text-muted-foreground">
                            Company
                        </span>
                        <input type="text" class="input px-4!" placeholder="Acme Inc." />
                    </label>
                    
                    <label class="block">
                        <span class="mb-1.5 flex items-center gap-1 text-xs font-medium text-muted-foreground">
                            Country
                        </span>
                        <select class="input px-4!">
                            <option value="US" selected="">United States</option>
                            <option value="UK">United Kingdom</option>
                            <option value="DE">Germany</option>
                            <option value="FR">France</option>
                            <option value="JP">Japan</option>
                        </select>
                    </label>
                    
                    <div class="sm:col-span-2">
                        <label class="block">
                            <span class="mb-1.5 flex items-center gap-1 text-xs font-medium text-muted-foreground">
                                Street address
                            </span>
                            <input required="" class="input px-4!" placeholder="123 Market St." />
                        </label>
                    </div>

                    <label class="block">
                        <span class="mb-1.5 flex items-center gap-1 text-xs font-medium text-muted-foreground">
                            City
                        </span>
                        <input required="" class="input px-4!" placeholder="San Francisco" />
                    </label>
                    <label class="block">
                        <span class="mb-1.5 flex items-center gap-1 text-xs font-medium text-muted-foreground">
                            Postal code
                        </span>
                        <input required="" class="input px-4!" placeholder="94103" />
                    </label>
                </div>

            </section>

            <!-- Payment Method -->
            <section x-data="{ activeTab: 'card' }" class="rounded-2xl border border-border bg-card/30 p-4 md:p-6 backdrop-blur">
                <div class="mb-5 flex items-center gap-3">
                    <span class="flex h-7 w-7 items-center justify-center rounded-full bg-gradient-cta text-xs font-semibold text-white shadow-glow">2</span>
                    <h2 class="font-display text-lg font-semibold">Payment method</h2>
                </div>

                <!-- Payment Options -->
                <div class="grid gap-3 sm:grid-cols-3">

                    <button type="button" x-on:click="activeTab = 'card'" :class="activeTab === 'card' ? 'border-transparent bg-gradient-cta text-white shadow-glow' : 'border-border bg-card/40 text-foreground hover:bg-card'"
                        class="flex items-center justify-center gap-2 rounded-xl border px-4 py-3 text-sm transition cursor-pointer">
                        <i class="ri-bank-card-line"></i>
                        Card
                    </button>

                    <button type="button" x-on:click="activeTab = 'apple'" :class="activeTab === 'apple' ? 'border-transparent bg-gradient-cta text-white shadow-glow' : 'border-border bg-card/40 text-foreground hover:bg-card'"
                        class="flex items-center justify-center gap-2 rounded-xl border px-4 py-3 text-sm transition cursor-pointer">
                        <i class="ri-apple-line"></i>
                        Apple Pay
                    </button>

                    <button type="button" x-on:click="activeTab = 'paypal'" :class="activeTab === 'paypal' ? 'border-transparent bg-gradient-cta text-white shadow-glow' : 'border-border bg-card/40 text-foreground hover:bg-card'"
                        class="flex items-center justify-center gap-2 rounded-xl border px-4 py-3 text-sm transition cursor-pointer">
                        <i class="ri-paypal-line"></i>
                        PayPal
                    </button>

                </div>

                <!-- Tab Content -->
                <div class="mt-5">

                    <!-- Card Payment -->
                    <div x-show="activeTab === 'card'" x-cloak class="mt-5 grid gap-4 sm:grid-cols-2">

                        <div class="sm:col-span-2">
                            <label class="block"
                                ><span class="mb-1.5 flex items-center gap-1 text-xs font-medium text-muted-foreground"
                                    >Card number</span>
                                <div class="relative">
                                    <input type="text" class="input px-4!" placeholder="E.g. 1234 5678 9012 3456" />

                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        width="24"
                                        height="24"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        class="lucide lucide-credit-card absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted-foreground"
                                        aria-hidden="true"
                                    >
                                        <rect width="20" height="14" x="2" y="5" rx="2"></rect>
                                        <line x1="2" x2="22" y1="10" y2="10"></line>
                                    </svg>
                                </div>
                            </label>
                        </div>

                        <label class="block">
                            <span class="mb-1.5 flex items-center gap-1 text-xs font-medium text-muted-foreground">Expiry</span>
                            <input type="text" placeholder="MM / YY" class="input px-4!" />
                        </label>

                        <label class="block"
                            ><span class="mb-1.5 flex items-center gap-1 text-xs font-medium text-muted-foreground"
                                >CVC</span
                            ><input type="text" placeholder="123" class="input px-4!"
                        />
                        </label>
                        <div class="sm:col-span-2">
                            <label class="block">
                                <span class="mb-1.5 flex items-center gap-1 text-xs font-medium text-muted-foreground">Name on card</span>
                                <input type="text" placeholder="Jane Doe" class="input px-4!"/>
                            </label>
                        </div>
                    </div>

                    <!-- Apple Pay Payment -->
                    <div x-show="activeTab === 'apple'" x-cloak class="mt-5 grid gap-4 sm:grid-cols-2">

                        <div class="sm:col-span-2">
                            <label class="block"
                                ><span class="mb-1.5 flex items-center gap-1 text-xs font-medium text-muted-foreground"
                                    >Apple Pay number</span>
                                <div class="relative">
                                    <input type="text" class="input px-4!" placeholder="E.g. 1234 5678 9012 3456" />

                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        width="24"
                                        height="24"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        class="lucide lucide-credit-card absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted-foreground"
                                        aria-hidden="true"
                                    >
                                        <rect width="20" height="14" x="2" y="5" rx="2"></rect>
                                        <line x1="2" x2="22" y1="10" y2="10"></line>
                                    </svg>
                                </div>
                            </label>
                        </div>

                        <label class="block">
                            <span class="mb-1.5 flex items-center gap-1 text-xs font-medium text-muted-foreground">Expiry</span>
                            <input type="text" placeholder="MM / YY" class="input px-4!" />
                        </label>

                        <label class="block"
                            ><span class="mb-1.5 flex items-center gap-1 text-xs font-medium text-muted-foreground"
                                >CVC</span
                            ><input type="text" placeholder="123" class="input px-4!"
                        />
                        </label>
                        <div class="sm:col-span-2">
                            <label class="block">
                                <span class="mb-1.5 flex items-center gap-1 text-xs font-medium text-muted-foreground">Name on card</span>
                                <input type="text" placeholder="Jane Doe" class="input px-4!"/>
                            </label>
                        </div>
                    </div>

                    <!-- PayPal Payment -->
                    <div x-show="activeTab === 'paypal'" x-cloak class="mt-5 grid gap-4 sm:grid-cols-2">

                        <div class="sm:col-span-2">
                            <label class="block">
                                <span class="mb-1.5 flex items-center gap-1 text-xs font-medium text-muted-foreground">
                                    PayPal number
                                </span>

                                <div class="relative">
                                    <input type="text" class="input px-4!" placeholder="E.g. 1234 5678 9012 3456" />

                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        width="24"
                                        height="24"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        class="lucide lucide-credit-card absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted-foreground"
                                        aria-hidden="true"
                                    >
                                        <rect width="20" height="14" x="2" y="5" rx="2"></rect>
                                        <line x1="2" x2="22" y1="10" y2="10"></line>
                                    </svg>
                                </div>
                            </label>
                        </div>

                        <label class="block">
                            <span class="mb-1.5 flex items-center gap-1 text-xs font-medium text-muted-foreground">Expiry</span>
                            <input type="text" placeholder="MM / YY" class="input px-4!" />
                        </label>

                        <label class="block"
                            ><span class="mb-1.5 flex items-center gap-1 text-xs font-medium text-muted-foreground"
                                >CVC</span
                            ><input type="text" placeholder="123" class="input px-4!"
                        />
                        </label>
                        <div class="sm:col-span-2">
                            <label class="block">
                                <span class="mb-1.5 flex items-center gap-1 text-xs font-medium text-muted-foreground">Name on card</span>
                                <input type="text" placeholder="Jane Doe" class="input px-4!"/>
                            </label>
                        </div>
                    </div>

                </div>

                
            </section>

            <button type="submit"
                class="group relative w-full overflow-hidden rounded-md shadow-md shadow-shadow-glow bg-gradient-cta px-6 py-3 text-base font-medium text-white shadow-glow transition hover:opacity-95 disabled:opacity-70 cursor-pointer">
                <i class="ri-secure-payment-line"></i> Pay $311.04
            </button>
        </form>

        <aside class="space-y-6">
            <div class="rounded-2xl border border-border bg-card/50 p-4 md:p-6 backdrop-blur">
                <h3 class="font-display text-lg font-semibold">Order summary</h3>

                <!-- Order Scripts -->
                <div class="mt-5 space-y-4">

                    <!-- Script Item -->
                    <div class="flex gap-4">
                        <div class="h-18 w-20 shrink-0 rounded-md bg-gradient-cta shadow-md">
                            <img src="{{ asset('assets/images/banner1.avif') }}" alt="img" class="w-full h-full object-cover rounded-md">
                        </div>

                        <div class="flex-1">
                            <div class="flex items-center justify-between gap-2">
                                <div>
                                    <p class="text-sm font-medium line-clamp-1">Lorem ipsum dolor sit amet consectetur adipisicing elit. Quisquam, quod.</p>
                                    <p class="text-xs text-muted-foreground">eCommerce  </p>
                                </div>
                            </div>
                            <div class="mt-2 flex items-center justify-between">
                                <p class="text-sm font-medium">$720.00</p>
                                <button type="button" class="text-foreground hover:text-red-500 cursor-pointer">
                                    <i class="ri-delete-bin-line text-lg"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                </div>

                
                <!-- Sum Section -->
                <div class="mt-6 space-y-2 border-t border-border pt-5 text-sm">
                    <div class="flex items-center justify-between">
                        <dt class="text-muted-foreground">Subtotal</dt>
                        <dd class="">$288.00</dd>
                    </div>
                    <div class="flex items-center justify-between">
                        <dt class="text-muted-foreground">Tax (8%)</dt>
                        <dd class="">$23.04</dd>
                    </div>
                    <div class="mt-3 flex items-center justify-between border-t border-border pt-3">
                        <dt class="font-display text-base font-semibold">Total</dt>
                        <dd class="font-display text-xl font-semibold text-gradient">$311.04</dd>
                    </div>
                </div>

            </div>
            <div class="rounded-2xl border border-border bg-card/30 p-5 text-xs text-muted-foreground">
                <div class="flex items-start gap-3">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="24"
                        height="24"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        class="lucide lucide-shield-check mt-0.5 h-4 w-4 shrink-0"
                        aria-hidden="true"
                    >
                        <path
                            d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"
                        ></path>
                        <path d="m9 12 2 2 4-4"></path>
                    </svg>
                    <p>
                        30-day money-back guarantee. Cancel anytime from your account settings. Powered by
                        industry-standard 256-bit TLS encryption.
                    </p>
                </div>
            </div>
        </aside>
    </div>
</section>

@endsection