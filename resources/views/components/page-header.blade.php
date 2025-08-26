@php
    
    $headerVideo = $content->media_objects['mainVideo'];
    $title = $content->page_title;
    $headerImage = $content->media_objects['headerImage'];
    $subTitle = $content->additional['subTitle'];
    $buttonText = $content->additional['buttonText'] ?? "";
    $buttonLink = $content->additional['buttonLink'] ?? "";
    $contentAttributes = $content->attributes ?? [];
    $breadCrumb = ['data' => $content->uri->breadcrumb ?? [],'title' => $content->name];

@endphp

<section class="d-flex flex-column content-section hero-section position-relative">

    @if ($headerVideo)
        <video class="bg-video" autoplay muted loop playsinline poster="{{ $headerImage ? $headerImage->getUrl() : '' }}">
            <source src="{{$headerVideo->original_url}}" type="video/mp4">
        </video>
        <div class="overlay bg-dark opacity-30"></div>
    @elseif($headerImage)
        <div class="overlay bg-cover bg-center" data-bg-image="{{$headerImage->getUrl()}}"></div>
        <div class="overlay bg-dark opacity-30"></div>
    @else
        <div class="overlay bg-primary"></div>
    @endif

    <div class="container position-relative text-center text-white">
        <h1 class="bigtitle-responsive text-white text-uppercase">{!!$title!!}</h1>
        @if ($subTitle)
        <p class="h2 mb-3">{!!$subTitle!!}</p>
        @endif
        @if ($content->summary)
        {!! generateElementHtml($content->summary,null) !!}
        @endif
        @if ($buttonText)
        <a href="{{$buttonLink}}" class="btn btn-primary">{{$buttonText}}</a>
        @endif
    </div>

    <div class="position-absolute end-0 bottom-0 m-4">
        <x-social-media-accounts />
    </div>

</section>


{{--
@if ($breadCrumb)
<div class="bg-light border-bottom">
    <div class="container py-3">
        <x-breadcrumb :data="$breadCrumb['data']" :title="$breadCrumb['title']" />
    </div>
</div>
@endif
--}}