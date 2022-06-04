@extends('frontend.layouts.master')
@section('contents')
<div class="section">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12 p-0">
                <div id="rev_slider_2" class="rev_slider fullscreenbanner" style="display:none;" data-version="5.4.1">
                    <ul>

                        <!-- SLIDE  -->
                        @foreach ($sliders as $slider)
                        <li data-transition="fade" data-slotamount="default" data-hideafterloop="0"
                            data-hideslideonmobile="off" data-easein="default" data-easeout="default"
                            data-masterspeed="300" data-rotate="0" data-saveperformance="off" data-title="Slide">

                            <!-- MAIN IMAGE -->
                            <img src="{{ asset('storage/'.$slider->image) }}" alt="" title="" width="1920" height="1000"
                                data-bgposition="center center" data-kenburns="on" data-duration="10000"
                                data-ease="Linear.easeNone" data-scalestart="100" data-scaleend="120"
                                data-rotatestart="0" data-rotateend="0" data-blurstart="0" data-blurend="0"
                                data-offsetstart="0 0" data-offsetend="0 0" data-bgparallax="off" class="rev-slidebg" />

                            <!-- LAYERS -->

                            <!-- LAYER NR. 5 -->
                            <div class="tp-caption Heli-Text-12 tp-resizeme"
                                data-x="['center','center','center','center']" data-hoffset="['0','-1','0','0']"
                                data-y="['middle','middle','middle','middle']"
                                data-voffset="['-181','-148','-163','-143']" data-fontsize="['16','16','16','14']"
                                data-width="none" data-height="none" data-whitespace="nowrap" data-type="text"
                                data-responsive_offset="on"
                                data-frames='[{"from":"y:-50px;opacity:0;","speed":830,"to":"o:1;","delay":500,"ease":"Power4.easeInOut"},{"delay":"wait","speed":300,"to":"auto:auto;","mask":"x:0;y:0;s:inherit;e:inherit;","ease":"nothing"}]'
                                data-textAlign="['left','left','left','left']" data-paddingtop="[0,0,0,0]"
                                data-paddingright="[0,0,0,0]" data-paddingbottom="[0,0,0,0]"
                                data-paddingleft="[0,0,0,0]">WE CREATE
                            </div>

                            <!-- LAYER NR. 6 -->
                            <div class="tp-caption Heli-Text-1 text-center tp-resizeme"
                                data-x="['center','center','center','center']" data-hoffset="['1','1','650','650']"
                                data-y="['middle','middle','top','top']" data-voffset="['17','43','404','404']"
                                data-fontsize="['25','18','18','18']" data-lineheight="['35','30','30','30']"
                                data-fontweight="['300','400','400','400']" data-width="none" data-height="none"
                                data-whitespace="nowrap" data-visibility="['on','on','off','off']" data-type="text"
                                data-responsive_offset="on"
                                data-frames='[{"from":"y:[100%];z:0;rX:0deg;rY:0;rZ:0;sX:1;sY:1;skX:0;skY:0;opacity:0;","speed":1200,"to":"o:1;","delay":1210,"ease":"Power4.easeInOut"},{"delay":"wait","speed":300,"to":"opacity:0;","ease":"nothing"}]'
                                data-textAlign="['left','left','left','left']" data-paddingtop="[0,0,0,0]"
                                data-paddingright="[0,0,0,0]" data-paddingbottom="[0,0,0,0]"
                                data-paddingleft="[0,0,0,0]">{!! $slider->description !!}.
                            </div>

                            <!-- LAYER NR. 7 -->
                            <div class="tp-caption heli-button-white rev-btn"
                                data-x="['center','center','center','center']" data-hoffset="['-4','0','0','0']"
                                data-y="['middle','middle','middle','middle']" data-voffset="['108','135','54','20']"
                                data-width="none" data-height="none" data-whitespace="nowrap" data-type="button"
                                data-actions='[{"event":"click","action":"simplelink","target":"_blank","url":"/tentang-kami","delay":""}]'
                                data-responsive_offset="on" data-responsive="off"
                                data-frames='[{"from":"y:50px;opacity:0;","speed":570,"to":"o:1;","delay":2070,"ease":"Power2.easeInOut"},{"delay":"wait","speed":300,"to":"auto:auto;","ease":"nothing"},{"frame":"hover","speed":"0","ease":"Linear.easeNone","to":"o:1;rX:0;rY:0;rZ:0;z:0;","style":"c:rgba(34,34,34,1);"}]'
                                data-textAlign="['left','left','left','left']" data-paddingtop="[15,15,15,15]"
                                data-paddingright="[35,35,35,35]" data-paddingbottom="[15,15,15,15]"
                                data-paddingleft="[35,35,35,35]">SEE
                                MORE -
                                DIM
                            </div>

                            <!-- LAYER NR. 8 -->
                            <div class="tp-caption Heli-Heading-02 tp-resizeme"
                                data-x="['center','center','center','center']" data-hoffset="['0','0','0','1']"
                                data-y="['middle','middle','middle','middle']" data-voffset="['-91','-60','-60','-76']"
                                data-fontsize="['100','100','70','60']" data-width="none" data-height="none"
                                data-whitespace="nowrap" data-type="text" data-responsive_offset="on"
                                data-frames='[{"from":"y:50px;opacity:0;","speed":510,"to":"o:1;","delay":1330,"ease":"Power2.easeInOut"},{"delay":"wait","speed":300,"to":"auto:auto;","ease":"nothing"}]'
                                data-textAlign="['left','left','left','left']" data-paddingtop="[0,0,0,0]"
                                data-paddingright="[0,0,0,0]" data-paddingbottom="[0,0,0,0]"
                                data-paddingleft="[0,0,0,0]">{{ $slider->title }}
                            </div>
                        </li>
                        @endforeach

                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="section pt-12 pb-12">
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <div class="text-center">
                    <h2 class="section-title fz-16 fw-normal ls-16">WE ARE DIM</h2>
                    <div class="heli-typed-words mt-4">
                        Innovation For Solution |DIM
                    </div>
                    Inspiration is the one word we love and we put it into our work everyday.
                </div>
            </div>
        </div>
    </div>
