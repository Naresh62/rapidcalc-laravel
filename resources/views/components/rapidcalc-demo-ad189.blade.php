@if(\App\Support\RapidCalcDemoAds190::enabled())
<aside class="rc-demo-ad189 rc-demo-ad189--{{ $placement === 'top' ? 'top' : 'bottom' }}" aria-label="Demo advertisement placement" data-rc-demo-ad189="{{ $placement === 'top' ? 'top' : 'bottom' }}">
 <p class="rc-demo-ad189-label">Advertisement <span>· Demo preview</span></p>
 <div class="rc-demo-ad189-box">
  <span class="rc-demo-ad189-icon" aria-hidden="true">AD</span>
  <div class="rc-demo-ad189-copy"><strong>Sample ad space</strong><span>Preview only — no live advertisement</span></div>
  <span class="rc-demo-ad189-size"><span class="rc-demo-ad189-desktop">{{ $placement === 'top' ? '970 × 90' : '970 × 250' }}</span><span class="rc-demo-ad189-mobile">{{ $placement === 'top' ? 'Up to 320 × 50' : 'Up to 300 × 250' }}</span></span>
 </div>
</aside>
@endif
