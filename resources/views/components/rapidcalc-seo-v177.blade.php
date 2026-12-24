{{-- Output metadata only; indexability is still controlled by rapidcalc_admin.indexable. --}}
<?php
$rcSeoTitle177 = $seoTitle ?? 'Free Online Calculators for Everyday Decisions | RapidCalc';
$rcSeoDescription177 = $seoDescription ?? 'Free easy-to-use calculators for math, finance and everyday decisions. Accurate formulas and step-by-step examples.';
$rcSeoUrl177 = $canonicalUrl ?? $calculator['public_url'] ?? url(request()->path());
?>
<meta property="og:type" content="website">
<meta property="og:site_name" content="RapidCalc">
<meta property="og:title" content="{{ $rcSeoTitle177 }}">
<meta property="og:description" content="{{ $rcSeoDescription177 }}">
<meta property="og:url" content="{{ $rcSeoUrl177 }}">
<meta name="twitter:card" content="summary">
<meta name="twitter:title" content="{{ $rcSeoTitle177 }}">
<meta name="twitter:description" content="{{ $rcSeoDescription177 }}">