</div>

<div class="section bg-dark pt-10 pb-10">
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <h2 class="section-title white pt-1 mb-3"><b>PT </b>DAYA INOVASI MANDIRI</h2>
            </div>
            <div class="col-lg-4 col-md-12">
                <p class="white">
                    Provide Service and Maintenance for rotating equipment such as: Gas Turbine, Steam Turbine,
                    Centrifugal pump,
                    Centrifugal Compressor and Other turbomachinery...
                </p>
                <a href="/tentang-kami" class="btn btn-rounded btn-white mt-3"><span>See About Us</span></a>
            </div>
            <div class="col-sm-12 col-lg-8 col-md-8 d-none d-lg-block hidden-xs">
                <div class="features-blocks">
                    <div class="row">
                        <div class="col-sm-4">
                            <div class="feature-item style-1 mb-2">
                                <div class="feature-icon text-center">
                                    <div class="feature-icon-inner white">
                                        <i class="pe-7s-box2"></i>
                                    </div>
                                </div>
                                <h4>OUR<br />PRODUCTS</h4>
                                <div class="desc white">
                                    Coming Soon for our product at news pages.
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="feature-item style-1 mb-2">
                                <div class="feature-icon text-center">
                                    <div class="feature-icon-inner white">
                                        <i class="pe-7s-tools"></i>
                                    </div>
                                </div>
                                <h4>OUR<br />SERVICES</h4>
                                <div class="desc white">
                                    Service and Maintenance rotating equipment such as: Gas Turbine, Steam Turbine,
                                    Centrifugal pump, Centrifugal Compressor
                                    and other turbomachinery.Highly skilled work performance in our workshop repair,
                                    on-site repair, and also field services
                                    repair.
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="feature-item style-1 mb-2">
                                <div class="feature-icon text-center">
                                    <div class="feature-icon-inner white">
                                        <i class="pe-7s-culture"></i>
                                    </div>
                                </div>
                                <h4>OUR<br />COMPANY</h4>
                                <div class="desc white">
                                    Provide Service and Maintenance for rotating equipment such as: Gas Turbine, Steam
                                    Turbine,
                                    Centrifugal pump,
                                    Centrifugal Compressor and Other turbomachinery.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="section section-bg-4 section-cover pt-10">
    <div class="container">
        <div class="row">
            <div class="col-sm-12 col-lg-4">
                <h2 class="section-title pt-1 mb-3"><b>NEW</b>UPDATES</h2>
                <p>
                    Never be a backward person. The world is changing fast, so should you. Keep informed with New
                    updates of DIM.
                </p>
                <a href="/berita" class="btn rounded btn-dark mt-3"><span>VIEW ALL NEWS</span></a>
                <div class="mb-5 d-block d-md-block d-lg-none"></div>
            </div>
            <div class="col-sm-12 col-lg-8">
                <div class="blog-carousel blog-style-1 navi-carousel" data-auto-play="false" data-desktop="2"
                    data-laptop="2" data-tablet="1" data-mobile="1">
                    @foreach ($news as $berita)
                    <div class="col-sm-12">
                        <div class="blog-item style-1">
                            <div class="blog-item-wrapper">
                                <div class="media-wrapper">
                                    <div class="media">
                                        <img src="{{ asset("storage/".$berita->image) }}" alt="berita"
                                            style="height:180px;" />
                                    </div>
                                    <div class="overlay-wrapper">
                                        <div class="overlay"></div>
                                        <div class="popup">
                                            <a class="prettyphoto" data-rel="prettyPhoto[gallery]"
                                                href="{{ asset("storage/".$berita->image) }}">
                                                <i class="pe-7s-search"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="content">
                                    <div class="cate">
                                        {{date('M')}},{{ date('d') }} {{ date('Y') }} / <a href="#">News</a>
                                    </div>
                                    <h3><a href="/berita-details/{{ $berita->id }}">
                                            {{ Str::limit($berita->title, 39) }}</a>
                                    </h3>
                                    <p>{!! Str::limit($berita->description, 40) !!}
                                        @if (strlen(strip_tags($berita->description)) > 50)
                                        <br><a href="/berita-details/{{ $berita->id }}"
                                            class="btn rounded btn-dark mt-3">Read
                                            More</a>
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
</div>

