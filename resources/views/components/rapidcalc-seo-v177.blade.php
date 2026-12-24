{{-- Output metadata only; indexability is still controlled by rapidcalc_admin.indexable. --}}
<?php
$rcSeoTitle177 = str_ireplace('RapidCalc', 'CalculatorGrove', $seoTitle ?? 'Free Online Calculators & Converters | CalculatorGrove');
$rcSeoDescription177 = str_ireplace('RapidCalc', 'CalculatorGrove', $seoDescription ?? 'Explore 500 free online calculators and converters for math, finance, health, science and everyday life. Get instant results, formulas and step-by-step examples.');
$rcSeoUrl177 = $canonicalUrl ?? $calculator['public_url'] ?? url(request()->path());
?>
<meta property="og:type" content="website">
<meta property="og:site_name" content="CalculatorGrove">
<meta property="og:title" content="{{ $rcSeoTitle177 }}">
<meta property="og:description" content="{{ $rcSeoDescription177 }}">
<meta property="og:url" content="{{ $rcSeoUrl177 }}">
<meta name="twitter:card" content="summary">
<meta name="twitter:title" content="{{ $rcSeoTitle177 }}">
<meta name="twitter:description" content="{{ $rcSeoDescription177 }}">
