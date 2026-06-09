<div class="custom-scrollbar pb-3 md:pb-0 flex flex-row lg:flex-col gap-3 overflow-x-auto lg:overflow-x-visible whitespace-nowrap">

    <a href="{{ route('profile.index') }}"
        class="flex items-center gap-2.5 px-2.5 py-1.5 text-sm md:text-base md:gap-3 md:px-3.5 md:py-2 shadow rounded-md border border-border tracking-wide  transition-all {{ request()->routeIs('profile.index') ? 'bg-gradient-cta text-white' : 'bg-card/30 hover:text-primary' }}">
        <i class="ri-shield-user-line text-lg"></i> My Profile
    </a>

    <a href="{{ route('order_list.index') }}"
        class="flex items-center gap-2.5 px-2.5 py-1.5 text-sm md:text-base md:gap-3 md:px-3.5 md:py-2 shadow rounded-md border border-border tracking-wide  transition-all {{ request()->routeIs('order_list.index') ? 'bg-gradient-cta text-white' : 'bg-card/30 hover:text-primary' }}">
        <i class="ri-shopping-cart-2-line text-lg"></i> My Orders
    </a>

    <a href="{{ route('licenses.index') }}"
        class="flex items-center gap-2.5 px-2.5 py-1.5 text-sm md:text-base md:gap-3 md:px-3.5 md:py-2 shadow rounded-md border border-border tracking-wide  transition-all {{ request()->routeIs('licenses.index') ? 'bg-gradient-cta text-white' : 'bg-card/30 hover:text-primary' }}">
        <i class="ri-shield-keyhole-line text-lg"></i> Licenses
    </a>

    <a href="{{ route('password_change.index') }}"
        class="flex items-center gap-2.5 px-2.5 py-1.5 text-sm md:text-base md:gap-3 md:px-3.5 md:py-2 shadow rounded-md border border-border tracking-wide  transition-all {{ request()->routeIs('password_change.index') ? 'bg-gradient-cta text-white' : 'bg-card/30 hover:text-primary' }} ">
        <i class="ri-lock-password-line text-lg"></i> Password Change
    </a>

</div>
