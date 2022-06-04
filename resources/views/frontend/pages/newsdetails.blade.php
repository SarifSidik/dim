@extends('frontend.layouts.master')
@section('contents')
<div class="section section-cover section-bg-54 pt-9 pb-6">
    <div class="container">
        <div class="row">
            <div class="col-lg-5">
                <div class="breadcrumb">
                    <ul class="bread_crumb">
                        <li><a href="/">Home</a></li>
                        <li>News Details </li>
                    </ul>
                </div>
                <h2 class="fz-32 mb-3 black"><b>News</b> Details</h2>
            </div>
        </div>
    </div>
</div>
<div class="section mt-8">
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <div class="blog-item style-3 mb-0">
                    <div class="post-thumb">
                        <div class="dates">
                            <div>
                                <span class="date">{{ date('d') }}</span>
                                <span class="month">{{ date('M') }}</span>
                                <span class="year">{{ date('y') }}</span>
                            </div>
                        </div>
                        <img src="{{ asset("storage/".$newsdetails->image) }}" alt="" />
                    </div>
                    <div class="entry-meta">
                        <div class="container row">
                            <div class="info col-lg-10 col-md-9">
                                <span class="author vcard"><i class="fa fa-user"></i> Posted by admin</span>
                            </div>
                            <div class="share col-lg-2 col-md-3">
                                <span><a target="_blank" href="#"><i class="fa fa-facebook"></i></a></span>
                                <span><a target="_blank" href="#"><i class="fa fa-twitter"></i></a></span>
                                <span><a target="_blank" href="#"><i class="fa fa-google-plus"></i></a></span>
                            </div>
                        </div>
                    </div>
                    <div class="entry-header">
                        <h2 class="entry-title">{{ $newsdetails->title }}</h2>
                    </div>
                    <div class="entry-content mb-6">
                        <p> {!! $newsdetails->description !!}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection