<!doctype html>
<html lang="en">
<head>
 <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
 <meta name="robots" content="noindex,nofollow"><meta name="theme-color" content="#5b3fe5">
 <title>RapidCalc Administration</title>
 <link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-admin.css') }}?v={{ filemtime(public_path('assets/css/rapidcalc-admin.css')) }}">
 <script defer src="{{ asset('assets/js/rapidcalc-admin.js') }}?v={{ filemtime(public_path('assets/js/rapidcalc-admin.js')) }}"></script>
<!-- RapidCalc experience V5 -->
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-experience.css') }}?v={{ filemtime(public_path('assets/css/rapidcalc-experience.css')) }}">
<script defer src="{{ asset('assets/js/rapidcalc-experience.js') }}?v={{ filemtime(public_path('assets/js/rapidcalc-experience.js')) }}"></script>
<!-- /RapidCalc experience V5 -->
</head>
<?php $isAdmin = auth()->check() && (bool) auth()->user()->getRawOriginal('is_rapidcalc_admin'); ?>
<body class="{{ $isAdmin ? 'admin-authenticated' : 'admin-guest' }}">
<a class="skip-link" href="#admin-content">Skip to content</a>
@if($isAdmin)
<aside class="sidebar" aria-label="Administration navigation">
 <a class="brand" href="{{ route('rapidcalc.admin.index') }}"><span class="brand-mark" aria-hidden="true">÷</span><span>Rapid<span class="purple">Calc</span><small>ADMIN WORKSPACE</small></span></a>
 <p class="nav-label">WORKSPACE</p>
 <nav class="side-nav">
  <a class="{{ request()->routeIs('rapidcalc.admin.index') ? 'active' : '' }}" href="{{ route('rapidcalc.admin.index') }}" @if(request()->routeIs('rapidcalc.admin.index')) aria-current="page" @endif><span aria-hidden="true">▦</span> Calculator library</a>
  <a class="{{ request()->routeIs('rapidcalc.admin.create') ? 'active' : '' }}" href="{{ route('rapidcalc.admin.create') }}"><span aria-hidden="true">＋</span> Add calculator</a>
  <a class="{{ request()->routeIs('rapidcalc.admin.guides.*') ? 'active' : '' }}" href="{{ route('rapidcalc.admin.guides.index') }}"><span aria-hidden="true">¶</span> Guides & tutorials</a>
  <a href="{{ route('rapidcalc.home') }}" target="_blank" rel="noopener"><span aria-hidden="true">↗</span> Public website</a>
 </nav>
 <div class="sidebar-note"><span class="live-dot"></span> Shared calculator system<p>Manage content, SEO and approved engines in one place.</p></div>
</aside>
<div class="main-shell">
 <header class="topbar"><span class="workspace-name">RapidCalc <span>/ Administration</span></span><div class="account"><span class="account-email">{{ auth()->user()->email }}</span><form method="post" action="{{ route('rapidcalc.admin.logout') }}">@csrf<button class="button button-small" type="submit">Sign out</button></form></div></header>
@else
<div class="guest-brand"><a class="brand" href="{{ route('rapidcalc.home') }}"><span class="brand-mark" aria-hidden="true">÷</span><span>Rapid<span class="purple">Calc</span></span></a></div>
<div class="main-shell">
@endif
<main id="admin-content" class="content">
@if(session('status'))<div class="alert success" role="status"><strong>Saved successfully</strong><p>{{ session('status') }}</p></div>@endif
@if($errors->any())<div class="alert error" role="alert"><strong>Please check the following</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
@yield('content')
</main>
<footer class="admin-footer">RapidCalc administration <span>Content and calculator management</span></footer>
</div>
</body></html>
