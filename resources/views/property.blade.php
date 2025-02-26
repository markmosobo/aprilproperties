<!DOCTYPE html>
<html>
<head>
	<!-- set the encoding of your site -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<!-- set the page title -->
	<title>April Properties -   {!! $property->title !!}</title>
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://fonts.gstatic.com" rel="preconnect">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Nunito:300,300i,400,400i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet">

    @vite(['resources/web/css/bootstrap.css', 'resources/web/css/fancybox.css', 'resources/web/style.css'])
</head>
<body>
	<!-- pageWrapper -->
	<div id="pageWrapper">
		<!-- pageMenuPushWrap -->
		<div class="pageMenuPushWrap pageMenuPushWrap1">
			<!-- bgBaseWrap -->
			<div class="bgBaseWrap">
				<!-- pageHeader -->
				@include('partials.header')
				<!-- main -->
				<main>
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
					
					<section class="container">
						<!-- contentFiltersHeadingWrap -->
						<header class="contentFiltersHeadingWrap row">
							<div class="col-xs-12 col col-sm-8">
								<!-- breadcrumb -->
								<ol class="breadcrumb breadcrumb1">
									<li><a href="#">Home</a></li>
									<li><a href="/properties-for-sale-rent">Properties</a></li>
									<li class="active">{!! $property->title !!}</li>
								</ol>
								<h1 class="fontNeuron">{!! $property->title !!}
                                     @if($property->property_status == 'rent')
                                    <span class="btn btnSmall btn-info fontBase">For Rent</span>
                                    @else
                                    <span class="btn btnSmall btn-success fontBase">For Sale</span>
                                    @endif
                                </h1>
								<!-- captionAddress -->
								<address class="captionAddress">
									<span class="icn"><i class="fi flaticon-pin-1"></i></span>
									<p>{!! $property->address !!}</p>
								</address>
							</div>
							<div class="col-xs-12 col-sm-4 justify-end">
								<!-- captionActionsList -->
								<ul class="list-unstyled viewFilterLinks">
									<li><a href="#"><i class="fi flaticon-repeat"></i></a></li>
									<li>
										<a href="#">
											<i class="fi flaticon-share"></i>
										</a>
										<!-- postColumnSocial -->
									</li>
									<li><a href="#"><i class="far fa-heart"></i></a></li>
									<li><a href="#"><i class="fi flaticon-printer"></i></a></li>
								</ul>
                                @if($property->property_status == 'rent' && $property->price_period == 'Month')
								<strong class="elemenBlock price fwSemi fontNeuron w100">KES {!! number_format($property->price) !!}/ monthly</strong>
                                @elseif($property->property_status == 'rent' && $property->price_period == 'Quarter')
								<strong class="elemenBlock price fwSemi fontNeuron w100">KES {!! number_format($property->price) !!}/ quarterly</strong>
                                @elseif($property->property_status == 'rent' && $property->price_period == 'Year')
								<strong class="elemenBlock price fwSemi fontNeuron w100">KES {!! number_format($property->price) !!}/ yearly</strong>
                                @else
								<strong class="elemenBlock price fwSemi fontNeuron w100">KES {!! number_format($property->price) !!}</strong>
                                @endif
								<strong class="elemenBlock fwNormal fontNeuron subtitle w100">{!! $property->size !!} sq ft</strong>
							</div>
						</header> 
					</section>
					<!-- tabs -->
					<section class="container">
						<div class="row">
							<div class="col-xs-12 col-sm-12">
								<div class="tabSetholder tabschanges">
		                        	<ul class="list-unstyled tabset">
								        <li class="active">
								            <a href="#tab1-0"><span class="fi flaticon-photo"></span>View Photos</a>
								        </li>
								        <!-- <li>
								            <a href="#tab2-0"><span class="fi flaticon-placeholder"></span>Map View</a>
								        </li>
								        <li>
								            <a href="#tab3-0"><span class="fi flaticon-street-view"></span>Street View</a>
								        </li>
								        <li>
								            <a href="#tab3-0"><span class="fi flaticon-360-degrees"></span>360° Virtual Tour</a>
								        </li> -->
								    </ul>
						    		<div class="tab-content">
                                    <div id="tab1-0">
                                        <!-- Main Image Slider -->
                                        <div class="slick-thumbnailslider slickSlider postColumnImageSlider main-slider">
                                            @foreach($property->images as $item)
                                                <div>
                                                    <div class="imgHolder">
                                                        <a href="#">
                                                            <img src="{{ asset('storage/properties/' . $item->name) }}" alt="Property Image">
                                                        </a>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>

                                        <!-- Thumbnails Slider -->
                                        <div class="slick-carouselnav slickSlider postColumnImageSlider nav-slider">
                                            @foreach($property->images as $item)
                                                <div>
                                                    <div class="imgHolder">
                                                        <a href="#">
                                                            <img src="{{ asset('storage/properties/' . $item->name) }}" alt="Property Image">
                                                        </a>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>

								        <div id="tab2-0">
								        	<!-- <iframe src="https://www.google.com/maps/embed?pb=!1m23!1m12!1m3!1d39733.11938503574!2d-0.1627775524531611!3d51.5073456865004!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!4m8!3e0!4m5!1s0x47d8a00baf21de75%3A0x52963a5addd52a99!2sLondon%2C+United+Kingdom!3m2!1d51.5073509!2d-0.1277583!4m0!5e0!3m2!1sen!2s!4v1530281946864" width="100%" height="400" frameborder="0" style="border:0" allowfullscreen=""></iframe> -->
								        </div>
						        		<div id="tab3-0">
								        	<!-- <iframe src="https://www.google.com/maps/embed?pb=!1m23!1m12!1m3!1d39733.11938503574!2d-0.1627775524531611!3d51.5073456865004!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!4m8!3e0!4m5!1s0x47d8a00baf21de75%3A0x52963a5addd52a99!2sLondon%2C+United+Kingdom!3m2!1d51.5073509!2d-0.1277583!4m0!5e0!3m2!1sen!2s!4v1530281946864" width="100%" height="400" frameborder="0" style="border:0" allowfullscreen=""></iframe> -->
										</div>
									</div>
								</div>
							</div>
						</div>
					</section>
					<!-- twoColumns -->
					<div class="twoColumns container">
						<div class="row">
							<div class="col-xs-12 col-sm-12 col-md-8">
								<!-- content -->
								<article id="content">
									<!-- boxPanelBlock -->
									<section id="Detail" class="accountData">
										<div class="head">
											<h2 class="fontNeuron">Detail</h2>
										</div>
										<ul class="listpanel-head">
											<li>Area<span>{!! $property->size !!} sq ft</span></li>
											<li>beds<span>{!! $property->bedrooms !!}</span></li>
											<li>baths<span>{!! $property->bathrooms !!}</span></li>
										</ul>
										<div class="listpanel-content">
											<ul>
												<li><span>Property ID</span><span class="righttext">: {!! $property->id !!}</span></li>
												<li><span>Property Size</span><span class="righttext">: {!! $property->size !!} Sq Ft</span></li>
												<li><span>Price</span><span class="righttext">: {!! $property->price !!}</span></li>
											</ul>
											<ul>
												<li><span>Location</span><span class="righttext">: {!! $property->location !!}</span></li>
                                                @if($property->property_status == 'rent')
												<li><span>Status</span><span class="righttext">: For Rent</span></li>
                                                @else
												<li><span>Status</span><span class="righttext">: For Sale</span></li>
                                                @endif
                                                @if($property->negotiable == 0)
												<li><span>Negotiable</span><span class="righttext">: No</span></li>
                                                @else
												<li><span>Negotiable</span><span class="righttext">: Yes</span></li>
                                                @endif
											</ul>
										</div>
									</section>
									<section class="accountData">
		                                <div class="head">
		                                  <h4 class="fontNeuron">Description</h4>
		                                </div>
		                            	<p>{!! $property->description !!}</p>
		                            </section>
		                            <section id="address" class="accountData address">
										<div class="head">
											<h4 class="fontNeuron">Detail</h4>
											<div class="btnArea">
				                              <a href="#" class="btn btn-info"><i class="fi flaticon-pin-1"></i>Open on Google Maps</a>
				                            </div>
										</div>
										<div class="listpanel-content widthauto address paddingzero">
											<ul>
												<li><span>Address</span><span class="righttext">: {!! $property->address !!}</span></li>
												<li><span>City</span><span class="righttext">: {!! $property->location !!}</span></li>
												<li><span>Estate</span><span class="righttext">: {!! $property->estate_name !!}</span></li>
												<li><span>Country</span><span class="righttext">: Kenya</span></li>
											</ul>
										</div>
									</section>
									<section class="addProperty amenities margin-zero">
										<div class="formContent">
					                        <form>
					                          <header class="contentHead">
					                            <h2 class="fontNeuron">Amenities</h2>
					                          </header>
					                          <ul class="list-unstyled checkList text-primary">
					                            <li>
					                              <label class="fwNormal customLabelCheck">
					                                <input type="checkbox" class="customFormInputReset">
					                                <span class="fakeCheckbox"></span>
					                                <span class="fakeLabel">Parking/Garage</span>
					                              </label>
					                            </li>
					                            <li>
					                              <label class="fwNormal customLabelCheck">
					                                <input type="checkbox" class="customFormInputReset">
					                                <span class="fakeCheckbox"></span>
					                                <span class="fakeLabel">Lawn</span>
					                              </label>
					                            </li>
					                            <li>
					                              <label class="fwNormal customLabelCheck">
					                                <input type="checkbox" class="customFormInputReset">
					                                <span class="fakeCheckbox"></span>
					                                <span class="fakeLabel">Window Coverings</span>
					                              </label>
					                            </li>
					                            <li>
					                              <label class="fwNormal customLabelCheck">
					                                <input type="checkbox" class="customFormInputReset">
					                                <span class="fakeCheckbox"></span>
					                                <span class="fakeLabel">Barbeque</span>
					                              </label>
					                            </li>
					                            <li>
					                              <label class="fwNormal customLabelCheck">
					                                <input type="checkbox" class="customFormInputReset" checked="">
					                                <span class="fakeCheckbox"></span>
					                                <span class="fakeLabel">Sauna</span>
					                              </label>
					                            </li>
					                            <li>
					                              <label class="fwNormal customLabelCheck">
					                                <input type="checkbox" class="customFormInputReset" checked="">
					                                <span class="fakeCheckbox"></span>
					                                <span class="fakeLabel">Swimming Pool</span>
					                              </label>
					                            </li>
					                            <li>
					                              <label class="fwNormal customLabelCheck">
					                                <input type="checkbox" class="customFormInputReset" checked="">
					                                <span class="fakeCheckbox"></span>
					                                <span class="fakeLabel">Air Conditioning</span>
					                              </label>
					                            </li>
					                            <li>
					                              <label class="fwNormal customLabelCheck">
					                                <input type="checkbox" class="customFormInputReset" checked="">
					                                <span class="fakeCheckbox"></span>
					                                <span class="fakeLabel">Refrigerator</span>
					                              </label>
					                            </li>
					                            <li>
					                              <label class="fwNormal customLabelCheck">
					                                <input type="checkbox" class="customFormInputReset">
					                                <span class="fakeCheckbox"></span>
					                                <span class="fakeLabel">Microwave</span>
					                              </label>
					                            </li>
					                            <li>
					                              <label class="fwNormal customLabelCheck">
					                                <input type="checkbox" class="customFormInputReset">
					                                <span class="fakeCheckbox"></span>
					                                <span class="fakeLabel">Dryer</span>
					                              </label>
					                            </li>
					                            <li>
					                              <label class="fwNormal customLabelCheck">
					                                <input type="checkbox" class="customFormInputReset">
					                                <span class="fakeCheckbox"></span>
					                                <span class="fakeLabel">Microwave</span>
					                              </label>
					                            </li>
					                            <li>
					                              <label class="fwNormal customLabelCheck">
					                                <input type="checkbox" class="customFormInputReset">
					                                <span class="fakeCheckbox"></span>
					                                <span class="fakeLabel">Outdoor Shower</span>
					                              </label>
					                            </li>
					                            <li>
					                              <label class="fwNormal customLabelCheck">
					                                <input type="checkbox" class="customFormInputReset">
					                                <span class="fakeCheckbox"></span>
					                                <span class="fakeLabel">Fireplace</span>
					                              </label>
					                            </li>
					                            <li>
					                              <label class="fwNormal customLabelCheck">
					                                <input type="checkbox" class="customFormInputReset">
					                                <span class="fakeCheckbox"></span>
					                                <span class="fakeLabel">Balcony/terrace</span>
					                              </label>
					                            </li>
					                            <li>
					                              <label class="fwNormal customLabelCheck"> 
					                                <input type="checkbox" class="customFormInputReset">
					                                <span class="fakeCheckbox"></span>
					                                <span class="fakeLabel">WiFi</span>
					                              </label>
					                            </li>
					                            <li>
					                              <label class="fwNormal customLabelCheck">
					                                <input type="checkbox" class="customFormInputReset">
					                                <span class="fakeCheckbox"></span>
					                                <span class="fakeLabel">Laundry</span>
					                              </label>
					                            </li>
					                          </ul>
					                        </form>
				                    	</div>
				                    </section>
								</article>
							</div>
							<div class="col-xs-12 col-sm-12 col-md-4">
								<aside id="sidebar">
									<!-- contactFormPage -->
									<section class="contactFormPage widget">
										<div class="hb-headarea">
											<div class="holder">
												<figure class="hb-author-img pull-left">
                                                    <a href="#"><img src="{{ asset('web/images/testlogo.png') }}" alt="image description"></a>
												</figure>
												<div class="pull-left">
													<div class="hb-headcontent">
														<h3>April Properties</h3>
														<!-- <span>Ali Tufan</span> -->
														<a href="/properties-for-sale-rent">View Properties</a>
													</div>
												</div>
											</div>
											<div class="hb-numberbox text-center">
												<h3><i class="fi flaticon-24-hours"></i>+254{{ substr(ltrim($contact->phone, '0'), -9) }}</h3>
											</div>
										</div>
										<form class="widgetCalcForm" id="contactForm" method="POST" action="{{ route('contact.submit') }}">
                                            @csrf

                                            <div class="row">
                                                <div class="col-xs-12">
                                                    <div class="form-group">
                                                        <input type="text" name="name" placeholder="Your Name" class="form-control" required>
                                                    </div>
                                                </div>
                                                <div class="col-xs-12">
                                                    <div class="form-group">
                                                        <input type="tel" name="phone" placeholder="Phone Number" class="form-control" required>
                                                    </div>
                                                </div>
                                                <div class="col-xs-12">
                                                    <div class="form-group">
                                                        <input type="email" name="email" placeholder="Email" class="form-control" required>
                                                    </div>
                                                </div>
                                                <div class="col-xs-12">
                                                    <div class="form-group">
                                                        <input type="url" name="website" placeholder="Subject" class="form-control">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <textarea class="form-control" name="message" placeholder="Message" required></textarea>
                                            </div>
                                            <button type="submit" class="btn btnDark fontNeuron buttonXL">Submit</button>
                                            <div id="form-messages"></div> <!-- Message Box -->

                                        </form>
									</section>
									<!-- widgetCalc -->
									<section class="widget widgetPadding widgetCalc bgWhite">
										<h3 class="fontNeuron fwBold text-capitalize">Mortgage Calculator</h3>
										<!-- widgetCalcForm -->
										<form action="#" class="widgetCalcForm">
											<div class="form-group">
												<span class="icnInput small fas fa-dollar-sign"></span>
												<input type="text" class="form-control elemenBlock" placeholder="Property price">
											</div>
											<div class="form-group">
												<span class="icnInput small fas fa-dollar-sign"></span>
												<input type="text" class="form-control elemenBlock" placeholder="Deposit">
											</div>
											<div class="form-group">
												<span class="icnInput small fas fa-percent"></span>
												<input type="text" class="form-control elemenBlock" placeholder="Annual Interest">
											</div>
											<div class="form-group">
												<span class="icnInput small far fa-calendar-alt"></span>
												<input type="text" class="form-control elemenBlock" placeholder="Years">
											</div>
											<button type="submit" class="elemenBlock btn btnSecondary fontNeuron text-uppercase">CALCULATE</button>
											<!-- <p><span class="text-primary elemenBlock text-center textCount">Monthly Payment: $969.04</span></p> -->
										</form>
									</section>
									<!-- widgetRecentPosts -->

								</aside>
							</div>

						</div>
					</div>
				</main>
			</div>
			<!-- pageFooterBlock -->
			@include('partials.footer')
		</div>
		<!-- pagePopupWrap -->
		<div class="popup-holder">
			<div id="popup1" class="lightbox-demo">
				<ul class="list-unstyled popupTabsetList text-center fwBold text-uppercase fontNeuron">
					<li class="active"><a href="#tab01">LOGIN</a></li>
					<li><a href="#tab02">REGISTER</a></li>
				</ul>

				<div class="tab-content">
					<!-- Login Tab -->
					<div id="tab01" class="tab-active">
						<div class="popupColsHolder">
							<div class="col bgWhite">
								<form id="loginForm" class="popupHolderWrap bgLightDark center-block popupLarge popupLoginFrom">
									@csrf
									<div class="form-group">
										<input type="email" name="email" class="form-control elemenBlock" placeholder="Email Address" required>
									</div>
									<div class="form-group">
										<input type="password" name="password" class="form-control elemenBlock" placeholder="Password" required>
									</div>
									<button type="submit" class="btn btnSecondary elemenBlock fontNeuron fwNormal text-uppercase btnSubmit">
										LOGIN
									</button>
								</form>
							</div>
						</div>
					</div>

					<!-- Register Tab -->
					<div id="tab02">
						<div class="popupColsHolder">
							<div class="col bgWhite">
								<form id="registerForm" class="popupHolderWrap bgLightDark center-block popupLarge popupLoginFrom"
									action="/auth/register" method="POST">
									@csrf
									<div class="form-group">
										<input type="text" name="first_name" class="form-control elemenBlock" placeholder="First Name" required>
									</div>
									<div class="form-group">
										<input type="text" name="last_name" class="form-control elemenBlock" placeholder="Last Name" required>
									</div>
									<div class="form-group">
										<input type="email" name="email" class="form-control elemenBlock" placeholder="Email Address" required>
									</div>
									<div class="form-group">
										<input type="password" name="password" class="form-control elemenBlock" placeholder="Password" required>
									</div>
									<div class="form-group">
										<input type="password" name="password_confirmation" class="form-control elemenBlock" placeholder="Confirm Password" required>
									</div>
									<button type="submit" class="btn btn-primary elemenBlock fontNeuron fwNormal text-uppercase btnSubmit">
										REGISTER
									</button>
								</form>
							</div>
						</div>
					</div>

				</div>
			</div>
		</div>

	</div>

    <style>
        #form-messages {
            margin-top: 10px;
            padding: 10px;
            display: none;
            border-radius: 5px;
        }
        .success-message {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .error-message {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

    </style>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            document.getElementById("contactForm").addEventListener("submit", function(event) {
                event.preventDefault(); // Prevent normal form submission

                let form = this;
                let formData = new FormData(form);
                let submitButton = form.querySelector("button[type='submit']");
                let originalButtonText = submitButton.innerHTML;
                let formMessages = document.getElementById("form-messages");

                // Reset message box
                formMessages.style.display = "none";
                formMessages.innerHTML = "";

                // Disable button while processing
                submitButton.innerHTML = "Submitting...";
                submitButton.disabled = true;

                fetch("{{ route('contact.submit') }}", {
                    method: "POST",
                    body: formData,
                    headers: {
                        "X-Requested-With": "XMLHttpRequest",
                        "X-CSRF-TOKEN": document.querySelector('input[name="_token"]').value
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Display success message
                        formMessages.className = "success-message";
                        formMessages.innerHTML = "✅ Your message has been sent successfully!";
                        formMessages.style.display = "block";

                        // Reset the form
                        form.reset();
                    } else {
                        // Display error message
                        formMessages.className = "error-message";
                        formMessages.innerHTML = "❌ " + (data.message || "Message not sent. Please try again.");
                        formMessages.style.display = "block";
                    }
                })
                .catch(error => {
                    console.error("Error:", error);
                    formMessages.className = "error-message";
                    formMessages.innerHTML = "❌ An error occurred while submitting the form. Please try again.";
                    formMessages.style.display = "block";
                })
                .finally(() => {
                    // Restore button state
                    submitButton.innerHTML = originalButtonText;
                    submitButton.disabled = false;
                });
            });
        });
    </script>

	<!-- include jQuery library -->
    <script src="{{ asset('web/js/jquery.js') }}"></script>
    <script src="{{ asset('web/js/plugins.js') }}"></script>
    <script src="{{ asset('web/js/bootstrap-slider.min.js') }}"></script>
    <script src="{{ asset('web/js/jquery.main.js') }}"></script>
    <script src="{{ asset('web/js/init.js') }}"></script>
    <script>
        $(document).ready(function(){
            $('.main-slider').slick({
                slidesToShow: 1,
                slidesToScroll: 1,
                arrows: false,
                fade: true,
                asNavFor: '.nav-slider'
            });

            $('.nav-slider').slick({
                slidesToShow: 4, // Number of thumbnails visible
                slidesToScroll: 1,
                asNavFor: '.main-slider',
                dots: false,
                centerMode: true,
                focusOnSelect: true
            });
        });

    </script>


	



</body>
</html>