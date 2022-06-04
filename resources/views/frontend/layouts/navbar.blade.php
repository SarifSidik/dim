<header class="header header-1 header-desktop header-transparent header-white mb-6">
    <div class="container-fluid">
        <div class="row">
            <div class="col-10 col-md-10 col-lg-10 col-xl-10 pl-0">
                <div class="row">
                    <div class="site-branding" style="padding-top:10px; padding-bottom:10px;">
                        <a class="normal_logo" href="/" rel="home" style="padding-left: 20px;">
                            <img src="{{ asset('assets/images/logo/dim.png') }}" alt="logo" height="48px"
                                width="48px" />
                        </a>
                    </div>
                    <nav class="main-navigation d-none d-lg-block">
                        <div class="primary-menu">
                            <div class="topnav">
                                <a class=" {{ '/' == request()->path() ? 'active' : '' }}" href="/">Home</a>

                                <a class="{{ 'tentang-kami' == request()->path() ? 'active' : '' }}"
                                    href="/tentang-kami">About Us</a>

                                <a class="{{ 'services' == request()->path() ? 'active' : '' }}"
                                    href="/services">Services</a>

                                <a class="{{ 'experiences' == request()->path() ? 'active' : '' }}"
                                    href="/experiences">Project Experience</a>

                                <a class="{{ 'berita' == request()->path() ? 'active' : '' }}" href="/berita">News</a>

                                <a class="{{ 'kontak' == request()->path() ? 'active' : '' }}" href="/kontak">Contact
                                </a>
                            </div>
                        </div>
                    </nav>
                </div>
            </div>

            <div class="col-lg-2 col-md-2 col-2 header-column-icon-container">
                <div id="google_translate_element" class="boxTradutor" style="display: none;"></div>
                <a href="javascript:chenglang('id')"><img alt="indonesia"
                        src="{{ asset('assets/images/logo/indonesia.png') }}" height="24px" width="30px"
                        style="margin-bottom: 4px;"></a>
                <a href="javascript:chenglang('en')"><img alt="english" src="{{ asset('assets/images/logo/us.png') }}"
                        height="24px" width="30px" style="margin-bottom: 4px;"></a>
                <div class=" header-icon header-icon-canvas menu-button d-none d-lg-block">
                    <span></span>
                </div>
                <div id="page-open-mobile-menu" class="page-open-mobile-menu d-lg-none">
                    <div><i></i></div>
                </div>
            </div>
        </div>
    </div>
</header>

<div id="page-mobile-main-menu" class="page-mobile-main-menu">
    <div class="page-mobile-menu-header">
        <div class="page-mobile-menu-logo">
            <a href="/">
                <img src="{{ asset('assets/images/logo/dim.png') }}" alt="logo" />
            </a>
        </div>
        <div id="page-close-mobile-menu" class="page-close-mobile-menu">
            <div><i></i></div>
        </div>
    </div>
    <ul class="mobile-menu">
        <li>
            <a href="/">
                <span class="menu-item-title">Home</span>
            </a>
        </li>
        <li>
            <a href="/tentang-kami">
                <span class="menu-item-title">About Us</span>
            </a>
        </li>
        <li>
            <a href="javascript:void(0)">
                <span class="menu-item-title">Services</span>
                <span class="toggle-sub-menu"> </span>
            </a>
            <ul class="sub-menu">
                <li><a href="/services">Services</a></li>
                <li><a href="/experiences">Project Experiences</a></li>

            </ul>
        </li>
        <li>
            <a href="/berita">
                <span class="menu-item-title">News</span>
            </a>
        </li>
        <li>
            <a href="/kontak">
                <span class="menu-item-title">Contact</span>
            </a>
        </li>
        <li>
            <a href="/download-zip" target="_blank">
                <span class="menu-item-title">Download Company Profiles</span>
            </a>
        </li>
    </ul>
</div>