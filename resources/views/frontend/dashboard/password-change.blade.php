@extends('frontend.layouts.app')
@section('content')

<section class="mx-auto max-w-7xl md:px-6 px-3 pb-6 pt-4">

    <!-- header -->
    @include('frontend.dashboard.inc.header')

    <div class="grid grid-cols-1 lg:grid-cols-[310px_1fr] gap-8">
        
        <!-- Sidebar -->
        @include('frontend.dashboard.inc.sidebar')

        <!-- Content -->
        <div class="bg-card/30 shadow rounded-md border border-border p-3 md:p-6 max-w-lg">
            <div class="mb-3">
                <h2 class="font-display text-lg font-semibold tracking-wide">Change Your Password</h2>
                <p class="text-sm text-muted-foreground">Manage your profile information and settings.</p>
            </div>

            <form action="" class="space-y-5 pt-5">

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm pl-1 mb-1 font-medium text-muted-foreground"><i class="ri-lock-password-line"></i> Current Password</label>
                            <input type="password" class="input px-3.5! py-2.5!">
                        </div>
                        <div>
                            <label class="block text-sm pl-1 mb-1 font-medium text-muted-foreground"><i class="ri-lock-password-line"></i> New Password</label>
                            <input type="password" class="input px-3.5! py-2.5!">
                        </div>
                        <div>
                            <label class="block text-sm pl-1 mb-1 font-medium text-muted-foreground"><i class="ri-lock-password-line"></i> Confirm Password</label>
                            <input type="password" class="input px-3.5! py-2.5!">
                        </div>
                    </div>

                <div class="pt-5 text-right">
                    <button type="submit" class="inline-flex items-center rounded-md bg-gradient-cta px-4.5 py-2.5 text-[15px] font-medium text-primary-foreground hover:opacity-90 cursor-pointer justify-center w-full lg:w-fit">Save Changes &nbsp; <i class="ri-send-ins-fill"></i></button>
                </div>

            </form>
        </div>
    </div>

</section>

@endsection


