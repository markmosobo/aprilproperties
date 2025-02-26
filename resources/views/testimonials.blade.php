@extends('master')

@section('title', 'Testimonials')

@section('content')
    <!-- propertyIntroBlock -->
    <section class="propertyIntroBlock style2">
        <!-- propertyIntroImageSlider -->
        <div class="slick-fade slickSlider introSlider propertyIntroImageSlider">
            <div>
                <span class="bgCover elemenBlock introSlide" style="background-image: url(images/img62.jpg);"></span>
            </div>
        </div>
        <!-- propertyIntroCaption -->
        <div class="container propertyIntroCaption textWhite">
            <div class="align">
                <div class="row alignEnd">
                    <div class="col-xs-12 col col-sm-8">
                        <!-- breadcrumb -->
                        <ol class="breadcrumb breadcrumb1">
                            <li><a href="/">Home</a></li>
                            <li class="active">@yield('title')</li>
                        </ol>
                        <h1 class="fontNeuron textWhite">@yield('title')</h1>
                    </div>
                    <div class="col-xs-12 col-sm-4 justify-end">
                        <!-- captionActionsList -->
                        <ul class="list-unstyled captionActionsList w100">
                            <li class="hasOver">
                                <a href="#">
                                    <i class="fi flaticon-share"></i>
                                </a>
                                <!-- postColumnSocial -->
                                <ul class="list-unstyled socialNetworks postColumnSocial">
                                    <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                    <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                    <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                    <li><a href="#"><i class="fab fa-google"></i></a></li>
                                </ul>
                            </li>
                            <li><a href="#"><i class="fi flaticon-printer"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="testimonilasBlock testimonilas2">
        <div class="container">
            <h1 class="fontNeuron blockH text-uppercase"><span class="bdrBottom">OUR</span> <span class="textSecondary">Testimonials</span></h1>
            <div class="row">
                <div class="col-xs-12 col-md-12">
                    <!-- testimonialSlider -->
                    <div class="slickSlider testimonial-carousel2 testimonialSlider">
                        @foreach($testimonials as $testimonial)
                        <div>
                            <!-- testimonialColumn -->
                            <article class="testimonialColumn text-center">
                                <div class="aligncenter roundedCircle">
                                    <a href="#">
                                        <img src="{{ asset('storage/testimonials/' . $testimonial->image) }}" class="roundedCircle" alt="image description">
                                    </a>
                                </div>
                                <h2 class="fontNeuron"><a href="#">{!! $testimonial->name !!}</a></h2>
                                <p><em>{!! $testimonial->content !!}</em></p>
                            </article>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection