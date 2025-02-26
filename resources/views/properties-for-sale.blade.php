@extends('master')

@section('title', 'Properties for Sale')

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
    <!-- content -->
    <section id="content" class="container pabIndent">
        <!-- contentFiltersHeadingWrap -->
        <header class="contentFiltersHeadingWrap row">
            <div class="col-xs-12 col-sm-10">
                <!-- breadcrumb -->
                <ol class="breadcrumb breadcrumb1">
                    <li><a href="/">Home</a></li>
                    <li class="active"><a>@yield('title')</a></li>
                </ol>
                <h1 class="fontNeuron">@yield('title')</h1>
            </div>
            <div class="col-xs-12 col-sm-2">
                <!-- viewFilterLinks -->
                <ul class="list-unstyled viewFilterLinks">
                    <li class="active"><a href="#"><i class="fas fa-th-large"></i></a></li>
                    <li><a href="#"><i class="fas fa-list"></i></a></li>
                </ul>
            </div>
        </header>
        <header class="row rowHead rowHead2">
            <div class="col-xs-12 col-md-8">
                <!-- postsFiltersList -->
                <ul class="list-unstyled postsFiltersList postsFiltersList2 text-capitalize text-center isoFiltersList">
                    <li><a href="#">All</a></li>
                    <li><a href="#" data-filter=".rent">For Rent</a></li>
                    <li class="active"><a href="#" data-filter=".sale">For Sale</a></li>
                </ul>
            </div>
            <div class="col-xs-12 col-md-4">
                <!-- sortGroup -->
                <div class="sortGroup">
                    <strong class="groupTitle fwNormal">Sort by:</strong>
                    <div class="dropdown">
                        <button class="dropdown-toggle buttonReset" type="button" id="sortGroup" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Default Order <i class="icn fas fa-chevron-down"></i></button>
                        <ul class="dropdown-menu dropdown-menu-right" aria-labelledby="sortGroup">
                            <li><a href="#">Default Order</a></li>
                            <li><a href="#">Default Order</a></li>
                            <li><a href="#">Default Order</a></li>
                            <li><a href="#">Default Order</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </header>
        <!-- isoContentHolder -->
        <div class="isoContentHolder">
            <div class="row">
                @foreach($properties as $property)
                <div class="col-xs-12 col-sm-6 col col-md-4 col isoCol sale">
                    <!-- postColumn -->
                    <article class="postColumn hasOver bgWhite">
                        <div class="aligncenter">
                            <!-- postColumnImageSlider -->
                            <div class="slick-carousel slickSlider postColumnImageSlider">
                                @foreach($property->images as $item)
                                <div>
                                    <div class="imgHolder">
                                        <a href="/properties/{{ $property->id }}">
                                        <img src="{{ asset('storage/properties/' . $item->name) }}" alt="Property Image">
                                        </a>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            <!-- postHoverLinskList -->
                            <ul class="list-unstyled postHoverLinskList">
                                <li><a href="#"><i class="fi flaticon-repeat"></i></a></li>
                                <li class="hasOver">
                                    <a href="#"><i class="fi flaticon-share"></i></a>
                                    <!-- postColumnSocial -->
                                    <ul class="list-unstyled socialNetworks postColumnSocial">
                                        <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                        <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                        <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                        <li><a href="#"><i class="fab fa-google"></i></a></li>
                                    </ul>
                                </li>
                            </ul>
                            <!-- linkToFavourite -->
                            <a href="#" class="linkToFavourite roundedCircle bg-primary textWhite icnHeartBeatAnim"><i class="far fa-heart"></i></a>
                        </div>
                        <h2 class="fontNeuron text-capitalize"><a href="/properties/{{ $property->id }}">{!! $property->title !!}</a></h2>
                        <address>
                            <span class="icn"><i class="fi flaticon-pin-1"></i></span>
                            <p>{!! $property->address !!} </p>
                        </address>
                        @if($property->property_status == 'rent')
                        <span class="btn btnSmall btn-info text-capitalize">For Rent</span>
                        @else
                        <span class="btn btnSmall btn-success text-capitalize">For Sale</span>
                        @endif
                        @if($property->property_status == 'rent' && $property->price_period == 'Month')
                        <h3 class="fontNeuron fwSemi"><span class="textSecondary">KES {!! number_format($property->price) !!}</span> <span class="textUnit fwNormal">/ monthly</span></h3>
                        @elseif($property->property_status == 'rent' && $property->price_period == 'Quarter')
                        <h3 class="fontNeuron fwSemi"><span class="textSecondary">KES {!! number_format($property->price) !!}</span> <span class="textUnit fwNormal">/ quarterly</span></h3>
                        @elseif($property->property_status == 'rent' && $property->price_period == 'Year')
                        <h3 class="fontNeuron fwSemi"><span class="textSecondary">KES {!! number_format($property->price) !!}</span> <span class="textUnit fwNormal">/ yearly</span></h3>
                        @else
                        <h3 class="fontNeuron fwSemi"><span class="textSecondary">KES {!! number_format($property->price) !!}</span> <span class="textUnit fwNormal"></span></h3>
                        @endif
                        <!-- postColumnFoot -->
                        <footer class="postColumnFoot">
                            <ul class="list-unstyled">
                                <li>
                                    <strong class="fwNormal elemenBlock text-primary">Area</strong>
                                    <strong class="fwNormal elemenBlock">{!! $property->size !!} sq ft</strong>
                                </li>
                                <li>
                                    <strong class="fwNormal elemenBlock text-primary">Beds</strong>
                                    <strong class="fwNormal elemenBlock">{!! $property->bedrooms !!}</strong>
                                </li>
                                <li>
                                    <strong class="fwNormal elemenBlock text-primary">Baths</strong>
                                    <strong class="fwNormal elemenBlock">{!! $property->bathrooms !!}</strong>
                                </li>
                                <!-- <li>
                                    <strong class="fwNormal elemenBlock text-primary">Garages</strong>
                                    <strong class="fwNormal elemenBlock">1</strong>
                                </li> -->
                            </ul>
                        </footer>
                    </article>
                </div>
                @endforeach
            </div>
        </div>
        <!-- navigation pagination -->
        <nav class="navigation pagination pagination1 fontNeuron" role="navigation">
            <div class="nav-links">
            {!! $properties->links() !!}
            </div>
        </nav>
    </section>
@endsection