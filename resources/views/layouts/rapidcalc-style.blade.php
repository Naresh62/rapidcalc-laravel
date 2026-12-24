@if(file_exists(public_path('build/rapidcalc/manifest.json')))
  @vite('public/assets/css/rapidcalc.css', 'build/rapidcalc')
@else
  <link rel="stylesheet" href="{{ asset('assets/css/rapidcalc.css') }}?v=calculatorgrove-142">
@endif

<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-shared.css') }}?v={{ filemtime(public_path('assets/css/rapidcalc-shared.css')) }}">
