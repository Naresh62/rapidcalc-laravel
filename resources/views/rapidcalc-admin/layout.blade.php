<!doctype html>
<html lang="en">
<head>
 <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
 <meta name="robots" content="noindex,nofollow"><meta name="theme-color" content="#0e5745">
 <title>CalculatorGrove Administration</title>
 <link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-admin.css') }}?v={{ filemtime(public_path('assets/css/rapidcalc-admin.css')) }}">
 <script defer src="{{ asset('assets/js/rapidcalc-admin.js') }}?v={{ filemtime(public_path('assets/js/rapidcalc-admin.js')) }}"></script>
<!-- RapidCalc experience V5 -->
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-experience.css') }}?v={{ filemtime(public_path('assets/css/rapidcalc-experience.css')) }}">
<script defer src="{{ asset('assets/js/rapidcalc-experience.js') }}?v={{ filemtime(public_path('assets/js/rapidcalc-experience.js')) }}"></script>
<!-- /RapidCalc experience V5 -->
<!-- RapidCalc Admin Bulk V15.8 -->
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-admin-library.css') }}?v=calculatorgrove-142">
<script defer src="{{ asset('assets/js/rapidcalc-admin-library.js') }}?v=158"></script>
<!-- /RapidCalc Admin Bulk V15.8 -->
<!-- RapidCalc Admin Mobile V15.9 -->
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-admin-mobile.css') }}?v=calculatorgrove-142">
<script defer src="{{ asset('assets/js/rapidcalc-admin-mobile.js') }}?v=159"></script>
<!-- /RapidCalc Admin Mobile V15.9 -->
<!-- RapidCalc Admin Ads V16.2 -->
<script defer src="{{ asset('assets/js/rapidcalc-admin-ads.js') }}?v=162"></script>
<!-- RapidCalc Admin Style V16.3 -->
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-admin-style.css') }}?v=calculatorgrove-142">
<script defer src="{{ asset('assets/js/rapidcalc-admin-style.js') }}?v=166"></script>
<!-- /RapidCalc Admin Style V16.3 -->
<!-- RapidCalc Support V174 -->
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-support.css') }}?v=calculatorgrove-142">
{{-- CalculatorGrove color theme V142 --}}
<link rel="stylesheet" href="{{ asset('assets/css/calculatorgrove-theme-v142.css') }}?v={{ filemtime(public_path('assets/css/calculatorgrove-theme-v142.css')) }}">
{{-- CalculatorGrove brand assets V143 --}}
  <link rel="icon" href="{{ asset('favicon.ico') }}?v=cg143" sizes="16x16 32x32 48x48">
  <link rel="icon" type="image/svg+xml" href="{{ asset('assets/brand/calculatorgrove-favicon.svg') }}" sizes="any">
  <link rel="apple-touch-icon" href="{{ asset('assets/brand/calculatorgrove-apple-touch-icon.png') }}" sizes="180x180">
