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
                <h2 class="font-display text-lg font-semibold tracking-wide">Licenses</h2>
                <p class="text-sm text-muted-foreground">Manage your license information and settings.</p>
            </div>

            <div class="overflow-x-auto">
                <table class="table w-full text-left">
                    <thead>
                        <tr class="text-sm text-foreground border-b border-border bg-accent">
                            <th class="py-3 border-l border-r border-border pl-5 tracking-wide px-3 whitespace-nowrap">ID</th>
                            <th class="py-3 border-r border-border tracking-wide px-3 whitespace-nowrap">Product</th>
                            <th class="py-3 border-r border-border tracking-wide px-3 whitespace-nowrap">License Key</th>
                            <th class="py-3 border-r border-border tracking-wide px-3 whitespace-nowrap">Limitation</th>
                            <th class="py-3 border-r border-border pr-5 tracking-wide px-3 whitespace-nowrap">Expires On</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-b border-border">
                            <td class="py-3 pl-5 border-r border-l border-border px-3 whitespace-nowrap">1</td>
                            <td class="py-3 px-3 border-r border-border">
                                <span class="w-65 block">Free Portfolio Website Template</span>
                            </td>
                            <td class="py-3 px-3 border-r border-border whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <span class="px-2.5 py-1 bg-muted text-foreground text-[15px] border border-border rounded-md code-span">BRB-DV2B-7TLL-MJLE</span>
                                    
                                    <span class="text-[15px] copy-btn tracking-wider font-medium bg-pink/10 border border-pink text-pink hover:bg-pink hover:text-white cursor-pointer px-3 py-1 rounded-md shadow-md shadow-pink/40"><i class="ri-file-copy-line"></i> Copy</span>
                                </div>
                            </td>
                            <td class="py-3 px-3 border-r border-border whitespace-nowrap">Unlimited</td>
                            <td class="py-3 pr-5 border-r border-border px-3 whitespace-nowrap">30-6-2001</td>
                        </tr>
                        <tr class="border-b border-border">
                            <td class="py-3 pl-5 border-r border-l border-border px-3 whitespace-nowrap">2</td>
                            <td class="py-3 px-3 border-r border-border">
                                <span class="w-65 block">Free Portfolio Website Template</span>
                            </td>
                            <td class="py-3 px-3 border-r border-border whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <span class="px-2.5 py-1 bg-muted text-foreground text-[15px] border border-border rounded-md code-span">KJSDF-WERH8234-ZX</span>
                                    
                                    <span class="text-[15px] copy-btn tracking-wider font-medium bg-pink/10 border border-pink text-pink hover:bg-pink hover:text-white cursor-pointer px-3 py-1 rounded-md shadow-md shadow-pink/40"><i class="ri-file-copy-line"></i> Copy</span>
                                </div>
                            </td>
                            <td class="py-3 px-3 border-r border-border whitespace-nowrap">Unlimited</td>
                            <td class="py-3 pr-5 border-r border-border px-3 whitespace-nowrap">30-6-2001</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</section>

@endsection


@push('scripts')

<script>
    $(function() {
        $('.copy-btn').on('click', function () {

            const licenseKey = $(this).siblings('.code-span').text().trim();

            const btn = $(this);

            try {

                if(navigator.clipboard){
                    navigator.clipboard.writeText(licenseKey);
                }else{
                    const tempInput = $('<input>');
                    $('body').append(tempInput);
                    tempInput.val(licenseKey).select();
                    document.execCommand('copy');
                    tempInput.remove();
                }

                btn.html('<i class="ri-check-line"></i> Copied');

                setTimeout(function() {
                    btn.html('<i class="ri-file-copy-line"></i> Copy');
                }, 2000);
            } catch (error) {
                console.error('Failed to copy license key:', error);
                alert('Failed to copy license key. Please try again.');
            }
            

        });
    });
</script>

@endpush