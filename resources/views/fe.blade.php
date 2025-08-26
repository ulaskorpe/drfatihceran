<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">

        {{ seo()->render() }}

		<meta name="author" content="{{config('app.name')}}">
		<meta name="robots" content="index, follow, noodp, noydir">
		<meta content="width=device-width, initial-scale=1, maximum-scale=5" name="viewport">
		<meta name="format-detection" content="telephone=no">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        @if (isset($settings->logo['favicon']['original_url']))
        <link href="{{ $settings->logo['favicon']['original_url'] }}" rel="shortcut icon">
        @endif

        {{--Bu canonical isini seo tool da cozebiliyor muyuz bakalim--}}
        <link rel="canonical" href="{{ request()->url() }}">

        @if (isset($connecteds) && $connecteds->count() > 0)
        @foreach ($connecteds as $connected)
        @if ( $connected->uuid == $settings->home_page )
        @if ($connected['language'] == config('languages.default'))
        <link rel="alternate" href="{{ config('app.url') }}" hreflang="{{$connected->language}}">
        @else
        <link rel="alternate" href="{{ config('app.url') .'/'. $connected->language }}" hreflang="{{$connected->language}}">
        @endif
        @else
        <link rel="alternate" href="{{ $connected->uri->final_uri }}" hreflang="{{$connected->language}}">
        @endif
        @endforeach

        @endif

        {{--
        <link rel="preconnect" href="https://fonts.gstatic.com">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        --}}

        <link rel="preload" href="/fe/css/fonts/Orpheus-Pro.woff2" as="font" type="font/woff2" crossorigin>

        <link rel="preload" href="/fe/css/fonts/Roboto-Bold.woff2" as="font" type="font/woff2" crossorigin>
        <link rel="preload" href="/fe/css/fonts/Roboto-Black.woff2" as="font" type="font/woff2" crossorigin>
        <link rel="preload" href="/fe/css/fonts/Roboto-Light.woff2" as="font" type="font/woff2" crossorigin>
        <link rel="preload" href="/fe/css/fonts/Roboto-Medium.woff2" as="font" type="font/woff2" crossorigin>
        <link rel="preload" href="/fe/css/fonts/Roboto-Regular.woff2" as="font" type="font/woff2" crossorigin>
        <link rel="preload" href="/fe/css/fonts/bootstrap-icons.woff2?24e3eb84d0bcaf83d77f904c78ac1f47" as="font" type="font/woff2" crossorigin>

        <link rel="preload" href="{{ mix('/fe/css/main.css') }}" as="style">
        <link rel="preload" href="{{ mix('/fe/css/vendors.css') }}" as="style">

        @stack('preload')

        <link rel="stylesheet" href="{{ mix('/fe/css/main.css') }}">

        {!! $settings->scripts['header'] !!}

        {{ $headerScripts ?? '' }}

        @if ($message = Session::get('form_after_fields'))
		<script id="form-submit-fields">
            const formSubmitFields = @json($message);
        </script>
		@endif

        @if ($message = Session::get('formAfterSubmit'))
        {!! $message !!}
        @endif

        @stack('head')
        <style>


#customLangSelect {
    background-color: black;
    color: white;
    padding: 6px 10px;
    border: none;
    border-radius: 5px;
    font-family: sans-serif;
  }

.goog-te-gadget-simple {
  background-color: black !important;
  color: white !important;
  border: none !important;
  padding: 6px 10px;
  border-radius: 4px;
  font-family: sans-serif;
  font-size: 14px;
}

/* Seçili dil metni */
.goog-te-gadget-simple span {
  color: white !important;
}

/* Ok simgesi */
.goog-te-gadget-simple span[aria-hidden="true"] {
  color: white !important;
}

            .language-selector {
                margin-left: auto;
                padding-left: 10px;
            }

            #google_translate_element select {
                padding: 4px 6px;
                border-radius: 4px;
                border: 1px solid #ccc;
                font-size: 14px;
            }
            </style>
    </head>
    <body @class(['d-flex flex-column overflow-x-hidden'])>

        {!! $settings->scripts['afterBody'] !!}

        {{ $afterBodyScripts ?? '' }}

        @include('includes/navbar',['content' => $content, 'isHome' => $isHome, 'headerLayout' => $headerLayout ?? null])

        {{ $pageHeader ?? '' }}

        <x-flash-message />

        <main>
            {{ $slot }}
        </main>

        <div class="mt-auto">
            @if ($settings->footer_layout[app()->getLocale()] && count($settings->footer_layout[app()->getLocale()]['content']) > 0)
                @foreach ($settings->footer_layout[app()->getLocale()]['content'] as $section)
                <x-section :section="$section"/>
                @endforeach
            @endif
            @include('includes/footer')
        </div>

        @include('cookie-consent::index')


        <div class="offcanvas offcanvas-size-xxxl offcanvas-end border-0" tabindex="-1" id="dynamic-offcanvas">
            <div class="offcanvas-header lead-responsive fw-semibold border-0 bg-primary text-white py-3 px-4">
                <span class="offcanvas-title" id="dynamic-offcanvas-title"></span>
                <button type="button" class="btn box-30 p-0 d-flex align-items-center justify-content-center rounded-circle bg-white text-primary ms-auto" data-bs-dismiss="offcanvas" aria-label="Close">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            <div class="offcanvas-body px-0 py-4" id="dynamic-offcanvas-body">
                <div class="ps-4">
                    <div class="spinner-border spinner-border-lg" role="status"><span class="visually-hidden">Loading...</span></div>
                </div>
            </div>
        </div>


        {{ $footerScriptsSource ?? '' }}

        <link rel="stylesheet" href="{{ mix('/fe/css/vendors.css') }}">
        <script src="{{ asset('/fe/js/vendors.js') }}" defer></script>
        <script src="{{ asset('/fe/js/main.js') }}" defer></script>

        {!! $settings->scripts['footer'] !!}

        {{ $footerScripts ?? '' }}

        @stack('footer')
        <script type="text/javascript">

  window.addEventListener('load', function() {
    const icon = document.querySelector('.goog-te-gadget-icon');
    if (icon) {
      icon.style.display = 'none';
    }
  });

            function googleTranslateElementInit() {
                new google.translate.TranslateElement({
                    pageLanguage: 'tr',
                    includedLanguages: 'tr,en,fr,ar',
                    layout: google.translate.TranslateElement.InlineLayout.SIMPLE
                }, 'google_translate_element');
            }
        </script>
        <script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>


    </body>
</html>
