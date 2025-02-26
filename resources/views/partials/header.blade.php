<header id="pageHeader" class="bgWhite offsetBottom">
    <!-- pageHeaderWrap -->
    <div class="pageHeaderWrap">
        <!-- headerTopBar -->
        <div class="bgLightDark headerTopBar textLightDark">
            <div class="container">
                <div class="row">
                    <div class="col-xs-6 col-sm-4">
                        <time datetime="2011-01-12" class="TopBarTime">Mon - Sat: 08.00 AM - 17.00 PM</time>
                    </div>
                    <div class="col-xs-6 col-sm-8 text-right">
                        <!-- topBarPanelList -->
                        <ul class="list-unstyled topBarPanelList">
                            <li class="hidden-xs">
                                <!-- topBarPanelListSocial -->
                                <ul class="list-unstyled socialNetworks topBarPanelListSocial">
                                    <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                    <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                    <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                    <li><a href="#"><i class="fab fa-google"></i></a></li>
                                </ul>
                            </li>
                            <li>
                                <!-- topBarPanelListDropdown -->
                                <div class="dropdown topBarPanelListDropdown">
                                    <button class="dropdown-toggle buttonReset" type="button" id="dropdownDol" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">KES<span class="caret"></span></button>
                                    <!-- dropdownDol -->
                                    <ul class="dropdown-menu" aria-labelledby="dropdownDol">
                                        <li><a href="#">KES</a></li>
                                        <!-- <li><a href="#">EURO</a></li>
                                        <li><a href="#">YTL</a></li> -->
                                    </ul>
                                </div>
                            </li>
                            <li>
                                <!-- topBarPanelListDropdown -->
                                <div class="dropdown topBarPanelListDropdown">
                                    <button class="dropdown-toggle buttonReset" type="button" id="dropdownLang" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">English<span class="caret"></span></button>
                                    <!-- dropdownLang -->
                                    <ul class="dropdown-menu" aria-labelledby="dropdownLang">
                                        <li><a href="#">English</a></li>
                                        <!-- <li><a href="#">Turkish</a></li>
                                        <li><a href="#">French</a></li> -->
                                    </ul>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <!-- headerHolder -->
            <div class="headerHolder">
                <div class="row">
                    <div class="col-xs-6 col-sm-3">
                        <!-- logo -->
                        <div class="logo"><a href="/"><img src="{{ asset('web/images/testlogo.png') }}" alt="April">
                        </a></div>
                    </div>
                    <div class="col-xs-6 col-sm-9 d-flex">
                        <!-- headerContactList -->
                        <ul class="list-unstyled headerContactList">
                            <li>
                                <a href="tel:+12463450695" class="icn icnBubble noShrink text-info"><i class="fi flaticon-24-hours"></i></a>
                                <div class="descr hidden-xs">
                                    <strong class="fwNormal elemenBlock text"><a href="tel:+12463450695">+254{{ substr(ltrim($contact->phone, '0'), -9) }}</a></strong>
                                    <strong class="fwNormal elemenBlock text"><a href="mailto:info@homesweet.com">{!! $contact->email !!}</a></strong>
                                </div>
                            </li>
                            <li class="hidden-xs">
                                <span class="icn icnJumping text-info noShrink"><i class="fi flaticon-pin-1"></i></span>
                                <div class="descr">
                                    <strong class="fwNormal elemenBlock text">{!! $contact->address !!}<br>Kenya</strong>
                                </div>
                            </li>
                        </ul>
                        <!-- headerSearchForm -->
                        <form action="#" class="headerSearchForm">
                            <a class="headerSearchOpener roundedCircle bgWhite" role="button" data-toggle="collapse" href="#headerSearchFormcollapse" aria-expanded="false" aria-controls="headerSearchFormcollapse"><i class="fi flaticon-search btnOpen"></i><i class="fas fa-times btnClose"></i></a>
                            <!-- headerSearchFormcollapse -->
                            <div class="collapse searchFormcollapse bgWhite" id="headerSearchFormcollapse" aria-expanded="false" role="form">
                                <div class="form-group form-group-lg">
                                    <label for="s" class="labelIcn"><i class="fi flaticon-search"></i></label>
                                    <input type="search" id="s" class="form-control elemenBlock" placeholder="Search&hellip;">
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- pageNav -->
            <nav id="pageNav" class="navbar navbar-default pageNav1">
                <!-- Brand and toggle get grouped for better mobile display -->
                <div class="navbar-header hidden-sm hidden-md hidden-lg">
                    <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1" aria-expanded="false">
                        <span class="sr-only">Toggle navigation</span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </button>
                </div>
                <!-- navbar collapse -->
                <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
                    <div class="navigation-wrapper">
                        <strong class="h elemenBlock h4 textWhite text-center hidden-sm hidden-md hidden-lg menuTitle fontNeuron" id="menu-title">Menu</strong>
                        <!-- pageMainNav -->
                        <ul class="nav navbar-nav pageMainNav pageMainNav1">
                            <li class="{{ request()->is('/') ? 'active' : '' }}"">
                                <a href="/">Home</a>
                            </li>
                            <!-- remove dropdownFull class when its just regular dropdown -->
                            <li class="dropdown dropdownFull">
                                <a href="#" class="dropdown-toggle">About <span class="caret"></span></a>
                                <div class="frame-wrap">
                                    <div class="frame">
                                        <ul class="dropdown-menu pageMainNavDropdown pageMainNavDropdown1 pageMainNavDropdownFull pageMainNavDropdownFull1">
                                            <li>
                                                <div class="dropdownColumnsHolder">
                                                    <div class="dropdownCol">
                                                        <strong class="fontNeuron elemenBlock dropdownTitle text-uppercase hidden-xs">About</strong>
                                                        <ul class="list-unstyled dropdownColList">
                                                            <li><a href="/about">About Us</a></li>
                                                            <li><a href="/team">Our Team</a></li>
                                                            <li><a href="/mission-vision">Mission & Vision</a></li>
                                                            <li><a href="/our-values">Our Values</a></li>
                                                            
                                                        </ul>
                                                    </div>
                                                    <div class="dropdownCol">
                                                        <strong class="fontNeuron elemenBlock dropdownTitle text-uppercase hidden-xs">History</strong>
                                                        <ul class="list-unstyled dropdownColList">
                                                            <li><a href="/company-history">Company History</a></li>
                                                            <li><a href="/testimonials">Client Testimonials</a></li>
                                                            <li><a href="/awards">Awards & Recognition</a></li>
                                                            <li><a href="/partnerships">Our Partners</a></li>
                                                            
                                                        </ul>
                                                    </div>
                                                    <div class="dropdownCol">
                                                        <strong class="fontNeuron elemenBlock dropdownTitle text-uppercase hidden-xs">Portfolio</strong>
                                                        <ul class="list-unstyled dropdownColList">
                                                            <li><a href="/projects">Projects</a></li>
                                                            <li><a href="/careers">Careers</a></li>
                                                            <li><a href="/contact">Contact Us</a></li>
                                                       
                                                        </ul>
                                                    </div>
                                                    <div class="dropdownCol">
                                                        <strong class="fontNeuron elemenBlock dropdownTitle text-uppercase hidden-xs">Services</strong>
                                                        <ul class="list-unstyled dropdownColList">
                                                        <li><a href="/properties-faqs">Properties Faqs</a></li>
                                                        <li><a href="/our-services">Property Management</a></li>
                                                        <li><a href="/our-services">Property Valuation</a></li>
                                                        <li><a href="/our-services">Legal Advisory Services</a></li>
                                                        </ul>
                                                    </div>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </li>
                            <li class="dropdown">
                                <a href="#" class="dropdown-toggle">Properties<span class="caret"></span></a>
                                <div class="frame-wrap">
                                    <div class="frame">
                                        <ul class="dropdown-menu pageMainNavDropdown pageMainNavDropdown1">
                                            <li><a href="/properties-for-rent">Property for Rent</a></li>
                                            <li><a href="/properties-for-sale">Property for Sale</a></li>
                                            <li><a href="/featured-properties">Featured Properties</a></li>
                                            <li><a href="/properties-for-sale-rent">All Properties</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </li>
                            <li class="dropdown">
                                <a href="#" class="dropdown-toggle">Blogs<span class="caret"></span></a>
                                <div class="frame-wrap">
                                    <div class="frame">
                                        <ul class="dropdown-menu pageMainNavDropdown pageMainNavDropdown1">
                                            <li><a href="/blogs">Blogs</a></li>
                                            <li><a href="/featured-blogs">Featured Blogs</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </li>
                            <li class="{{ request()->is('contact') ? 'active' : '' }}"">
                                <a href="/contact">Contact</a>
                            </li>
                        </ul>
                    </div>
                </div>
                <!-- userOptions -->
                <div class="userOptions">
                    <!-- UserLinksList -->
                    <ul class="list-unstyled UserLinksList">
                        <li>
                            <a href="{{ route('login') }}">
                                <i class="fi flaticon-social icn"></i>
                                <strong class="text fwNormal hidden-xs hidden-sm">Login</strong>
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('register') }}">
                                <i class="fi flaticon-edit icn"></i>
                                <strong class="text fwNormal hidden-xs hidden-sm">Register</strong>
                            </a>
                        </li>
                    </ul>
                    <!-- headerModalOpener -->
                    <!-- <a href="#" class="headerModalOpener text-uppercase fontNeuron fwBold"><i class="openerIcon"></i> Submit Property</a> -->
                    @auth
                    <a href="#" class="headerModalOpener text-uppercase fontNeuron fwBold"><i class="fas fa-user"></i> Dashboard</a>
                    @endauth
                </div>
            </nav>
        </div>
    </div>
</header>