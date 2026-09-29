<!doctype html>
<html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    
    <!-- Primary SEO Meta Tags -->
    <title>@yield('meta_title', isset($seo) && !empty($seo->meta_title) ? $seo->meta_title : 'B. R. Equipments Pvt. Ltd.® | Industrial Hydraulic Goods Lifts')</title>
    <meta name="description" content="@yield('meta_description', isset($seo) && !empty($seo->meta_description) ? $seo->meta_description : 'India\'s leading industrial hydraulic goods lift manufacturer since 1994. Custom engineering, installation & nationwide maintenance.')">
    @if(isset($seo) && !empty($seo->meta_keywords))
    <meta name="keywords" content="{{ $seo->meta_keywords }}">
    @endif
    @if(isset($seo) && !empty($seo->canonical_url))
    <link rel="canonical" href="{{ $seo->canonical_url }}">
    @endif

    <!-- Open Graph / Facebook / WhatsApp -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ request()->url() }}">
    <meta property="og:title" content="@yield('og_title', isset($seo) && !empty($seo->og_title) ? $seo->og_title : (isset($seo) && !empty($seo->meta_title) ? $seo->meta_title : 'B. R. Equipments Pvt. Ltd.® | Industrial Hydraulic Goods Lifts'))">
    <meta property="og:description" content="@yield('og_description', isset($seo) && !empty($seo->og_description) ? $seo->og_description : (isset($seo) && !empty($seo->meta_description) ? $seo->meta_description : 'India\'s leading industrial hydraulic goods lift manufacturer since 1994.'))">
    <meta property="og:image" content="{{ asset('img/logo/vertis_logo.png') }}">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:title" content="@yield('og_title', isset($seo) && !empty($seo->og_title) ? $seo->og_title : (isset($seo) && !empty($seo->meta_title) ? $seo->meta_title : 'B. R. Equipments Pvt. Ltd.®'))">
    <meta property="twitter:description" content="@yield('og_description', isset($seo) && !empty($seo->og_description) ? $seo->og_description : (isset($seo) && !empty($seo->meta_description) ? $seo->meta_description : ''))">

    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('img/logo/vertis_logo.png') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Barlow+Condensed:wght@600;700;800;900&display=swap" rel="stylesheet">

    <!-- CSS here -->
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/animate.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset('fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/dripicons.css') }}">
    <link rel="stylesheet" href="{{ asset('css/slick.css') }}">
    <link rel="stylesheet" href="{{ asset('css/meanmenu.css') }}">
    <link rel="stylesheet" href="{{ asset('css/default.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
    <link rel="stylesheet" href="{{ asset('css/vertis.css') }}?v={{ file_exists(public_path('css/vertis.css')) ? filemtime(public_path('css/vertis.css')) : time() }}">

    <!-- Theme Initialization to prevent FOUC -->
    <script>
        (function() {
            var savedTheme = localStorage.getItem('theme');
            if (savedTheme) {
                document.documentElement.setAttribute('data-theme', savedTheme);
            } else if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
                document.documentElement.setAttribute('data-theme', 'dark');
            } else {
                document.documentElement.setAttribute('data-theme', 'light');
            }
        })();
    </script>
</head>

<body>

    @include('layouts.header')
    <main>
        @yield('content')
    </main>
    @include('layouts.footer')
    @include('layouts.footer_script')

</body>

</html>