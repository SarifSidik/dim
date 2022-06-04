@extends('frontend.layouts.master')
@section('contents')
<div class="section section-cover section-bg-54 pt-9 pb-6">
    <div class="container">
        <div class="row">
            <div class="col-lg-5">
                <div class="breadcrumb">
                    <ul class="bread_crumb">
                        <li><a href="/">Home</a></li>
                        <li>Experiences Us</li>
                    </ul>
                </div>
                <h2 class="fz-32 mb-3 black"><b>Experiences List</b></h2>
            </div>
        </div>
    </div>
</div>
<div class="section mb-10 mt-6">
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <div class="tm-grid-wrapper" data-type="masonry" data-xs-columns="1" data-sm-columns="2"
                    data-lg-columns="3" data-gutter="10">
                    <div class="tm-grid has-animation">
                        <div class="grid-sizer"></div>
                        @foreach ($experienceslist->Projects as $item)
                        <div class="portfolio-item grid-item masonry-item">
                            <div class="media">
                                @php $images = json_decode($item->image) @endphp
                                <img src="{{ asset("storage/".$images[0]) }}" alt="experienceslist"
                                    style="height:345px; width:414px;" />
                                <div class="overlay-wrapper">
                                    <div class="overlay"></div>
                                    <div class="popup">
                                        <div class="popup-inner">
                                            <a class="prettyphoto" data-rel="prettyPhoto[gallery]"
                                                href="{{ asset("storage/".$images[0]) }}">
                                                <i class="pe-7s-search"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="content">
                                <h3><a href="/experiences-details/{{ $item->id }}"><u>{{ $item->title }}</u></a>
                                </h3>
                                <div class="cate"><a href="#"></a></div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
