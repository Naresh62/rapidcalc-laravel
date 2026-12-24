@once
 @push('structured-data')
  <link rel="stylesheet" href="{{ asset('assets/css/calculatorgrove-sponsor-v166.css') }}?v=166">
 @endpush
@endonce
<aside class="cg-sponsor-v166 cg-sponsor-{{ $campaign->devices }}" aria-label="Sponsored advertisement" data-cg-sponsorship="{{ $placement }}">
 <div class="cg-sponsor-label">Sponsored <span>· {{ $campaign->brand->name }}</span></div>
 @if($campaign->creative_type==='image')
  <a class="cg-sponsor-image" href="{{ $campaign->target_url }}" target="_blank" rel="sponsored noopener noreferrer">
   <picture>
    @if($campaign->mobile_image)
     <source media="(max-width:720px)" srcset="{{ asset($campaign->mobile_image) }}" type="image/webp" width="{{ (int)$campaign->mobile_width }}" height="{{ (int)$campaign->mobile_height }}">
    @endif
    <img src="{{ asset($campaign->desktop_image) }}" width="{{ (int)$campaign->desktop_width }}" height="{{ (int)$campaign->desktop_height }}" alt="{{ $campaign->image_alt }}" loading="lazy" decoding="async" referrerpolicy="no-referrer">
   </picture>
  </a>
 @else
  <div class="cg-sponsor-card"><div><strong>{{ $campaign->headline }}</strong>@if($campaign->description)<p>{{ $campaign->description }}</p>@endif</div><a href="{{ $campaign->target_url }}" target="_blank" rel="sponsored noopener noreferrer">{{ $campaign->cta }} <span aria-hidden="true">↗</span></a></div>
 @endif
</aside>
