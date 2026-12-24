@extends('layouts.rapidcalc')
@php($canonicalUrl = url(request()->path()))
@push('structured-data')
<link rel="stylesheet" href="{{ asset('assets/css/calculatorgrove-info-v163.css') }}?v=163">
@endpush
@section('content')
<div class="shell cg-info">
    <nav class="cg-info-path" aria-label="Breadcrumb"><a href="{{ route('rapidcalc.home') }}">Home</a><span aria-hidden="true">/</span><span>@yield('info-title')</span></nav>
    <div class="cg-info-layout">
        <article class="cg-info-article">
            <header class="cg-info-head">
                <h1>@yield('info-title')</h1>
                <p>@yield('info-summary')</p>
                <details class="cg-info-mobile-toc">
                    <summary>On this page</summary>
                    <nav aria-label="Article sections">@yield('info-toc')</nav>
                </details>
            </header>
            <div class="cg-info-content">@yield('info-body')</div>
        </article>
        <aside class="cg-info-side">
            <nav aria-label="Website information">
                <h2>Website information</h2>
                @foreach(['cg.info.about'=>'About us','cg.info.privacy'=>'Privacy policy','cg.info.disclaimer'=>'Disclaimer','cg.info.editorial'=>'Editorial policy','cg.info.terms'=>'Terms of use','rapidcalc.support.contact'=>'Contact us'] as $route=>$label)
                    <a href="{{ route($route) }}" @if(request()->routeIs($route)) aria-current="page" @endif>{{ $label }}</a>
                @endforeach
            </nav>
            <nav class="cg-info-toc" aria-label="Article sections">
                <h2>On this page</h2>
                @yield('info-toc')
            </nav>
        </aside>
    </div>
</div>
@endsection
