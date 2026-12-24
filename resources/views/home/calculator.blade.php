<div class="hc-workspace">
<section class="hc-calculator" id="home-calculator" aria-label="Quick arithmetic calculator" tabindex="0">
 <div class="hc-head"><h2>RapidCalc Calculator</h2><button type="button" id="hc-scientific-toggle" aria-expanded="false" aria-controls="hc-scientific">Scientific mode</button></div>
 <div class="hc-screen"><div id="hc-expression">Ready to calculate</div><output id="hc-display" aria-label="Calculator result" aria-live="polite" aria-atomic="true">0</output></div>
 <div class="hc-scientific hc-keypad" id="hc-scientific" hidden>
 <?php $scientificKeys=[['sqrt','√x','Square root'],['square','x²','Square'],['sin','sin','Sine in degrees'],['cos','cos','Cosine in degrees'],['log','log','Base ten logarithm'],['ln','ln','Natural logarithm'],['pi','π','Pi'],['inv','1/x','Reciprocal'],['(','(','Open parenthesis'],[')',')','Close parenthesis'],['^','xʸ','Power'],['neg','±','Negate current expression']]; ?>
 @foreach($scientificKeys as $key)<button type="button" data-hc-key="{{ $key[0] }}" class="hc-key hc-function" aria-label="{{ $key[2] }}">{{ $key[1] }}</button>@endforeach
 </div>
 <div class="hc-keypad">
 <?php $basicKeys=[['AC','AC','Clear calculator'],['back','⌫','Delete last character'],['%','%','Percent: relative for addition and subtraction'],['/','÷','Divide'],['7','7','7'],['8','8','8'],['9','9','9'],['*','×','Multiply'],['4','4','4'],['5','5','5'],['6','6','6'],['-','−','Subtract'],['1','1','1'],['2','2','2'],['3','3','3'],['+','+','Add'],['neg','±','Negate current expression'],['0','0','0'],['.','.','Decimal point'],['=','=','Calculate result']]; ?>
 @foreach($basicKeys as $key)<button type="button" data-hc-key="{{ $key[0] }}" class="hc-key {{ $key[0]==='=' ? 'hc-equals' : (in_array($key[0],['+','-','*','/'],true) ? 'hc-operator' : (in_array($key[0],['AC','back','%','neg'],true) ? 'hc-function' : '')) }}" aria-label="{{ $key[2] }}">{{ $key[1] }}</button>@endforeach
 </div>
 <div class="hc-bottom"><span>Keyboard support · Angles in degrees</span><button type="button" id="hc-copy">Copy result</button></div>
 <p id="hc-status" role="status" aria-live="polite"></p>
 <details class="hc-help"><summary>Percent, scientific keys & precision</summary><p>Everyday percentages: 200 + 10% = 220 and 200 − 10% = 180. Multiplication and division treat a percentage as a fraction: 200 × 10% = 20. A percentage combined with further multiplication on the right keeps ordinary arithmetic rules: 200 + 10% × 2 = 200.2. Scientific function keys apply to the entire current expression. Results display up to 12 significant digits; calculations use floating-point arithmetic.</p><p>Keyboard input works while this calculator has focus. Use Enter for equals, Escape to clear, and Backspace to delete. No implicit multiplication: use 2 × (3 + 4). This tool follows the JavaScript numeric convention 0⁰ = 1.</p></details>
 <noscript><p>Enable JavaScript to use the calculator. Calculator guides and links remain available below.</p></noscript>
</section>
<div class="hc-right">
@include('components.rapidcalc-quick-finder')
<details class="hc-history"><summary>Recent calculations <span class="hc-history-count">(<span id="hc-history-count">0</span>)</span></summary><div class="hc-history-head"><h2>Recent calculations</h2><button type="button" id="hc-clear-history">Clear</button></div><ol id="hc-history"><li class="hc-history-empty">No calculations yet.</li></ol><p>History stays in this page session and clears on reload. Select a calculation to restore it.</p></details>
</div>
</div>
