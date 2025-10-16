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
        @if(true)
<a href="https://wa.me/905523130296" target="_blank" 
   style="position: fixed; bottom: 50px; right: 20px; background: #25D366; 
          width: 60px; height: 60px; border-radius: 50%; display: flex; 
          align-items: center; justify-content: center; 
          box-shadow: 0px 4px 6px rgba(0,0,0,0.2);
          z-index: 9999;">
    <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" 
         alt="WhatsApp" style="width: 35px; height: 35px;">
</a>
 @endif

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


<div style="position: fixed; bottom: 0; left: 0; width: 100%; 
            background: rgba(37, 211, 102, 0.7); color: white; 
            display: flex; justify-content: flex-end; 
            align-items: center; padding: 10px 20px; 
            box-shadow: 0px -2px 6px rgba(0,0,0,0.2); 
            font-family: Arial, sans-serif; font-size: 16px;
            z-index: 9999;">
  
  <a href="tel:+905523130296" 
     style="display: flex; align-items: center; 
            text-decoration: none; color: white; font-weight: bold;">
    
    <img src="https://upload.wikimedia.org/wikipedia/commons/6/6c/Phone_icon.png" 
         alt="Phone" style="width: 24px; height: 24px; margin-right: 8px;">
    +90 5523130296
  </a>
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

           <script type="text/javascript">
    // (function () {
    //     var options = {
    //         whatsapp: "+905523130296",  
    //         call_to_action: "Merhaba! Size nasıl yardımcı olabilirim?", // Açılış mesajı
    //         position: "right",  
    //     };
    //     var proto = document.location.protocol, host = "getbutton.io", url = proto + "//static." + host;
    //     var s = document.createElement('script'); s.type = 'text/javascript'; s.async = true; s.src = url + '/widget-send-button/js/init.js';
    //     s.onload = function () { WhWidgetSendButton.init(host, proto, options); };
    //     var x = document.getElementsByTagName('script')[0]; x.parentNode.insertBefore(s, x);
    // })();
</script>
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
                    includedLanguages: 'tr,en,fr,ar,de',
                    layout: google.translate.TranslateElement.InlineLayout.SIMPLE
                }, 'google_translate_element');
            }
        </script>
        <script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>


    </body>
    
 
</html>
