@extends('master')

@section('title', 'About Us')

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
    <!-- servicesFetaureBlock -->
    <section class="aboutBlock bgWhite">
        <div class="container">
            <div class="row">
                <div class="col-xs-12 col-sm-4 col-md-5">
                    <div class="slickSlider testimonial-carousel testimonialSlider">
                        <div>
                            <!-- testimonialColumn -->
                            <article class="testimonialColumn text-center">
                                <img src="{{ asset('storage/about/' . $about->image) }}" alt="image description" class="img-responsive">
                            </article>
                        </div>
                        <div>
                            <!-- testimonialColumn -->
                            <article class="testimonialColumn text-center">
                                <img src="web/images/img61.jpg" alt="image description" class="img-responsive">
                            </article>
                        </div>
                        <div>
                            <!-- testimonialColumn -->
                            <article class="testimonialColumn text-center">
                                <img src="web/images/img61.jpg" alt="image description" class="img-responsive">
                            </article>
                        </div>
                        <div>
                            <!-- testimonialColumn -->
                            <article class="testimonialColumn text-center">
                                <img src="web/images/img61.jpg" alt="image description" class="img-responsive">
                            </article>
                        </div>
                        <div>
                            <!-- testimonialColumn -->
                            <article class="testimonialColumn text-center">
                                <img src="web/images/img61.jpg" alt="image description" class="img-responsive">
                            </article>
                        </div>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-8 col-md-7">
                    <h3 class="fontNeuron fwBold text-capitalize">{!! $about->title !!}</h3>
                    <p>{!! $about->description !!} </p>
                </div>
            </div>
        </div>
    </section>
    <!-- servicesFetaureBlock -->
    <section class="servicesFetaureBlock container">
        <h1 class="fontNeuron blockH text-uppercase"><span class="bdrBottom">OUR</span> <span class="textSecondary">SERVICE</span></h1>
        <!-- servicesFetauresList -->
        <ul class="servicesFetauresList list-unstyled text-center">
            <li>
                <a href="#">
                    <span class="icnHolder roundedCircle"><i class="fi flaticon-house"></i></span>
                    <h2 class="fontNeuron text-capitalize">Saling Service</h2>
                </a>
            </li>
            <li>
                <a href="#">
                    <span class="icnHolder roundedCircle"><i class="fi flaticon-rent"></i></span>
                    <h2 class="fontNeuron text-capitalize">Renting Service</h2>
                </a>
            </li>
            <li>
                <a href="#">
                    <span class="icnHolder roundedCircle"><i class="fi flaticon-list"></i></span>
                    <h2 class="fontNeuron text-capitalize">Property Listing</h2>
                </a>
            </li>
            <li>
                <a href="#">
                    <span class="icnHolder roundedCircle"><i class="fi flaticon-house-1"></i></span>
                    <h2 class="fontNeuron text-capitalize">Property Management</h2>
                </a>
            </li>
        </ul>
    </section>
    <!-- ourAgentBlock -->
    <section class="bgWhite ourAgentBlock">
        <div class="container">
            <h1 class="fontNeuron blockH text-uppercase"><span class="bdrBottom">OUR</span> <span class="textSecondary">TEAM</span></h1>
            <div class="row">
                <!-- profilesSlider -->
                <div class="four-slider slickSlider profilesSlider">
                    @foreach($team as $member)
                    <div>
                        <div class="col-xs-12">
                            <!-- profileColumn -->
                            <article class="profileColumn hasOver">
                                <div class="aligncenter">
                                    <a href="agent-detail.html">
                                        <img src="{{ asset('storage/team/' . $member->image) }}" alt="Member Image">
                                    </a>
                                </div>
                                <div class="textWrap">
                                    <h2 class="fontNeuron text-capitalize"><a href="agent-detail.html">{!! $member->first_name !!} {!! $member->last_name !!}</a></h2>
                                    <h3 class="fwNormal text-capitalize">{!! $member->description !!}</h3>
                                    <div class="collapseWrap">
                                        <!-- profileColumnSocial -->
                                        <ul class="list-unstyled socialNetworks profileColumnSocial">
                                            <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                            <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                            <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                            <li><a href="#"><i class="fab fa-google"></i></a></li>
                                        </ul>
                                    </div>
                                </div>
                            </article>
                        </div>
                    </div>
                    @endforeach

                </div>
            </div>
        </div>
    </section>
    <!-- sponsorsBlock -->
    <section class="container sponsorsBlock">
        <h1 class="fontNeuron blockH text-uppercase"><span class="bdrBottom">OUR</span> <span class="textSecondary">PARTNERS</span></h1>
        <!-- LogosCarousel -->
        <div class="logos-slider slickSlider LogosCarousel">
            <div>
                <!-- logoColumn -->
                <div class="logoColumn">
                    <a href="#">
                        <img src="web/images/sponsor01.png" alt="helsinki">
                    </a>
                </div>
            </div>
            <div>
                <!-- logoColumn -->
                <div class="logoColumn">
                    <a href="#">
                        <img src="web/images/sponsor02.png" alt="norway">
                    </a>
                </div>
            </div>
            <div>
                <!-- logoColumn -->
                <div class="logoColumn">
                    <a href="#">
                        <img src="web/images/sponsor03.png" alt="lars grondahl">
                    </a>
                </div>
            </div>
            <div>
                <!-- logoColumn -->
                <div class="logoColumn">
                    <a href="#">
                        <img src="web/images/sponsor04.png" alt="kirsten">
                    </a>
                </div>
            </div>
            <div>
                <!-- logoColumn -->
                <div class="logoColumn">
                    <a href="#">
                        <img src="web/images/sponsor05.png" alt="only oslo">
                    </a>
                </div>
            </div>
            <div>
                <!-- logoColumn -->
                <div class="logoColumn">
                    <a href="#">
                        <img src="web/images/sponsor02.png" alt="norway">
                    </a>
                </div>
            </div>
            <div>
                <!-- logoColumn -->
                <div class="logoColumn">
                    <a href="#">
                        <img src="web/images/sponsor03.png" alt="lars grondahl">
                    </a>
                </div>
            </div>
            <div>
                <!-- logoColumn -->
                <div class="logoColumn">
                    <a href="#">
                        <img src="web/images/sponsor04.png" alt="kirsten">
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection