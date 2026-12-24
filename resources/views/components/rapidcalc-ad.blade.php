{{-- RapidCalc suppress managed units during demo V189 --}}
@if(!\App\Support\RapidCalcDemoAds190::enabled())
@php($rcAdData=\App\Support\RapidCalcAds::slot($placement))
@if($rcAdData)
@php($rcAd=$rcAdData['ad'])
<aside class="rc-ad-slot rc-ad-{{ $rcAd->devices }}" aria-label="Advertisements" data-rc-ad data-provider="{{ $rcAd->provider }}" data-devices="{{ $rcAd->devices }}" data-consent="{{ $rcAdData['settings']->consent_mode }}" data-client="{{ $rcAdData['settings']->publisher_id }}" data-slot="{{ $rcAd->slot_id }}" data-image="{{ $rcAd->image_url }}" data-target="{{ $rcAd->target_url }}" data-code="{{ $rcAd->provider==='custom' ? $rcAd->code : '' }}" style="--rc-ad-mobile:{{ (int)$rcAd->mobile_height }}px;--rc-ad-desktop:{{ (int)$rcAd->desktop_height }}px">
<span class="rc-ad-label">Advertisements</span><div class="rc-ad-content"></div>
</aside>
@endif

@endif
