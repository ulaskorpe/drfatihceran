@props([
    'href' => "",
    'language' => config('languages.default'),
    'active' => false
])

<a href="{{$href}}" @class(['box-30 d-flex align-items-center justify-content-center rounded text-white text-decoration-none','border border-white' => $active]) title="{{Str::upper($language)}}">
    {{Str::upper($language)}}
</a>