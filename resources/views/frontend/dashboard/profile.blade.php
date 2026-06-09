@extends('frontend.layouts.app')
@section('content')

<section class="mx-auto max-w-7xl md:px-6 px-3 pb-6 pt-4">

    <!-- header -->
    @include('frontend.dashboard.inc.header')

    <div class="grid grid-cols-1 lg:grid-cols-[310px_1fr] gap-8">
        
        <!-- Sidebar -->
        @include('frontend.dashboard.inc.sidebar')

        <!-- Content -->
        <div class="bg-card/30 shadow rounded-md border border-border p-3 md:p-6">
            <div class="mb-3">
                <h2 class="font-display text-lg font-semibold tracking-wide">My Profile</h2>
                <p class="text-sm text-muted-foreground">Manage your profile information and settings.</p>
            </div>

            <form action="" class="space-y-5 pt-5">

                <div class="grid lg:gap-8 xl:gap-15 gap-5 md:gap-8 lg:grid-cols-[250px_1fr] xl:grid-cols-[310px_1fr]">

                    <div class="flex flex-col items-center">

                        <div class="cursor-pointer w-54 h-54 border-2 border-dashed border-border rounded-lg overflow-hidden">
                            <img src="{{ asset('assets/images/avatar.png') }}" alt="User" class="w-full h-full previewImg">
                        </div>

                        <label for="upload" class="px-4 py-2 flex items-center gap-2 w-full md:w-fit cursor-pointer tracking-wide bg-primary text-white rounded-md mt-3 hover:bg-primary/90 transition-all duration-200 justify-center">
                            <i class="ri-upload-line"></i> Upload Image
                            <input type="file" id="upload" name="upload" class="hidden">
                        </label>

                        <button type="button" class="px-4 py-2 flex items-center gap-2 w-full md:w-fit cursor-pointer tracking-wide bg-red-600/80 hover:bg-red-600 transition-all duration-200 text-white rounded-md mt-3 resetBtn justify-center">
                            <i class="ri-refresh-line"></i> Reset
                        </button>

                    </div>

                    <div class="space-y-4">
                        <div>
                            <label for="name" class="block text-sm pl-1 mb-1 font-medium text-muted-foreground">Name</label>
                            <input type="text" id="name" name="name" class="input px-3.5! py-2.5!" value="John Doe">
                        </div>

                        <div>
                            <label for="email" class="block text-sm pl-1 mb-1 font-medium text-muted-foreground">Email</label>
                            <input type="email" id="email" name="email" class="input px-3.5! py-2.5!" value="john.doe@example.com">
                        </div>

                        <div>
                            <label for="username" class="block text-sm pl-1 mb-1 font-medium text-muted-foreground">Username</label>
                            <input type="text" id="username" name="username" class="input px-3.5! py-2.5!" value="john.doe">
                        </div>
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

@push('scripts')
<script>
    $(document).on('change', '#upload', function (){
        const file = this.files[0];
        if (file) {
            $('.previewImg').attr('src', URL.createObjectURL(file));
        }
    });

    $(document).on('click', '.resetBtn', function (){
        $('.previewImg').attr('src', '{{ asset('assets/images/avatar.png') }}');
    })
</script>
@endpush
