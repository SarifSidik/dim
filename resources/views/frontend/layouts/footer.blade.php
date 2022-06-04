<footer class="footer bg-gray">
    <div class="container">
        <div class="row">
            <div class="col-lg-7 col-md-12">
                <img src="{{ asset('assets/images/logo/dim.png') }}" alt="logo" height="41px" width="42px" />
                <img src="{{ asset('assets/images/logo/iso.png') }}" alt="logo"
                    style="height: 50px; width:auto; padding-left: 10px;" />
                <div class="office">
                    <p><i class="pe-7s-call"></i> (62) 22 205 335 94</p>
                    <p><i class="pe-7s-mail-open-file"></i> cs@dim.co.id</p>
                    <p><i class="pe-7s-map-2"></i> Jl.Padasuka No.252 Pasirlayung-Bandung</p>
                    <ul class="side-box-social-list">
                        <a href="#"><i class="fa fa-facebook"></i></a>
                        <a href="#"><i class="fa fa-instagram"></i></a>
                    </ul>
                </div>
                <div class="mb-5 d-block d-md-block d-lg-none"></div>
            </div>
            <div class="col-lg-2 col-md-6">
                <h3 class="widget-title uppercase">Company</h3>
                <ul class="menu">
                    <li><a href="/">Home</a></li>
                    <li><a href="/tentang-kami">About us</a></li>
                    <li><a href="/services">Services</a></li>
                    <li><a href="/berita">News</a></li>
                    <li><a href="/kontak">Contact Us</a></li>
                </ul>
                <div class="mb-5 d-block d-md-block d-lg-none"></div>
            </div>
            <div class="col-lg-3 col-md-6">
                <h3 class="widget-title uppercase">News</h3>
                <ul class="widget-recent-entries">
                    @foreach ($newsfooter as $item)
                    <li>
                        <a href="/berita-details/{{ $item->id }}">{{ Str::limit($item->title, 20) }}</a>
                    </li>
                    @endforeach

                </ul>
                <div class="mb-5 d-block d-md-block d-lg-none"></div>
            </div>
        </div>
    </div>
</footer>
<div class="copyright text-center">
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                Copyright &copy; {{ now()->year }}-
                All rights reserved | <a target="_blank" href="#">PT Daya Inovasi Mandiri(DIM)</a>
            </div>
        </div>
    </div>
</div>