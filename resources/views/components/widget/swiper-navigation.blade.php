@php
    $swiperId = null;
    if(isset($data['swiperId']) && !empty($data['swiperId'])){
        $swiperId = $data['swiperId'];
    }

    $elemDivClasses = ['d-flex w-auto align-items-center gap-2 h-30px'];

    if($data['baseDesignOptions']['class']) $elemDivClasses[] = $data['baseDesignOptions']['class'];
    if(isset($data['baseDesignOptions']['position'])) $elemDivClasses[] = $data['baseDesignOptions']['position'];

    foreach ($data['baseDesignOptions']['margin'] as $key => $value) {
        if($value) $elemDivClasses[] = $value;
    }
    foreach ($data['baseDesignOptions']['padding'] as $key => $value) {
        if($value) $elemDivClasses[] = $value;
    }

@endphp

@if ($swiperId)
    <div @class($elemDivClasses)>
        <div onclick="document.getElementById('{{$swiperId}}').swiper.slidePrev();" class="swiper-button-prev position-relative end-0 start-0" tabindex="0" role="button" aria-label="Previous slide"></div>
        <div onclick="document.getElementById('{{$swiperId}}').swiper.slideNext();" class="swiper-button-next position-relative end-0 start-0" tabindex="0" role="button" aria-label="Next slide"></div>
    </div>
@endif