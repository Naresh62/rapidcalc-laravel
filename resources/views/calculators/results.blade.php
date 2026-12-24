{{-- RapidCalc compact result disclosures V187 --}}
@once
@push('structured-data')
<link rel="stylesheet" href="{{ asset('assets/css/rapidcalc-result-summary187.css') }}?v={{ filemtime(public_path('assets/css/rapidcalc-result-summary187.css')) }}">
<script type="module" src="{{ asset('assets/js/rapidcalc-result-summary187.js') }}?v={{ filemtime(public_path('assets/js/rapidcalc-result-summary187.js')) }}"></script>
@endpush
@endonce
<section class="result-panel" aria-label="Calculation results" aria-live="polite" aria-atomic="true">
 <span class="result-eyebrow">CALCULATION RESULT</span>
 <div class="result-primary"><span>{{ strtoupper($definition['result_label']) }}</span><strong id="calc-result">—</strong></div>
 <p id="calc-status">Enter values to calculate.</p>
 <div class="result-breakdown" id="calc-breakdown"></div>
 <p class="result-error" id="calc-error" role="alert" hidden></p>
</section>
