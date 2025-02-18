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
                            <li><a href="#">Home</a></li>
                            <li><a href="#">Pages</a></li>
                            <li class="active">About</li>
                        </ol>
                        <h1 class="fontNeuron textWhite">About</h1>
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
                        <div>
                            <!-- testimonialColumn -->
                            <article class="testimonialColumn text-center">
                                <img src="web/images/img61.jpg" alt="image description" class="img-responsive">
                            </article>
                        </div>
                    </div>
                </div>
                <div class="col-xs-12 col-sm-8 col-md-7">
                    <h3 class="fontNeuron fwBold text-capitalize">We are LemanHouse Real Estate.</h3>
                    <p>Ut euismod ultricies sollicitudin. Curabitur sed dapibus nulla. Nulla eget iaculis lectus. Mauris ac maximus neque. Nam in mauris quis libero sodales eleifend. Morbi varius, nulla sit amet rutrum elementum, est elit finibus tellus, ut tristique elit risus at metus. Sed fermentum, lorem vitae efficitur imperdiet, neque velit tristique turpis, et iaculis mi tortor finibus turpis.</p>
                    <p>Donec luctus lacinia sem potenti aptent est platea, orci tortor dui fringilla curae varius tempor, rhoncus commodo sapien auctor himenaeos laoreet maecenas tempor venenatis accumsan lacinia congue dolor laoreet, ut nostra nulla nunc aptent dolor quisque, lorem sociosqu nunc convallis curabitur faucibus.</p>
                    <p>Ornare sagittis ante erat nec ultricies amet aenean netus sodales at, amet vehicula quis vel platea mattis vel felis hendrerit ad, at rhoncus tortor habitasse venenatis etiam senectus erat sit varius proin ligula lectus mi accumsan curabitur orci varius justo nec elit.</p>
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
            <h1 class="fontNeuron blockH text-uppercase"><span class="bdrBottom">OUR</span> <span class="textSecondary">AGENT</span></h1>
            <div class="row">
                <!-- profilesSlider -->
                <div class="four-slider slickSlider profilesSlider">
                    <div>
                        <div class="col-xs-12">
                            <!-- profileColumn -->
                            <article class="profileColumn hasOver">
                                <div class="aligncenter">
                                    <a href="agent-detail.html">
                                        <img src="web/images/img14.jpg" alt="Veronica Green Sales Executive">
                                    </a>
                                </div>
                                <div class="textWrap">
                                    <h2 class="fontNeuron text-capitalize"><a href="agent-detail.html">Veronica Green</a></h2>
                                    <h3 class="fwNormal text-capitalize">Sales Executive</h3>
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
                    <div>
                        <div class="col-xs-12">
                            <!-- profileColumn -->
                            <article class="profileColumn hasOver">
                                <div class="aligncenter">
                                    <a href="agent-detail.html">
                                        <img src="web/images/img15.jpg" alt="Guti Salvio Real Estate Broker">
                                    </a>
                                </div>
                                <div class="textWrap">
                                    <h2 class="fontNeuron text-capitalize"><a href="agent-detail.html">Guti Salvio</a></h2>
                                    <h3 class="fwNormal text-capitalize">Real Estate Broker</h3>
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
                    <div>
                        <div class="col-xs-12">
                            <!-- profileColumn -->
                            <article class="profileColumn hasOver">
                                <div class="aligncenter">
                                    <a href="agent-detail.html">
                                        <img src="web/images/img16.jpg" alt="Elenia Jesse Selling Agent">
                                    </a>
                                </div>
                                <div class="textWrap">
                                    <h2 class="fontNeuron text-capitalize"><a href="agent-detail.html">Elenia Jesse</a></h2>
                                    <h3 class="fwNormal text-capitalize">Selling Agent</h3>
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
                    <div>
                        <div class="col-xs-12">
                            <!-- profileColumn -->
                            <article class="profileColumn hasOver">
                                <div class="aligncenter">
                                    <a href="agent-detail.html">
                                        <img src="web/images/img17.jpg" alt="Emmy Ramos Buying Agent">
                                    </a>
                                </div>
                                <div class="textWrap">
                                    <h2 class="fontNeuron text-capitalize"><a href="agent-detail.html">Emmy Ramos</a></h2>
                                    <h3 class="fwNormal text-capitalize">Buying Agent</h3>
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
                    <div>
                        <div class="col-xs-12">
                            <!-- profileColumn -->
                            <article class="profileColumn hasOver">
                                <div class="aligncenter">
                                    <a href="agent-detail.html">
                                        <img src="web/images/img14.jpg" alt="Veronica Green Sales Executive">
                                    </a>
                                </div>
                                <div class="textWrap">
                                    <h2 class="fontNeuron text-capitalize"><a href="agent-detail.html">Veronica Green</a></h2>
                                    <h3 class="fwNormal text-capitalize">Sales Executive</h3>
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
                    <div>
                        <div class="col-xs-12">
                            <!-- profileColumn -->
                            <article class="profileColumn hasOver">
                                <div class="aligncenter">
                                    <a href="agent-detail.html">
                                        <img src="web/images/img15.jpg" alt="Guti Salvio Real Estate Broker">
                                    </a>
                                </div>
                                <div class="textWrap">
                                    <h2 class="fontNeuron text-capitalize"><a href="agent-detail.html">Guti Salvio</a></h2>
                                    <h3 class="fwNormal text-capitalize">Real Estate Broker</h3>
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
                    <div>
                        <div class="col-xs-12">
                            <!-- profileColumn -->
                            <article class="profileColumn hasOver">
                                <div class="aligncenter">
                                    <a href="agent-detail.html">
                                        <img src="web/images/img16.jpg" alt="Elenia Jesse Selling Agent">
                                    </a>
                                </div>
                                <div class="textWrap">
                                    <h2 class="fontNeuron text-capitalize"><a href="agent-detail.html">Elenia Jesse</a></h2>
                                    <h3 class="fwNormal text-capitalize">Selling Agent</h3>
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
                    <div>
                        <div class="col-xs-12">
                            <!-- profileColumn -->
                            <article class="profileColumn hasOver">
                                <div class="aligncenter">
                                    <a href="agent-detail.html">
                                        <img src="web/images/img17.jpg" alt="Emmy Ramos Buying Agent">
                                    </a>
                                </div>
                                <div class="textWrap">
                                    <h2 class="fontNeuron text-capitalize"><a href="agent-detail.html">Emmy Ramos</a></h2>
                                    <h3 class="fwNormal text-capitalize">Buying Agent</h3>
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
    <!-- signupFormAside -->
    <form action="#" class="bgWhite signupFormAside">
        <div class="container signupFormAsideHolder">
            <span class="icnAbsolute elemenBlock fi flaticon-message"></span>
            <div class="col-xs-12 col-md-offset-2 col-md-6">
                <h3 class="fontNeuron textSecondary">Sign up for our newsletter.</h3>
                <p>Lorem molestie odio. Interdum et malesuada fames ac ante ipsum primis in faucibus.</p>
            </div>
            <div class="col-xs-12 col-md-4">
                <div class="form-group">
                    <input type="email" id="email" class="form-control elemenBlock" placeholder="Your email">
                    <button type="button" class="buttonReset fi flaticon-navigation"></button>
                </div>
            </div>
        </div>
    </form>
@endsection