<div class="section pt-12 pb-9 bg-gray">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="progress-wraper group-progressbar">
                    <div class="block-progressbar wow fadeInUp">
                        <i class="pe-7s-tools"></i>
                        <div class="content">
                            <h3 class="progress-title">Projects Experiences</h3>
                            <div class="progresswrap">
                                <div role="progressbar" data-transitiongoal="90" class="progressbar"></div>
                            </div>
                        </div>
                    </div>
                    <div class="block-progressbar wow fadeInUp">
                        <i class="pe-7s-study"></i>
                        <div class="content">
                            <h3 class="progress-title">Performances</h3>
                            <div class="progresswrap">
                                <div role="progressbar" data-transitiongoal="90" class="progressbar"></div>
                            </div>
                        </div>
                    </div>
                    <div class="block-progressbar wow fadeInUp">
                        <i class="pe-7s-tools"></i>
                        <div class="content">
                            <h3 class="progress-title">Services</h3>
                            <div class="progresswrap">
                                <div role="progressbar" data-transitiongoal="90" class="progressbar"></div>
                            </div>
                        </div>
                    </div>
                    <div class="block-progressbar wow fadeInUp">
                        <i class="pe-7s-users"></i>
                        <div class="content">
                            <h3 class="progress-title">Clients</h3>
                            <div class="progresswrap">
                                <div role="progressbar" data-transitiongoal="90" class="progressbar"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="offset-lg-1 col-lg-5">
                <div class="mt-5 d-block d-lg-none d-xl-none"></div>
                <h2 class="section-title fz-24 fw-normal mb-1">OUR EXPERTISE</h2>
                <ul class="heli-listing">
                    <li>Contruction</li>
                    <li>Electrical and Controll</li>
                    <li>Field Services</li>
                    <li>Fabrication</li>
                    <li>Hydraulic System (HPU)</li>
                    <li>etc ...</li>
                </ul>
            </div>
        </div>
    </div>
</div>
<div class="section section-bg-2 pt-10 pb-10">
    <div class="bg-overlay"></div>
    <div class="container">
        <div class="row">
            <div class="col-sm-6 col-lg-offset-0 col-lg-3 col-md-offset-0 col-md-3 col-sm-offset-0 col-xs-6">
                <div class="counter text-center white">
                    <div class="counter-icon">
                        <i class="pe-7s-study"></i>
                    </div>
                    <div class="counter-content">
                        <h5 class="counter-desc white">PERFORMANCE</h5>
                        <h2 class="counter-digit white" data-from="0" data-to="503" data-speed="5000">503
                        </h2>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-offset-0 col-lg-3 col-md-offset-0 col-md-3 col-sm-offset-0 col-xs-6">
                <div class="counter text-center white">
                    <div class="counter-icon">
                        <i class="pe-7s-portfolio"></i>
                    </div>
                    <div class="counter-content">
                        <h5 class="counter-desc white">PROJECTS</h5>
                        <h2 class="counter-digit white" data-from="0" data-to="75" data-speed="5000">75</h2>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-offset-0 col-lg-3 col-md-offset-0 col-md-3 col-sm-offset-0 col-xs-6">
                <div class="counter text-center white">
                    <div class="counter-icon">
                        <i class="pe-7s-mouse"></i>
                    </div>
                    <div class="counter-content">
                        <h5 class="counter-desc white">WORKING DAYS</h5>
                        <h2 class="counter-digit white" data-from="0" data-to="250" data-speed="5000">250
                        </h2>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-offset-0 col-lg-3 col-md-offset-0 col-md-3 col-sm-offset-0 col-xs-6">
                <div class="counter no-border text-center white">
                    <div class="counter-icon">
                        <i class="pe-7s-users"></i>
                    </div>
                    <div class="counter-content">
                        <h5 class="counter-desc white">CLIENTS</h5>
                        <h2 class="counter-digit white" data-from="0" data-to="34" data-speed="5000">
                            34</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="section pt-10 pb-10">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="text-center">
                    <h1 class="section-title-bold mb-0">PORTFOLIO</h1>
                    <h2 class="section-title fz-16 fw-normal ls-16 mb-8">RECENT PROJECTS</h2>
                </div>

                <div class="tm-grid-wrapper" data-type="masonry" data-xs-columns="1" data-sm-columns="2"
                    data-lg-columns="3" data-gutter="30">

                    <div class="tm-grid has-animation">
                        <div class="grid-sizer"></div>
                        @foreach ($projects as $project)
                        <div class="portfolio-item grid-item masonry-item">
                            <div class="media">
                                @php $images = json_decode($project->image) @endphp
                                @foreach ($images as $img)
                                <img src="{{ asset("storage/".$img) }}" alt="projects"
                                    style="height:330px; width:auto;" />
                                <div class="overlay-wrapper">
                                    <div class="overlay"></div>
                                    <div class="popup">
                                        <div class="popup-inner">
                                            <a class="prettyphoto" data-rel="prettyPhoto[gallery]"
                                                href="{{ asset("storage/".$img) }}">
                                                <i class="pe-7s-search"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            <div class="content">
                                <h3>
                                    <a href="/experiences-details/{{ $project->id }}">
                                       <u> {{ Str::limit($project->title, 40) }}</u>
                                    </a>
                                </h3>
                                {{-- <div class="cate"><a href="#">{!! Str::limit($project->description, 120) !!}</a></div> --}}
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                <div class="mt-4 text-center">
                    <a href="/experiences" class="btn btn-rounded btn-bg-dark"><span>VIEW ALL PROJECTS</span></a>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="section section-bg-3 pt-10 pb-10">
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <div class="project-carousel">
                    @foreach ($performances as $performance)
                    <div class="item row">
                        <div class="col-md-6">
                            <img src="{{ asset("storage/".$performance->image) }}" alt="performances"
                                style="height:540px; width:540px;" />
                        </div>
                        <div class="col-md-6">
                            <h2 class="title text-uppercase"><b>OUR</b>PERFORMANCES</h2>
                            <div class="content">
                                <h2 class="entry-title">
                                    <a class="white text-uppercase"
                                        href="#">{{ Str::limit($performance->title, 40) }}</a>
                                </h2>
                                <p class="terms">
                                    <span>{!! $performance->list !!}</span>
                                </p>
                            </div>
                        </div>
                    </div>

                    @endforeach
                </div>
            </div>

        </div>
    </div>
</div>

<div class="section bg-dark pt-10 pb-10">
    <div class="container">
        <div class="row">
            <div class="col-sm-12 col-md-6">
                <h2 class="section-title white pt-3 mb-2"><b>WHAT PEOPLE SAY</b></h2>
                <p class="white">
                    DIM has become the best services. Just read our actual customer reviews to understand
                    the reason.
                </p>
            </div>

            <div class="col-sm-12 col-lg-6 col-md-6 offset-xs-1 col-xs-10">
                <div class="mt-5 d-block d-lg-none d-xl-none"></div>
                <div class="testimonial-carousel dots-carousel">
                    @foreach ($clients as $say)
                    <div class="item">
                        <div class="quote">
                            {!! Str::limit($say->said, 120) !!}
                        </div>
                        <img src="{{ asset("storage/".$say->image) }}" alt="image" style="height:80px; width:80px;" />
                        <div class="author">
                            <span class="white">{{ $say->name }}</span>
                            <span class="white">{{ $say->company }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<div class="section bg-gray pt-8 pb-8">
    <div class="container">
        <div class="row">
            <div class="col-sm-12 col-lg-4 col-md-4">
                <h2 class="section-title fz-24 mt-1 mb-2 text-center-xs"><b>SUBSCRIBE</b>NOW</h2>
            </div>
            <div class="col-sm-12 col-lg-8 col-md-8">
                <form class="newsletter-form text-center-xs">
                    <input type="email" name="EMAIL" placeholder="Your email address" class="text-center-xs mb-1" />
                    <a href="mailto:cs@dim.co.id?subject = Feedback&body = Message"
                        class="btn btn-rounded btn-bg-dark btn-large mb-2">
                        subscribe
                    </a>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="section pt-4 pb-4">
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <div class="client-carousel drag-carousel" data-auto-play="true" data-desktop="6" data-laptop="4"
                    data-tablet="3" data-mobile="1">
                    @foreach ($clients as $client)
                    <div class="item text-center">
                        <img src="{{ asset('storage/'.$client->image) }}" alt="" />
                        <div class="overlay-wrapper">
                            <div class="overlay"></div>
                            <div class="text">
                                <div class="text-inner">{{ $client->name }}</div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>


@endsection
