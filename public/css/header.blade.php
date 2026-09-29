<style>
    .header-area .header-cta ul li span a{
	    color: #000000;
    }

    .header-area .header-cta ul li span a:hover{
	    color: #c81912;
    }

    .header-area #mobile-menu ul li .top-btn1{
	    background-color: #191d3b;
        padding: 15px 3px;
        color: #ffffff;
    }
</style>

<!-- header -->
<header class="header-area">
    <div class="header-top second-header d-none d-md-block">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-3 col-md-1 d-none d-lg-block">
                </div>
                <div class="col-lg-6 col-md-8 d-none  d-md-block">
                    <div class="header-cta">
                        <ul>
                            <li>
                                <i class="icon dripicons-phone"></i>
                                <span><a href="tel:98790 28266">98790 28266</a> |
                                    <a href="tel:98799 28582">98799 28582</a></span>
                            </li>
                            <li>
                                <i class="icon dripicons-mail"></i>
                                <span><a href="mailto:info@brequipments.com">info@brequipments.com</a></span>
                            </li>
                        </ul>
                    </div>
                </div>
                {{-- <div class="col-lg-1 col-md-1 d-none d-lg-block">
                    <div class="header-social text-right">
                        <span>
                            <a href="#" title="Facebook"><i class="fab fa-facebook"></i></a>
                            <a href="#" title="Twitter"><i class="fab fa-twitter"></i></a>
                            <a href="#" title="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                        </span>
                        <!--  /social media icon redux -->
                    </div>
                </div> --}}
                <div class="col-lg-2 col-md-2 d-none d-md-block">
                </div>
            </div>
        </div>
    </div>
    <div id="header-sticky" class="menu-area">
        <div class="container">
            <div class="second-menu">
                <div class="row align-items-center">
                    <div class="col-xl-2 col-lg-2">
                        <div class="logo">
                            <a href="{{ route('home') }}"><img src="{{ asset('img/logo/vertis_logo.png') }}" alt="logo"></a>
                        </div>
                    </div>
                    <div class="col-xl-10 col-lg-10">
                        <div class="main-menu text-center">
                            <nav id="mobile-menu">
                                <ul>
                                    <li><a href="{{ route('home') }}">Home</a></li>
                                    <li><a href="{{ route('about_us') }}">About Us</a></li>
                                    <li class="has-sub"><a href="javascript:;">Our Product</a>
                                        <ul>		
                                            @foreach($products as $product)
                                                <li><a href="{{route('product', ['products' => $product->slug])}}"><span>{{$product->product_name}}</span> </a></li>
                                            @endforeach	
                                        </ul>
                                    </li>
                                    <li class="has-sub"><a href="javascript:;">Our Client</a>
                                        <ul>
                                            @foreach($clientCategories as $clientCategory)
                                                <li><a href="{{route('our_clients', $clientCategory->slug)}}"><span>{{$clientCategory->category_name}}</span> </a></li>
                                            @endforeach	
                                        </ul>
                                    </li>
                                    <li><a href="{{ route('image_gallery') }}">Gallery</a></li>
                                    <li><a href="{{ route('contact_us') }}">Contact Us</a></li>
                                    <li><a href="{{ asset('img/vertis_profile.pdf') }}" target="_blank" class="top-btn1">Download Brochure</a></li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="mobile-menu"></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- <div class="offcanvas-menu">
            <span class="menu-close"><i class="fas fa-times"></i></span>
            <form role="search" method="get" id="searchform" class="searchform"
                action="http://wordpress.zcube.in/xconsulta/">
                <input type="text" name="s" id="search" value="" placeholder="Search" />
                <button><i class="fa fa-search"></i></button>
            </form>

            <div id="cssmenu2" class="menu-one-page-menu-container">
                <ul id="menu-one-page-menu-1" class="menu">
                    <li class="menu-item menu-item-type-custom menu-item-object-custom"><a href="#home"><span>09879561133</span></a></li>
                    <li class="menu-item menu-item-type-custom menu-item-object-custom"><a
                            href="#howitwork"><span>info@brequipments.com</span></a></li>
                </ul>
            </div>
        </div> --}}
        <div class="offcanvas-overly"></div>

    </div>
</header>
<!-- header-end -->