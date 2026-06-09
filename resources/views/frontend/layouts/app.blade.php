<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth antialiased dark">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>{{ $title ?? config('app.name', 'Laravel') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @include('frontend.partials.header')


  </head>
  <body class="relative min-h-screen bg-background bg-app-glow text-foreground scrollbar-hide">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-[0.04]" style="background-image: linear-gradient(to right, white 1px, transparent 1px), linear-gradient(white 1px, transparent 1px); background-size: 60px 60px;"></div>

    @unless (isset($title) && $title == 'Forgot Password')
    @include('frontend.layouts.top-navbar')
    @endunless

    <div class="pb-16 pt-1 md:pb-0 md:pt-16 ">
      @yield('content')
    </div>

    @include('frontend.partials.footer')

    @stack('scripts')
    
  </body>
</html>