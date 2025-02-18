@extends('master')

@section('title', 'Our Team')

@section('content')
    <!-- findFormBlock -->
    <form action="#" class="findFormBlock findFormBlock2 bgLightDark hasShadowTop offsetHeaderTop">
        <div class="container">
            <div class="row align-center d-flex">
                <div class="col-xs-12 col-sm-5 col-md-4 col-lg-5">
                    <div class="form-group">
                        <input type="text" class="form-control elemenBlock noBdr sizeMedium" placeholder="Enter address e.g. street, city and state or zip">
                    </div>
                </div>
                <div class="col-xs-12 col-sm-4 col-md-2">
                    <div class="form-group">
                        <i class="fi flaticon-target icnInput"></i>
                        <input type="text" class="form-control elemenBlock noBdr sizeMedium" placeholder="All Cities">
                    </div>
                </div>
                <div class="col-xs-12 col-sm-3 col-md-2">
                    <div class="form-group">
                        <select data-placeholder="All Areas" class="chosen-select noBdr sizeMedium">
                            <option value="1">All Areas</option>
                            <option value="2">All Areas</option>
                            <option value="2">All Areas</option>
                            <option value="2">All Areas</option>
                        </select>
                    </div>
                </div>
                <div class="col-xs-12 col-md-4 col-lg-3">
                    <div class="btnsWrap">
                        <!-- otherFeaturesOpener -->
                        <a class="btnPlus otherFeaturesOpener text-capitalize noTopBottom" role="button" data-toggle="collapse" href="#otherFeaturescollapse" aria-expanded="false" aria-controls="otherFeaturescollapse">
                            <i class="fas btnIcn fa-plus-circle text-info opener"></i>
                            <i class="fas fa-minus-circle closer btnIcn text-info"></i>
                            Advanced
                        </a>
                        <button type="button" class="btn btnDark buttonSmall text-uppercase fontNeuron hidden-xs">SEARCH</button>
                    </div>
                </div>
            </div>
            <!-- orderRow -->
            <div class="row">
                <div class="col-xs-12">
                    <!-- otherFeaturesCollapse -->
                    <div class="collapse otherFeaturesCollapse" id="otherFeaturescollapse">
                        <!-- checkList -->
                        <ul class="list-unstyled checkList text-primary">
                            <li>
                                <label class="fwNormal customLabelCheck">
                                    <input type="checkbox" class="customFormInputReset">
                                    <span class="fakeCheckbox"></span>
                                    <span class="fakeLabel">Air conditioning</span>
                                </label>
                            </li>
                            <li>
                                <label class="fwNormal customLabelCheck">
                                    <input type="checkbox" class="customFormInputReset">
                                    <span class="fakeCheckbox"></span>
                                    <span class="fakeLabel">Cofee pot</span>
                                </label>
                            </li>
                            <li>
                                <label class="fwNormal customLabelCheck">
                                    <input type="checkbox" class="customFormInputReset">
                                    <span class="fakeCheckbox"></span>
                                    <span class="fakeLabel">Fan</span>
                                </label>
                            </li>
                            <li>
                                <label class="fwNormal customLabelCheck">
                                    <input type="checkbox" class="customFormInputReset">
                                    <span class="fakeCheckbox"></span>
                                    <span class="fakeLabel">Hi-fi</span>
                                </label>
                            </li>
                            <li>
                                <label class="fwNormal customLabelCheck">
                                    <input type="checkbox" class="customFormInputReset">
                                    <span class="fakeCheckbox"></span>
                                    <span class="fakeLabel">Balcony</span>
                                </label>
                            </li>
                            <li>
                                <label class="fwNormal customLabelCheck">
                                    <input type="checkbox" class="customFormInputReset">
                                    <span class="fakeCheckbox"></span>
                                    <span class="fakeLabel">Computer</span>
                                </label>
                            </li>
                            <li>
                                <label class="fwNormal customLabelCheck">
                                    <input type="checkbox" class="customFormInputReset">
                                    <span class="fakeCheckbox"></span>
                                    <span class="fakeLabel">Fridge</span>
                                </label>
                            </li>
                            <li>
                                <label class="fwNormal customLabelCheck">
                                    <input type="checkbox" class="customFormInputReset">
                                    <span class="fakeCheckbox"></span>
                                    <span class="fakeLabel">Internet</span>
                                </label>
                            </li>
                            <li>
                                <label class="fwNormal customLabelCheck">
                                    <input type="checkbox" class="customFormInputReset">
                                    <span class="fakeCheckbox"></span>
                                    <span class="fakeLabel">Bedding</span>
                                </label>
                            </li>
                            <li>
                                <label class="fwNormal customLabelCheck">
                                    <input type="checkbox" class="customFormInputReset">
                                    <span class="fakeCheckbox"></span>
                                    <span class="fakeLabel">Cot</span>
                                </label>
                            </li>
                            <li>
                                <label class="fwNormal customLabelCheck">
                                    <input type="checkbox" class="customFormInputReset">
                                    <span class="fakeCheckbox"></span>
                                    <span class="fakeLabel">Grill</span>
                                </label>
                            </li>
                            <li>
                                <label class="fwNormal customLabelCheck">
                                    <input type="checkbox" class="customFormInputReset">
                                    <span class="fakeCheckbox"></span>
                                    <span class="fakeLabel">Iron</span>
                                </label>
                            </li>
                            <li>
                                <label class="fwNormal customLabelCheck">
                                    <input type="checkbox" class="customFormInputReset">
                                    <span class="fakeCheckbox"></span>
                                    <span class="fakeLabel">Cable TV</span>
                                </label>
                            </li>
                            <li>
                                <label class="fwNormal customLabelCheck">
                                    <input type="checkbox" class="customFormInputReset">
                                    <span class="fakeCheckbox"></span>
                                    <span class="fakeLabel">Dishwasher</span>
                                </label>
                            </li>
                            <li>
                                <label class="fwNormal customLabelCheck">
                                    <input type="checkbox" class="customFormInputReset">
                                    <span class="fakeCheckbox"></span>
                                    <span class="fakeLabel">Hairdryer</span>
                                </label>
                            </li>
                            <li>
                                <label class="fwNormal customLabelCheck">
                                    <input type="checkbox" class="customFormInputReset">
                                    <span class="fakeCheckbox"></span>
                                    <span class="fakeLabel">Juicer</span>
                                </label>
                            </li>
                            <li>
                                <label class="fwNormal customLabelCheck">
                                    <input type="checkbox" class="customFormInputReset">
                                    <span class="fakeCheckbox"></span>
                                    <span class="fakeLabel">Cleaning after exit</span>
                                </label>
                            </li>
                            <li>
                                <label class="fwNormal customLabelCheck">
                                    <input type="checkbox" class="customFormInputReset">
                                    <span class="fakeCheckbox"></span>
                                    <span class="fakeLabel">DVD</span>
                                </label>
                            </li>
                            <li>
                                <label class="fwNormal customLabelCheck">
                                    <input type="checkbox" class="customFormInputReset">
                                    <span class="fakeCheckbox"></span>
                                    <span class="fakeLabel">Heating</span>
                                </label>
                            </li>
                            <li>
                                <label class="fwNormal customLabelCheck">
                                    <input type="checkbox" class="customFormInputReset">
                                    <span class="fakeCheckbox"></span>
                                    <span class="fakeLabel">Lift</span>
                                </label>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="col-xs-12 hidden-sm hidden-md hidden-lg">
                    <button type="button" class="btn btnDark text-uppercase fontNeuron">SEARCH</button>
                </div>
            </div>
        </div>
    </form>
    <!-- twoColumns -->
    <section class="twoColumns container">
        <!-- contentFiltersHeadingWrap -->
        <header class="contentFiltersHeadingWrap row">
            <div class="col-xs-12 col-sm-10">
                <!-- breadcrumb -->
                <ol class="breadcrumb breadcrumb1">
                    <li><a href="#">Home</a></li>
                    <li class="active">Agent</li>
                </ol>
                <h1 class="fontNeuron">Agent Listing</h1>
            </div>
            <div class="col-xs-12 col-sm-2">
                <!-- viewFilterLinks -->
                <ul class="list-unstyled viewFilterLinks">
                    <li><a href="#"><i class="fi flaticon-share"></i></a></li>
                    <li><a href="#"><i class="fi flaticon-printer"></i></a></li>
                </ul>
            </div>
        </header>
        <div class="row">
            <div class="col-xs-12 col-sm-6 col-md-3">
                <!-- profileColumn -->
                <article class="profileColumn hasOver style2">
                    <div class="aligncenter">
                        <a href="agent-detail.html">
                            <img src="web/images/img14.jpg" alt="Veronica Green Sales Executive">
                        </a>
                    </div>
                    <div class="textWrap bgWhite">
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
            <div class="col-xs-12 col-sm-6 col-md-3">
                <!-- profileColumn -->
                <article class="profileColumn hasOver style2">
                    <div class="aligncenter">
                        <a href="agent-detail.html">
                            <img src="web/images/img15.jpg" alt="Veronica Green Sales Executive">
                        </a>
                    </div>
                    <div class="textWrap bgWhite">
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
            <div class="col-xs-12 col-sm-6 col-md-3">
                <!-- profileColumn -->
                <article class="profileColumn hasOver style2">
                    <div class="aligncenter">
                        <a href="agent-detail.html">
                            <img src="web/images/img16.jpg" alt="Veronica Green Sales Executive">
                        </a>
                    </div>
                    <div class="textWrap bgWhite">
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
            <div class="col-xs-12 col-sm-6 col-md-3">
                <!-- profileColumn -->
                <article class="profileColumn hasOver style2">
                    <div class="aligncenter">
                        <a href="agent-detail.html">
                            <img src="web/images/img17.jpg" alt="Veronica Green Sales Executive">
                        </a>
                    </div>
                    <div class="textWrap bgWhite">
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
            <div class="col-xs-12 col-sm-6 col-md-3">
                <!-- profileColumn -->
                <article class="profileColumn hasOver style2">
                    <div class="aligncenter">
                        <a href="agent-detail.html">
                            <img src="web/images/img35.jpg" alt="Veronica Green Sales Executive">
                        </a>
                    </div>
                    <div class="textWrap bgWhite">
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
            <div class="col-xs-12 col-sm-6 col-md-3">
                <!-- profileColumn -->
                <article class="profileColumn hasOver style2">
                    <div class="aligncenter">
                        <a href="agent-detail.html">
                            <img src="web/images/img36.jpg" alt="Veronica Green Sales Executive">
                        </a>
                    </div>
                    <div class="textWrap bgWhite">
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
            <div class="col-xs-12 col-sm-6 col-md-3">
                <!-- profileColumn -->
                <article class="profileColumn hasOver style2">
                    <div class="aligncenter">
                        <a href="agent-detail.html">
                            <img src="web/images/img37.jpg" alt="Veronica Green Sales Executive">
                        </a>
                    </div>
                    <div class="textWrap bgWhite">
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
            <div class="col-xs-12 col-sm-6 col-md-3">
                <!-- profileColumn -->
                <article class="profileColumn hasOver style2">
                    <div class="aligncenter">
                        <a href="agent-detail.html">
                            <img src="web/images/img38.jpg" alt="Veronica Green Sales Executive">
                        </a>
                    </div>
                    <div class="textWrap bgWhite">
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