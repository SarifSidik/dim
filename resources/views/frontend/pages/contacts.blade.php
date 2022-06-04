@extends('frontend.layouts.master')
@section('contents')
<div class="section section-cover section-bg-54 pt-9 pb-6">
    <div class="container">
        <div class="row">
            <div class="col-lg-5">
                <div class="breadcrumb">
                    <ul class="bread_crumb">
                        <li><a href="/">Home</a></li>
                        <li>Contact Us</li>
                    </ul>
                </div>
                <h2 class="fz-32 mb-3 black"><b>Contact</b> Us </h2>
            </div>
        </div>
    </div>
</div>
<div class="section pb-6 mt-6">
    <div class="container">
        <div class="row">
            <div class="col-sm-4">
                <i class="pe-7s-phone fz-30"></i>&nbsp;&nbsp;
                <span class="fz-24 pr-3">(62) 22 205 335 94</span>
            </div>
            <div class="col-sm-4">
                <i class="pe-7s-map-2 fz-30"></i>&nbsp;&nbsp;
                <span class="fz-24 pr-3">Jl.Padasuka No.252 Pasirlayung-Bandung</span>
            </div>
            <div class="col-sm-4">
                <i class="pe-7s-mail-open-file fz-30"></i>&nbsp;&nbsp;
                <span class="fz-24 pr-3"><a href="mailto:email@domain.com">cs@dim.co.id</a></span>
            </div>
        </div>
    </div>
</div>
<div class="section bg-gray mb-6">
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-6 p-0">
                <!--<div id="map" data-marker-image="{{ asset('assets/images/logo/dim.png') }}" height="20px" width="20px">-->
                <!--</div>-->
               <iframe src="https://www.google.com/maps/d/u/0/embed?mid=1o4PgqNwySaC3F4_uhBuMYfWi8J5dbMrC" width="640" height="480"></iframe>
            </div>
            <div class="col-lg-6">
                <div class="row">
                    <div class="col-lg-8 col-md-11 col-12 pt-7 pl-7 pb-7">
                        <h2 class="section-title fz-32 mb-3"><b>CONTACT</b> US</h2>
                        <form>
                            <div class="row">
                                <div class="col-md-6">
                                    <input type="text" name="your-name" value="" size="40" class="form-control"
                                        placeholder="Your name here">
                                </div>
                                <div class="col-md-6">
                                    <input type="email" name="your-email" value="" size="40" class="form-control"
                                        placeholder="Your email">
                                </div>
                                <div class="col-md-12">
                                    <input type="text" name="your-subject" value="" size="40" class="form-control"
                                        placeholder="Subject">
                                </div>
                                <div class="col-md-12">
                                    <textarea name="your-message" cols="40" rows="10" class="form-control"
                                        placeholder="Your message"></textarea>
                                </div>
                                <div class="col-md-12">
                                    <input type="submit" value="Send Message" class="form-submit">
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection