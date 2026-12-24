@php
    $cgFooterGroups = collect(\App\Support\RapidCalcSilos::groups())
        ->filter(fn($group) => $group['items']->isNotEmpty());
    $cgFooterExplore = [
        ['route' => 'rapidcalc.guides.index', 'label' => 'Guides & tutorials', 'active' => 'rapidcalc.guides.*'],
        ['route' => 'calculatorgrove.blog.index', 'label' => 'Blog articles', 'active' => 'calculatorgrove.blog.*'],
        ['route' => 'rapidcalc.support.contact', 'label' => 'Contact us', 'active' => 'rapidcalc.support.contact'],
        ['route' => 'rapidcalc.support.bug', 'label' => 'Report a bug', 'active' => 'rapidcalc.support.bug'],
    ];
    $cgFooterInformation = [
        'cg.info.about' => 'About us',
        'cg.info.editorial' => 'Editorial policy',
        'cg.info.privacy' => 'Privacy policy',
        'cg.info.terms' => 'Terms of use',
        'cg.info.disclaimer' => 'Disclaimer',
    ];
@endphp
<footer class="site-footer cg-site-footer" aria-label="Site footer">
    <div class="shell cg-footer-shell">
        <div class="cg-footer-grid @if($cgFooterGroups->isEmpty()) cg-footer-grid--no-categories @endif">
            <div class="cg-footer-brand">
                <a class="cg-footer-logo" href="{{ route('rapidcalc.home') }}" aria-label="CalculatorGrove homepage">
                    <img src="{{ asset('assets/brand/calculatorgrove-logo-dark.svg') }}" alt="CalculatorGrove" width="235" height="40" loading="lazy" decoding="async">
                </a>
                <p>Free calculators, converters and practical guides for everyday questions.</p>
                <a class="cg-footer-directory" href="{{ route('rapidcalc.home') }}#calculators">Browse all calculators <span aria-hidden="true">→</span></a>
            </div>

            @if($cgFooterGroups->isNotEmpty())
                <nav class="cg-footer-nav cg-footer-categories" aria-labelledby="cg-footer-categories-heading">
                    <h2 id="cg-footer-categories-heading">Calculator categories</h2>
                    <ul>
                        @foreach($cgFooterGroups as $key => $group)
                            <li><a href="{{ \App\Support\RapidCalcSilos::url($key) }}" @if(request()->routeIs('rapidcalc.category') && request()->route('category') === $key) aria-current="page" @endif>{{ $group['label'] }}</a></li>
                        @endforeach
                    </ul>
                </nav>
            @endif

            <nav class="cg-footer-nav cg-footer-explore" aria-labelledby="cg-footer-explore-heading">
                <h2 id="cg-footer-explore-heading">Explore & support</h2>
                <ul>
                    @foreach($cgFooterExplore as $item)
                        <li><a href="{{ route($item['route'], $item['route'] === 'rapidcalc.support.bug' ? ['page' => request()->getPathInfo()] : []) }}" @if(request()->routeIs($item['active'])) aria-current="page" @endif>{{ $item['label'] }}</a></li>
                    @endforeach
                </ul>
            </nav>

            <nav class="cg-footer-nav cg-footer-information" aria-labelledby="cg-footer-information-heading">
                <h2 id="cg-footer-information-heading">Website information</h2>
                <ul>
                    @foreach($cgFooterInformation as $routeName => $label)
                        <li><a href="{{ route($routeName) }}" @if(request()->routeIs($routeName)) aria-current="page" @endif>{{ $label }}</a></li>
                    @endforeach
                </ul>
            </nav>
        </div>

        <div class="cg-footer-bottom">
            <p>© {{ date('Y') }} CalculatorGrove. All rights reserved.</p>
            @unless(config('rapidcalc_admin.indexable'))
                <p>Staging preview</p>
            @endunless
        </div>
    </div>
</footer>
