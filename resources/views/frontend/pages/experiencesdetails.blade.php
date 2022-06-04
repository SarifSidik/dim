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
                <h2 class="fz-32 mb-3 black"><b>Experiences Details</b></h2>
            </div>
        </div>
    </div>
</div>
<div class="section mb-2 mt-6">
    <div class="container">
        <div class="row">
            <div class="images-carousel drag-carousel" data-auto-play="true" data-desktop="1" data-laptop="1"
                data-tablet="1" data-mobile="1">
                @php $images = json_decode($experiencesdetails->image) @endphp
                @foreach ($images as $img)
                <div class="item">
                    <img alt="" src="{{ asset('storage/'.$img) }}" />
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
<div class="section bg-gray pt-8 pb-8">
    <div class="container">
        <div class="row">
            <div class="col-sm-8">
                <h2 class="fz-24 mb-2">ABOUT THE PROJECT {{ $experiencesdetails->title }}</h2>
                <p>{!! $experiencesdetails->description !!}.</p>

                <div class="entry-footer">
                    TAGS: <a
                        href="/experiences-list/{{ $experiencesdetails->Category->title }}">{{ $experiencesdetails->Category->title }}</a>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="portfolio-info">
                    <ul>
                        <li><span>Date:</span> {{ date('M') }} {{ date('d') }}, {{ date('y') }}</li>
                        <li><span>Client:</span> {{ $experiencesdetails->client }}.</li>
                        <li>
                            <div class="share">
                                <span>Share: </span>
                                <a class="social" target="_blank" href="#"><i class="fa fa-facebook"></i></a>
                                <a class="social" target="_blank" href="#"><i class="fa fa-twitter"></i></a>
                                <a class="social" target="_blank" href="#"><i class="fa fa-google-plus"></i></a>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>


@endsection