<link rel="stylesheet" href="{{ asset('assets/css/calculatorgrove-team-v154.css') }}?v=154">
</head>
<?php $isAdmin = \App\Support\CalculatorGroveAccess::role(auth()->user()) !== null; ?>
<body class="{{ $isAdmin ? 'admin-authenticated' : 'admin-guest' }}">
<a class="skip-link" href="#admin-content">Skip to content</a>
@if($isAdmin)
<aside class="sidebar" aria-label="Administration navigation">
 <a class="brand" href="{{ route('rapidcalc.admin.index') }}"><span><img src="{{ asset('assets/brand/calculatorgrove-logo.svg') }}" alt="CalculatorGrove" width="235" height="40" decoding="async" style="display:block;width:175px;max-width:100%;height:auto"><small>ADMIN WORKSPACE</small></span></a>
 <p class="nav-label">WORKSPACE</p>
 <nav class="side-nav">
 @php $rcCan=fn($ability)=>\App\Support\CalculatorGroveAccess::allows(auth()->user(),$ability); @endphp
 @if(!(bool)auth()->user()->getRawOriginal('admin_must_change_password'))
 @if($rcCan('calculators'))
 <a href="{{ route('rapidcalc.admin.index') }}" @if(request()->routeIs('rapidcalc.admin.index')) aria-current="page" @endif>Calculator library</a>
 <a href="{{ route('rapidcalc.admin.create') }}" @if(request()->routeIs('rapidcalc.admin.create')) aria-current="page" @endif>Add calculator</a>
 @endif
 @if($rcCan('blog'))<a href="{{ route('rapidcalc.admin.blog.index') }}" @if(request()->routeIs('rapidcalc.admin.blog.*')) aria-current="page" @endif>Blog articles</a>@endif
 @if($rcCan('guides'))<a href="{{ route('rapidcalc.admin.guides.index') }}" @if(request()->routeIs('rapidcalc.admin.guides.*')) aria-current="page" @endif>Guides & tutorials</a>@endif
 @if($rcCan('ads'))
 <a href="{{ route('rapidcalc.admin.ads.index') }}">Ads & placements</a>
 <a href="{{ route('rapidcalc.admin.ads.partnerships.index') }}" @if(request()->routeIs('rapidcalc.admin.ads.partnerships.*')) aria-current="page" @endif>Brand partnerships</a>
 @endif
 @if($rcCan('support'))<a href="{{ route('rapidcalc.support.index') }}">Contact & bug reports</a>@endif
 @if($rcCan('users'))<a href="{{ route('rapidcalc.admin.users.index') }}" @if(request()->routeIs('rapidcalc.admin.users.*')) aria-current="page" @endif>Users & roles</a>@endif
 @if($rcCan('activity'))<a href="{{ route('rapidcalc.admin.activity') }}">Activity log</a>@endif
 @endif
 @unless(\App\Support\CalculatorGroveImpersonation::active(request()))
 <a href="{{ route('rapidcalc.admin.account') }}">My account</a>
 @endunless
 <a href="{{ route('rapidcalc.home') }}" target="_blank" rel="noopener">Public website ↗</a>
 </nav>
 <div class="sidebar-note"><span class="live-dot"></span> Shared calculator system<p>Manage content, SEO and approved engines in one place.</p></div>
</aside>
<div class="main-shell">
 <header class="topbar"><span class="workspace-name">CalculatorGrove <span>/ Administration</span></span><div class="account"><span class="account-email">{{ auth()->user()->email }} · {{ \App\Support\CalculatorGroveAccess::ROLES[\App\Support\CalculatorGroveAccess::role(auth()->user())] }}</span><form method="post" action="{{ route('rapidcalc.admin.logout') }}">@csrf<button class="button button-small" type="submit">Sign out</button></form></div></header>
@else
<div class="guest-brand"><a class="brand" href="{{ route('rapidcalc.home') }}"><img src="{{ asset('assets/brand/calculatorgrove-logo.svg') }}" alt="CalculatorGrove" width="235" height="40" decoding="async" style="display:block;width:175px;max-width:100%;height:auto"></a></div>
<div class="main-shell">
@endif
<main id="admin-content" class="content">
@if($isAdmin && \App\Support\CalculatorGroveImpersonation::active(request()))
<div class="cg-switch-banner" role="status">
    <div><strong>Owner session · Logged in as {{ auth()->user()->name }}</strong>
    <p>Using this team member’s permissions. Changes are attributed to the owner. Session lasts up to 30 minutes.</p></div>
    <form method="post" action="{{ route('rapidcalc.admin.impersonation.stop') }}">
        @csrf
        <button class="button primary" type="submit">Return to Owner</button>
    </form>
</div>
@endif
@if(session('status'))<div class="alert success" role="status"><strong>Saved successfully</strong><p>{{ session('status') }}</p></div>@endif
@if($errors->any())<div class="alert error" role="alert"><strong>Please check the following</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
@yield('content')
</main>
<footer class="admin-footer">CalculatorGrove administration <span>Content and calculator management</span></footer>
</div>
<!-- RapidCalc Engine Search V168 -->
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-engine-search.css') }}?v=calculatorgrove-142">
<script src="{{ asset('assets/js/rapidcalc-engine-search.js') }}?v=168" defer></script>
</body></html>
