<div class="hc-workspace">
<section class="hc-calculator" id="home-calculator" aria-label="Quick arithmetic calculator" tabindex="0">
 <div class="hc-head"><h2>RapidCalc Calculator</h2><button type="button" id="hc-scientific-toggle" aria-expanded="false" aria-controls="hc-scientific">Scientific mode</button></div>
 <div class="hc-screen"><div id="hc-expression">Ready to calculate</div><output id="hc-display" aria-label="Calculator result" aria-live="polite" aria-atomic="true">0</output></div>
 <div class="hc-scientific hc-keypad" id="hc-scientific" hidden>
 <?php $scientificKeys=[['sqrt','√x','Square root'],['square','x²','Square'],['sin','sin','Sine in degrees'],['cos','cos','Cosine in degrees'],['log','log','Base ten logarithm'],['ln','ln','Natural logarithm'],['pi','π','Pi'],['inv','1/x','Reciprocal'],['(','(','Open parenthesis'],[')',')','Close parenthesis'],['^','xʸ','Power'],['neg','±','Negate current expression']]; ?>
 @foreach($scientificKeys as $key)<button type="button" data-hc-key="{{ $key[0] }}" class="hc-key hc-function" aria-label="{{ $key[2] }}">{{ $key[1] }}</button>@endforeach
 </div>
 <div class="hc-keypad">
 <?php $basicKeys=[['AC','AC','Clear calculator'],['back','⌫','Delete last character'],['%','%','Percent: divide by 100'],['/','÷','Divide'],['7','7','7'],['8','8','8'],['9','9','9'],['*','×','Multiply'],['4','4','4'],['5','5','5'],['6','6','6'],['-','−','Subtract'],['1','1','1'],['2','2','2'],['3','3','3'],['+','+','Add'],['neg','±','Negate current expression'],['0','0','0'],['.','.','Decimal point'],['=','=','Calculate result']]; ?>
 @foreach($basicKeys as $key)<button type="button" data-hc-key="{{ $key[0] }}" class="hc-key {{ $key[0]==='=' ? 'hc-equals' : (in_array($key[0],['+','-','*','/'],true) ? 'hc-operator' : (in_array($key[0],['AC','back','%','neg'],true) ? 'hc-function' : '')) }}" aria-label="{{ $key[2] }}">{{ $key[1] }}</button>@endforeach
 </div>
 <div class="hc-bottom"><span>Keyboard support · Angles in degrees</span><button type="button" id="hc-copy">Copy result</button></div>
 <p id="hc-status" role="status" aria-live="polite"></p>
 <details class="hc-help"><summary>Percent, scientific keys & precision</summary><p>% divides the preceding value by 100: 200 + 10% = 200.1. For a 10% increase, use 200 × (1 + 10%). Scientific function keys apply to the entire current expression. Results display up to 12 significant digits; calculations use floating-point arithmetic.</p><p>Keyboard input works while this calculator has focus. Use Enter for equals, Escape to clear, and Backspace to delete. No implicit multiplication: use 2 × (3 + 4). This tool follows the JavaScript numeric convention 0⁰ = 1.</p></details>
 <noscript><p>Enable JavaScript to use the calculator. Calculator guides and links remain available below.</p></noscript>
</section>
<div class="hc-right">
<section class="hc-shortcuts"><span class="home-kicker">FIND THE RIGHT TOOL</span><h2>Have a specific calculation?</h2><p>Choose a dedicated calculator for clear inputs and worked steps.</p><div class="hc-shortcut-grid">@forelse($calculators->take(4) as $quick)<a href="{{ \App\Support\RapidCalcUrl::page($quick) }}"><span class="hc-shortcut-icon" aria-hidden="true">{{ ['ratio'=>'÷','percentage'=>'%','grade'=>'A','slope'=>'↗','volume'=>'▱','time'=>'◷','speed-distance-time'=>'→'][$quick['engine']] ?? 'ƒ' }}</span><strong>{{ $quick['title'] }}</strong><span aria-hidden="true">↗</span></a>@empty<p>New tools will appear here as they are published.</p>@endforelse</div><a class="home-secondary" href="#calculators">Browse all calculators →</a></section>
<section class="hc-history"><div class="hc-history-head"><h2>Recent calculations</h2><button type="button" id="hc-clear-history">Clear</button></div><ol id="hc-history"><li class="hc-history-empty">No calculations yet.</li></ol><p>History stays in this page session and clears on reload. It is not saved to your account.</p></section>
</div>
</div>
