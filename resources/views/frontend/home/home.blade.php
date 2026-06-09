@extends('frontend.layouts.app')
@section('content')

<!-- Hero Section -->
@include('frontend.home.inc.hero-section')

<!-- languange Section -->
@include('frontend.home.inc.language-section')

<!-- Bestsellers Section -->
@include('frontend.home.inc.bestsellers-section')

<!-- Featured Scripts Section -->
@include('frontend.home.inc.featured-scripts-section')

<!-- testimonials Section -->
@include('frontend.home.inc.testimonials-section')

<!-- trasted by section -->
@include('frontend.home.inc.trusted-by-section')


<!-- footer area -->
@include('frontend.home.inc.footer-section')



@endsection