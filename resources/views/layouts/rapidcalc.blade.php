<!doctype html>
<html lang="en">
<head>
<!-- RapidCalc preferences boot V14 -->
<script src="{{ asset('assets/js/preferences/bootstrap.js') }}?v=14"></script>
<!-- /RapidCalc preferences boot V14 -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#4f46e5">
  <title>{{ $seoTitle ?? 'Free Online Calculators for Everyday Decisions | RapidCalc' }}</title>
  <meta name="description" content="{{ $seoDescription ?? 'Free easy-to-use calculators for math, finance and everyday decisions. Accurate formulas and step-by-step examples.' }}">
  <link rel="canonical" href="{{ $canonicalUrl ?? $calculator['public_url'] ?? url(request()->path()) }}">
  <link rel="icon" href="{{ asset('assets/brand/favicon.ico') }}" sizes="any">
  <link rel="apple-touch-icon" href="{{ asset('assets/brand/rapidcalc-icon.png') }}">
  @include('layouts.rapidcalc-style')
  {{-- This is private staging until production migration; do not index it. --}}
  <meta name="robots" content="{{ config('rapidcalc_admin.indexable') && !request()->is('admin*') ? 'index,follow' : 'noindex,nofollow' }}">
  @stack('structured-data')
<!-- RapidCalc experience V5 -->
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-experience.css') }}?v={{ filemtime(public_path('assets/css/rapidcalc-experience.css')) }}">
<script defer src="{{ asset('assets/js/rapidcalc-experience.js') }}?v={{ filemtime(public_path('assets/js/rapidcalc-experience.js')) }}"></script>
<!-- /RapidCalc experience V5 -->
<!-- RapidCalc existing calculators V6 -->
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-existing-v6.css') }}?v={{ filemtime(public_path('assets/css/rapidcalc-existing-v6.css')) }}">
<!-- /RapidCalc existing calculators V6 -->
<!-- RapidCalc compact forms V6.1 -->
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-compact.css') }}?v={{ filemtime(public_path('assets/css/rapidcalc-compact.css')) }}">
<!-- /RapidCalc compact forms V6.1 -->
<!-- RapidCalc Age V7 -->
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-age.css') }}?v={{ filemtime(public_path('assets/css/rapidcalc-age.css')) }}">
<!-- /RapidCalc Age V7 -->
<!-- RapidCalc headings V7.1 -->
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-headings.css') }}?v={{ filemtime(public_path('assets/css/rapidcalc-headings.css')) }}">
<!-- /RapidCalc headings V7.1 -->
<!-- RapidCalc Date Difference V8 -->
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-date-difference.css') }}?v={{ filemtime(public_path('assets/css/rapidcalc-date-difference.css')) }}">
<!-- /RapidCalc Date Difference V8 -->
<!-- RapidCalc Volume Visual V9 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'volume')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-volume-visual.css') }}?v={{ filemtime(public_path('assets/css/rapidcalc-volume-visual.css')) }}">
<script type="module" src="{{ asset('assets/js/visuals/volume-visual.js') }}?v={{ filemtime(public_path('assets/js/visuals/volume-visual.js')) }}"></script>
@endif
<!-- /RapidCalc Volume Visual V9 -->
<!-- RapidCalc Area V10 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'area')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-area.css') }}?v={{ filemtime(public_path('assets/css/rapidcalc-area.css')) }}">
<script type="module" src="{{ asset('assets/js/visuals/area-visual.js') }}?v={{ filemtime(public_path('assets/js/visuals/area-visual.js')) }}"></script>
@endif
<!-- /RapidCalc Area V10 -->
<!-- RapidCalc Perimeter V11 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'perimeter')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-perimeter.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-perimeter.css')) ? filemtime(public_path('assets/css/rapidcalc-perimeter.css')) : '11') }}">
<script type="module" src="{{ asset('assets/js/visuals/perimeter-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/perimeter-visual.js')) ? filemtime(public_path('assets/js/visuals/perimeter-visual.js')) : '11') }}"></script>
@endif
<!-- /RapidCalc Perimeter V11 -->
<!-- RapidCalc Pythagorean V12 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'pythagorean')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-pythagorean.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-pythagorean.css')) ? filemtime(public_path('assets/css/rapidcalc-pythagorean.css')) : '12') }}">
<script type="module" src="{{ asset('assets/js/visuals/pythagorean-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/pythagorean-visual.js')) ? filemtime(public_path('assets/js/visuals/pythagorean-visual.js')) : '12') }}"></script>
@endif
<!-- /RapidCalc Pythagorean V12 -->
<!-- RapidCalc Compound V13 -->
@if(isset($calculator) && ($calculator['engine'] ?? null) === 'compound')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-compound.css') }}?v={{ (is_file(public_path('assets/css/rapidcalc-compound.css')) ? filemtime(public_path('assets/css/rapidcalc-compound.css')) : '13') }}">
<script type="module" src="{{ asset('assets/js/visuals/compound-visual.js') }}?v={{ (is_file(public_path('assets/js/visuals/compound-visual.js')) ? filemtime(public_path('assets/js/visuals/compound-visual.js')) : '13') }}"></script>
@endif
<!-- /RapidCalc Compound V13 -->
<!-- RapidCalc preferences assets V14 -->
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-preferences.css') }}?v={{ is_file(public_path('assets/css/rapidcalc-preferences.css')) ? filemtime(public_path('assets/css/rapidcalc-preferences.css')) : '14' }}">
<script type="module" src="{{ asset('assets/js/preferences/preferences.js') }}?v=14"></script>
<!-- /RapidCalc preferences assets V14 -->
<!-- RapidCalc mobile menu V14.1 -->
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-mobile-menu.css') }}?v=141">
<script type="module" src="{{ asset('assets/js/preferences/mobile-menu.js') }}?v=141"></script>
<!-- /RapidCalc mobile menu V14.1 -->
</head>
<body>
  <header class="site-header">
    <div class="shell header-inner">
      <a href="{{ route('rapidcalc.home') }}" class="brand" aria-label="RapidCalc homepage">
        <img src="{{ asset('assets/brand/rapidcalc-logo.png') }}" alt="RapidCalc" width="175" height="58">
      </a>
      <nav aria-label="Main navigation" class="navigation">
        <a href="{{ route('rapidcalc.home') }}">Home</a>
        <a href="{{ route('rapidcalc.home') }}#calculators">All calculators</a>
        <a href="{{ route('rapidcalc.guides.index') }}">Guides</a>
      </nav>
      <!-- RapidCalc preferences controls V14 -->
      @include('layouts.rapidcalc-preferences')
      <!-- /RapidCalc preferences controls V14 -->
    </div>
  </header>
  <main>@yield('content')</main>
  <footer class="site-footer"><div class="shell footer-inner"><span>© {{ date('Y') }} RapidCalc</span><span>{{ config('rapidcalc_admin.indexable') ? 'Free online calculators' : 'Staging preview' }}</span></div></footer>
</body>
</html>
