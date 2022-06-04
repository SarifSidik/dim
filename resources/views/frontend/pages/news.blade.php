@extends('frontend.layouts.master')
@section('contents')
<div class="section section-cover section-bg-54 pt-9 pb-6">
    <div class="container">
        <div class="row">
            <div class="col-lg-5">
                <div class="breadcrumb">
                    <ul class="bread_crumb">
                        <li><a href="/">Home</a></li>
                        <li>News </li>
                    </ul>
                </div>
                <h2 class="fz-32 mb-3 black"><b>News</b></h2>
            </div>
        </div>
    </div>
</div>

<div class="section bg-gray pt-10 pb-10">
    <div class="container">
        <div class="row">
            <div class="col-lg-9">
                <div class="row">
                    @foreach ($news as $item)
                    <div class="col-lg-6 col-md-6">
                        <div class="blog-item style-1 mb-3">
                            <div class="blog-item-wrapper">
                                <div class="media-wrapper">
                                    <div class="media">
                                        <img src="{{ asset("storage/".$item->image) }}" alt="news"
                                            style="height:306px; width:407px;" />
                                    </div>
                                    <div class="overlay-wrapper">
                                        <div class="overlay"></div>
                                        <div class="popup">
                                            <a class="prettyphoto" data-rel="prettyPhoto[gallery]"
                                                href="{{ asset("storage/".$item->image) }}">
                                                <i class="pe-7s-search"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="content">
                                    <div class="cate">
                                        {{ date('M') }} {{ date('d') }}, {{ date('y') }} / <a href="#">News</a>
                                    </div>
                                    <h3><a href="/berita-details/{{ $item->id }}">
                                            {{ Str::limit($item->title, 39) }}</a>
                                    </h3>
                                    <p>{!! Str::limit($item->description, 40) !!}
                                        @if (strlen(strip_tags($item->description)) > 50)
                                        <br><a href="/berita-details/{{ $item->id }}"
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

                <div class="pagination text-center">
                    {{-- <a class="prev page-numbers" href="#">← Previous</a> --}}
                    {{ $news->links() }}
                    {{-- <a class="next page-numbers" href="#">Next →</a> --}}
                </div>

            </div>

            <div class="col-lg-3">
                <div class="sidebar">
                    <div class="widget widget-recent-entries">
                        <h3 class="widget-title">Recent Posts</h3>
                        <?php $count = 0; ?>
                        @foreach ($news as $listnews)
                        <?php if($count == 10) break; ?>
                        <ul>
                            <li>
                                <a
                                    href="/berita-details/{{ $listnews->id }}">{{ Str::limit($listnews->title, 15) }}</a><br>
                                <span class="post-date">{{ date('m') }} {{ date('d') }}, {{ date('y') }}</span>
                            </li>
                        </ul>
                        <?php $count++; ?>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection