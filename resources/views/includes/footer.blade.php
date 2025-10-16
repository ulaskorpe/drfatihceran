@php
    $logo = isset($settings->logo['main']) ? $settings->logo['main'] : null;
@endphp
<footer class="bg-black py-5">

    <div class="container">
        <div class="row g-4 g-xl-5 row-cols-1 row-cols-lg-3 align-items-center">
            <div class="col text-center text-lg-start text-white fs-sm">
                
                {!! $settings->contact['address'] !!}
                
            </div>
            <div class="col text-center">
                @if ($logo)
                <img loading="lazy" class="img-fluid mx-auto"  src="{{ $logo['original_url'] }}" alt="{{ $settings->site_name }}" width="{{ $logo['custom_properties']['width'] }}" height="{{ $logo['custom_properties']['height'] }}">
                @endif
            </div>
            <div class="col">
                <x-social-media-accounts :classes="'justify-content-lg-end'"/>
            </div>
            
            
            <div class="col text-center text-lg-start text-white fs-sm">
            </div>
            <div class="col text-center">
                <a href="https://drfatihceran.com/kvkk" class="text-center text-lg-start text-white fs-sm" target="_blank">Kişisel Verilerin Korunması Kanunu</a>
            </div>
            <div class="col">
            </div>
        </div>
    </div>

</footer>