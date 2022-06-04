@extends('frontend.layouts.master')
@section('contents')

<div class="section section-cover section-bg-54 pt-9 pb-6 mb-4">
    <div class="container">
        <div class="row">
            <div class="col-lg-5">
                <div class="breadcrumb">
                    <ul class="bread_crumb">
                        <li><a href="/">Home</a></li>
                        <li>Services Us</li>
                    </ul>
                </div>
                <h2 class="fz-32 mb-3 black"><b>Services</b> Us</h2>
            </div>
        </div>
    </div>
</div>
<div class="section mb-10">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-12">
                <div class="tm-grid-wrapper" data-type="masonry" data-xs-columns="1" data-sm-columns="2"
                    data-lg-columns="3" data-gutter="30">
                    <div class="tm-grid has-animation">
                        <div class="grid-sizer"></div>
                        @foreach ($services as $item)
                        <div class="service-item style-2 mb-6 grid-item masonry-item">
                            <img src="{{ asset("storage/".$item->image) }}" alt="image" />
                            <div class="service-content">
                                <h3 class="title"><a>{{ Str::limit($item->title, 39) }}</a></h3>
                                <p>{!! Str::limit($item->description, 60) !!}</p>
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
