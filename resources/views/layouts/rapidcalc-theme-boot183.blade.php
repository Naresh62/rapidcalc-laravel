{{-- Keep this tiny bootstrap synchronous so saved/system theme is set before paint. --}}
@if(config('rapidcalc_pagecss183.inline_theme', true))
<script data-rc-source="assets/js/preferences/bootstrap.js">
/* RapidCalc theme boot V183: same behavior as preferences/bootstrap.js V14. */
(function(){try{var prefs;try{prefs=JSON.parse(localStorage.getItem('rapidcalc.preferences.v1'));}catch(e){prefs=null;}var choice=prefs&&['system','light','dark'].indexOf(prefs.theme)!==-1?prefs.theme:'system';var dark=choice==='dark'||(choice==='system'&&window.matchMedia('(prefers-color-scheme: dark)').matches);var root=document.documentElement;root.dataset.rcTheme=dark?'dark':'light';root.dataset.rcThemeChoice=choice;root.style.colorScheme=dark?'dark':'light';}catch(e){document.documentElement.dataset.rcTheme='light';}})();
</script>
@else
<script src="{{ asset('assets/js/preferences/bootstrap.js') }}?v=14"></script>
@endif
