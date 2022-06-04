@extends('frontend.layouts.master')
@section('contents')

<div class="section section-cover section-bg-54 pt-9 pb-6">
    <div class="container">
        <div class="row">
            <div class="col-lg-5">
                <div class="breadcrumb">
                    <ul class="bread_crumb">
                        <li><a href="/">Home</a></li>
                        <li>About Us</li>
                    </ul>
                </div>
                <h2 class="fz-32 mb-3 black"><b>About</b> Us </h2>
            </div>
        </div>
    </div>
</div>

<div class="section section-cover section-bg-50 pt-10 pb-10">
    <div class="container">
        <div class="row">
            <div class="col-lg-5">
                <h2 class="fz-48 mb-3" style="color: white;">PT DAYA<br /><b>INOVASI</b> MANDIRI</h2>
                <p style="color: white;">Provide Service and Maintenance for rotating equipment such as: Gas Turbine,
                    Steam Turbine,
                    Centrifugal pump,
                    Centrifugal Compressor and Other turbomachinery...</p>
            </div>
        </div>
    </div>
</div>
<div class="section pt-10 pb-10">
    <div class="container">
        @foreach ($abouts as $tentang)
        <div class="row">
            <div class="col-sm-12 mt-3">
                <h2 class="fz-32 mb-2"><b>WHO</b> WE ARE</h2>
                <p>{!! $tentang->description !!}.</p>
                <a href="/download-zip" class="btn btn-rounded btn-dark mb-2"><span>Download Company
                        Profiles</span></a><br />
                <div class="mb-2 d-block d-md-block d-lg-none"></div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-6 mt-3">
                <h2 class="section-title fz-24 fw-normal mb-1"><b>OUR </b>VISI</h2>
                <p>{!! $tentang->visi !!}</p>
                <div class="mb-2 d-block d-md-block d-lg-none"></div>
            </div>

            <div class="col-sm-6 mt-3">
                <h2 class="section-title fz-24 fw-normal mb-1"><b>OUR </b>MISI</h2>
                <ul class="heli-listing">
                    @foreach (explode(',',$tentang->misi) as $item)
                    <li>{{$item }}</li>
                    @endforeach
                </ul>
                <div class="mb-2 d-block d-md-block d-lg-none"></div>
            </div>

            <div class="col-sm-12 mt-3">
                <h2 class="section-title fz-24 fw-normal mb-1"><b>OUR </b> MOTO</h2>
                <p>{{ $tentang->moto }}.</p>
                <div class="mb-2 d-block d-md-block d-lg-none"></div>
            </div>
        </div>
        <div class="section mt-6">
            <div class="container">
                <div class="row">
                    <div class="col-sm-12">
                        <h2 class="section-title fz-24 fw-normal mb-3 text-center"><b>Structure </b> Organization</h2>
                        <img class="mb-2" alt="" src="{{ asset("storage/".$tentang->strukture) }}"
                            style="height:540px; width:1200px;" />
                    </div>
                </div>
            </div>
        </div>

        <div class="section mt-6">
            <div class="container">
                <div class="row">
                    <div class="col-sm-12">
                        <h2 class="section-title fz-24 fw-normal mb-3 text-center"><b>OUR </b>Legality </h2>
                        <img class="mb-2" alt="" src="{{ asset("storage/".$tentang->legality) }}"
                            style="height:540px; width:1200px;" />
                    </div>
                </div>
            </div>
        </div>
        @endforeach


        <div class="section pt-10 pb-10">
            <div class="container">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="text-center">
                            <h2 class="section-title fz-24 fw-normal mb-3 text-center"><b>OUR </b> PERFORMANCE
                            </h2>
                        </div>
                        <div class="service-carousel navi-carousel" data-auto-play="true" data-desktop="1"
                            data-laptop="1" data-tablet="1" data-mobile="1">
                            @foreach ($performances as $item)
                            <div class="service-item row">
                                <div class="col-md-6 p-0">
                                    <img src="{{ asset("storage/".$item->image) }}" alt=""
                                        style="height:540px; width:540px;" />
                                </div>
                                <div class="col-md-6 p-6">
                                    <div class="title white">{{ Str::limit($item->title, 50) }}</div>
                                    <div class="content">
                                        {!! Str::limit($item->description, 120) !!}
                                    </div>
                                    <ul class="heli-listing mt-4">
                                        {!! $item->list !!}
                                    </ul>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="section pt-4 pb-4">
            <div class="container">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="client-carousel drag-carousel" data-auto-play="true" data-desktop="6"
                            data-laptop="4" data-tablet="3" data-mobile="1">
                            @foreach ($clients as $client)
                            <div class="item text-center">
                                <img src="{{ asset('storage/'.$client->image) }}" alt="" />
                                <div class="overlay-wrapper">
                                    <div class="overlay"></div>
                                    <div class="text">
                                        <div class="text-inner">{{ $client->name }}-{{ $client->id+1 }}</div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection