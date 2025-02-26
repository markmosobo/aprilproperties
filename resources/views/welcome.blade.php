<!DOCTYPE html>
<html>
<head>
	<!-- set the encoding of your site -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<!-- set the page title -->
	<title>April Properties - Home</title>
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
					<!-- introSlider -->
					<section class="slick-fade slickSlider introSlider">
						@if(count($sliderproperties) > 0)
						@foreach($sliderproperties as $property)
						<div>
							<!-- introSlide -->
							<article class="introSlide bgCover" style="background-image: url(web/images/img01.jpg);">
								<div class="container introSlideHolder">
									<div class="align">
										<!-- introSlideCaption -->
										<div class="introSlideCaption">
											<h1 class="text-uppercase fontNeuron">{!! $property->title !!}</h1>
											<div class="introSlideCaptionHolder">
												<address class="text-primary">
													<span class="icn"><i class="fi flaticon-pin-1"></i></span>
													<p>{!! $property->address !!}</p>
												</address>
												@if($property->property_status == 'rent' && $property->price_period == 'Month')
												<h2 class="fontNeuron">KES {!! number_format($property->price) !!} <strong class="fwNormal textUnit">/ monthly</strong></h2>
												@elseif($property->property_status == 'rent' && $property->price_period == 'Quarter')
												<h2 class="fontNeuron">KES {!! number_format($property->price) !!} <strong class="fwNormal textUnit">/ quarterly</strong></h2>
												@elseif($property->property_status == 'rent' && $property->price_period == 'Year')
												<h2 class="fontNeuron">KES {!! number_format($property->price) !!} <strong class="fwNormal textUnit">/ yearly</strong></h2>
												@else
												<h2 class="fontNeuron">KES {!! number_format($property->price) !!} <strong class="fwNormal textUnit">/ monthly</strong></h2>
												@endif
												<div class="btnsWrap">
							                        @if($property->property_status == 'rent')
													<a href="/properties/{{ $property->id }}" class="btn btn-info btnSmall">For Rent</a>
													@else
													<a href="/properties/{{ $property->id }}" class="btn btn-success btnSmall">For Sale</a>
													@endif
							                        @if($property->featured == 1)
													<a href="#" class="btn btn-info btnSmall">Featured</a>
													@endif
												</div>
											</div>
										</div>
									</div>
								</div>
							</article>
						</div>
						@endforeach
						@else
						<div>
							<!-- introSlide -->
							<article class="introSlide bgCover" style="background-image: url(web/images/img01.jpg);">
								<div class="container introSlideHolder">
									<div class="align">
										<!-- introSlideCaption -->
										<div class="introSlideCaption">
											<h1 class="text-uppercase fontNeuron">April Properties</h1>
											<div class="introSlideCaptionHolder">
											<address class="text-primary">
												<span class="icn"><i class="fa fa-info-circle"></i></span>
												<p>{{ Str::limit($about->description, 120, '...') }}</p>
											</address>

												<div class="btnsWrap">
													<a href="/about" class="btn btn-success btnSmall">Read More</a>
													<!-- <a href="/properties-for-rent" class="btn btn-info btnSmall">Properties For Rent</a> -->
												</div>
											</div>
										</div>
									</div>
								</div>
							</article>
						</div>
						<div>
							<!-- introSlide -->
							<article class="introSlide bgCover" style="background-image: url(web/images/img02.jpg);">
								<div class="container introSlideHolder">
									<div class="align">
										<!-- introSlideCaption -->
										<div class="introSlideCaption">
											<h1 class="text-uppercase fontNeuron">Contact Us</h1>
											<div class="introSlideCaptionHolder">
												<address class="text-primary">
													<span class="icn"><i class="fi flaticon-pin-1"></i></span>
													<p>{!! $contact->address !!} <br>Kenya</p>
												</address>
												<h2 class="fontNeuron"><strong class="fwNormal textUnit">{!! $contact->email !!}</strong></h2>
												<div class="btnsWrap">
													<a href="/contact" class="btn btn-danger btnSmall">Contact Us</a>
													<!-- <a href="#subscribe" class="btn btn-warning btnSmall">Subscribe</a> -->
												</div>
											</div>
										</div>
									</div>
								</div>
							</article>
						</div>
						<div>
							<!-- introSlide -->
							<article class="introSlide bgCover" style="background-image: url(web/images/img03.jpg);">
								<div class="container introSlideHolder">
									<div class="align">
										<!-- introSlideCaption -->
										<div class="introSlideCaption">
											<h1 class="text-uppercase fontNeuron">OUR MISSION</h1>
											<div class="introSlideCaptionHolder">
											<address class="text-primary">
												<span class="icn"><i class="fa fa-flag"></i></span>
												<p>{{ isset($mission) && $mission->mission ? Str::limit($mission->mission, 120, '...') : 'No mission available.' }}</p>
											</address>
	
											<div class="btnsWrap">
													<a href="/mission-vision" class="btn btn-success btnSmall">Read More</a>
													<a href="/our-values" class="btn btn-info btnSmall">Our Values</a>
												</div>
											</div>
										</div>
									</div>
								</div>
							</article>
						</div>
						@endif
					</section>
					<!-- findFormBlock -->
					<form action="#" class="bgWhite findFormBlock hasShadow">
						<div class="container">
							<h2 class="fontNeuron">FIND YOUR <span class="text-info">HOME</span></h2>
							<hr class="sep elemenBlock">
							<div class="row">
								<div class="col-xs-12 col-sm-6 col-md-3">
									<div class="form-group">
										<input type="text" class="form-control elemenBlock" placeholder="Enter Your Keyword&hellip;">
									</div>
								</div>
								<div class="col-xs-12 col-sm-6 col-md-3">
									<div class="form-group">
										<input type="text" class="form-control elemenBlock" placeholder="Location">
									</div>
								</div>
								<div class="col-xs-12 col-sm-6 col-md-3">
									<div class="form-group">
										<select data-placeholder="All Property Types" class="chosen-select">
											<option value="1">For Rent</option>
											<option value="2">For Sale</option>
											<option value="3">House</option>
											<option value="4">Property</option>
											<option value="5">Real Estate</option>
										</select>
									</div>
								</div>
								<div class="col-xs-12 col-sm-6 col-md-3">
									<div class="form-group">
										<select data-placeholder="All Property Types" class="chosen-select">
											<option value="1">For Rent</option>
											<option value="2">For Sale</option>
											<option value="3">House</option>
											<option value="4">Property</option>
											<option value="5">Real Estate</option>
										</select>
									</div>
								</div>
								<div class="col-xs-12 col-sm-6 col-md-3">
									<div class="form-group">
										<div class="price-wrapper">Price Range: From <b class="startValue">KES500</b> to <b class="endValue">KES500,000</b><!-- Filter by price interval: <b>€ 10</b><b>€ 1000</b> --></div>
										<input id="price-range" type="text" class="span2" value="" data-slider-min="500" data-slider-max="500000" data-slider-step="10" data-slider-value="[100000,400000]">
									</div>
								</div>
								<div class="col-xs-12 col-sm-6 col-md-3">
									<div class="row">
										<div class="col-xs-6">
											<div class="form-group">
												<select data-placeholder="Beds" class="chosen-select">
													<option value="1">Beds</option>
													<option value="1">Beds</option>
													<option value="1">Beds</option>
													<option value="1">Beds</option>
													<option value="1">Beds</option>
												</select>
											</div>
										</div>
										<div class="col-xs-6">
											<div class="form-group">
												<select data-placeholder="Baths" class="chosen-select">
													<option value="1">Baths</option>
													<option value="1">Baths</option>
													<option value="1">Baths</option>
													<option value="1">Baths</option>
													<option value="1">Baths</option>
												</select>
											</div>
										</div>
									</div>
								</div>
								<div class="col-xs-12 col-sm-6 col-md-3">
									<div class="form-group">
										<input type="text" class="form-control elemenBlock" placeholder="Area Min... (Sq Ft)">
									</div>
								</div>
								<div class="col-xs-12 col-sm-6 col-md-3">
									<div class="form-group">
										<select data-placeholder="Parking" class="chosen-select">
											<option value="1">Parking</option>
											<option value="1">Parking</option>
											<option value="1">Parking</option>
											<option value="1">Parking</option>
											<option value="1">Parking</option>
										</select>
									</div>
								</div>
							</div>
							<!-- orderRow -->
							<div class="row orderRow">
								<div class="col-xs-12 col-sm-3 order1">
									<!-- otherFeaturesOpener -->
									<a class="btnPlus otherFeaturesOpener text-capitalize" role="button" data-toggle="collapse" href="#otherFeaturescollapse" aria-expanded="false" aria-controls="otherFeaturescollapse">
										<i class="fas btnIcn fa-plus-circle text-info opener"></i>
										<i class="fas fa-minus-circle closer btnIcn text-info"></i>
										Others Features
									</a>
								</div>
								<div class="col-xs-12 order3">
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
								<div class="col-xs-12 col-sm-offset-6 col-sm-3 order2">
									<button type="button" class="btn btnSecondary text-uppercase fontNeuron pull-right">SEARCH</button>
								</div>
							</div>
						</div>
					</form>
					<!-- latestPostsBlock -->
					 @if(count($properties))
					<section class="latestPostsBlock container">
						<!-- rowHead -->
						<header class="row rowHead">
							<div class="col-xs-12 col-sm-5">
								<h1 class="fontNeuron blockH text-uppercase"><span class="bdrBottom">LATEST</span> <span class="textSecondary">PROPERTIES</span></h1>
							</div>
							<div class="col-xs-12 col-sm-7">
								<!-- postsFiltersList -->
								<ul class="list-unstyled postsFiltersList text-capitalize text-center isoFiltersList">
									<li class="active"><a href="#">All</a></li>
									<li><a href="#" data-filter=".rent">For Rent</a></li>
									<li><a href="#" data-filter=".sale">For Sale</a></li>
								</ul>
							</div>
						</header>
						<!-- isoContentHolder -->
						<div class="isoContentHolder">
							<div class="row">
								@foreach($properties as $property)
								<div class="col-xs-12 col-sm-6 col-md-4 col isoCol sale">
									<!-- postColumn -->
									<article class="postColumn hasOver bgWhite">
										<div class="aligncenter">
											<!-- postColumnImageSlider -->
											<div class="slick-carousel slickSlider postColumnImageSlider">
												@foreach($property->images as $item)
												<div>
													<div class="imgHolder">
														<a href="#">
															<img src="{{ asset('storage/properties/' . $item->name) }}" alt="image description">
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
										@endif										<!-- postColumnFoot -->
										<footer class="postColumnFoot">
											<ul class="list-unstyled">
												<li>
													<strong class="fwNormal elemenBlock text-primary">Area</strong>
													<strong class="fwNormal elemenBlock">2100 m2</strong>
												</li>
												<li>
													<strong class="fwNormal elemenBlock text-primary">Beds</strong>
													<strong class="fwNormal elemenBlock">3</strong>
												</li>
												<li>
													<strong class="fwNormal elemenBlock text-primary">Baths</strong>
													<strong class="fwNormal elemenBlock">2</strong>
												</li>
												<li>
													<strong class="fwNormal elemenBlock text-primary">Garages</strong>
													<strong class="fwNormal elemenBlock">1</strong>
												</li>
											</ul>
										</footer>
									</article>
								</div>
								@endforeach
							</div>
						</div>
						<div class="row text-center btnHolder">
							<a href="/properties-for-sale-rent" class="btn btn-primary btnPrimaryOutline text-capitalize fontNeuron">Show More Property</a>
						</div>
					</section>
					@endif
					<!-- mostPostsBlock -->
				
					<!-- servicesFetaureBlock -->
					<section class="servicesFetaureBlock container">
						<h1 class="fontNeuron blockH text-uppercase"><span class="bdrBottom">OUR</span> <span class="textSecondary">SERVICES</span></h1>
						<!-- servicesFetauresList -->
						<ul class="servicesFetauresList list-unstyled text-center">
							<li>
								<a href="#">
									<span class="icnHolder roundedCircle"><i class="fi flaticon-house"></i></span>
									<h2 class="fontNeuron text-capitalize">Property Valuation</h2>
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
					 @if(count($team) > 0)
					<section class="bgWhite ourAgentBlock">
						<div class="container">
							<h1 class="fontNeuron blockH text-uppercase"><span class="bdrBottom">OUR</span> <span class="textSecondary">TEAM</span></h1>
							<div class="row">
								<!-- profilesSlider -->
								<div class="four-slider slickSlider profilesSlider">
									@foreach($team as $item)
									<div>
										<div class="col-xs-12">
											<!-- profileColumn -->
											<article class="profileColumn hasOver">
												<div class="aligncenter">
													<a href="agent-detail.html">
														<img src="{{ asset('storage/team/' . $item->image) }}" alt="Member Image">
													</a>
												</div>
												<div class="textWrap">
													<h2 class="fontNeuron text-capitalize"><a href="agent-detail.html">{!! $item->first_name !!} {!! $item->last_name !!}</a></h2>
													<h3 class="fwNormal text-capitalize">{!! $item->description !!}</h3>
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
									<div>
								</div>
							</div>
						</div>
					</section>
					@endif
					<!-- testimonilasBlock -->
					@if(count($testimonials) > 0)
					<section class="testimonilasBlock">
						<div class="container">
							<h1 class="fontNeuron blockH text-uppercase"><span class="bdrBottom">OUR</span> <span class="textSecondary">Testimonials</span></h1>
							<div class="row">
								<div class="col-xs-12 col-md-8 col-md-offset-2">
									<!-- testimonialSlider -->
									<div class="slickSlider testimonial-carousel testimonialSlider">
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
					@endif
					<!-- newsNstoriesBlock -->
					 @if(count($blogs) > 0)
					<section class="bgWhite newsNstoriesBlock">
						<div class="container">
							<h1 class="fontNeuron blockH text-uppercase"><span class="bdrBottom">NEWS AND</span> <span class="textSecondary">STORIES</span></h1>
							<div class="row">
								<!-- newsCarousel -->
								<div class="news-posts-carousel slickSlider newsCarousel">
									@foreach($blogs as $blog)
									<div>
										<div class="col-xs-12">
											<!-- newsPostColumn -->
											<article class="newsPostColumn">
												<div class="aligncenter">
													<a href="/blogs/{{ $blog->id }}">
														<img src="{{ asset('storage/blogs/' . $blog->image_path) }}" alt="image description">
													</a>
												</div>
												<h2 class="fontNeuron"><a href="/blogs/{{ $blog->id }}">{!! $blog->title !!}</a></h2>
												<p>
													<!-- <a href="#" class="btn btnSmall btn-info">Ali Tufan</a> -->
													<time datetime="2011-01-12">{{ $blog->created_at->format('F j, Y') }}
													</time>
													<!-- <a href="#" class="commentsCount">12 comment</a> -->
												</p>
												<footer class="PostColumnFoot">
													<a href="/blogs/{{ $blog->id }}" class="elemenBlock readMore text-capitalize">Read Article <i class="fi flaticon-arrows readMoreIcn"></i></a>
												</footer>
											</article>
										</div>
									</div>
									@endforeach
								</div>
							</div>
						</div>
					</section>
					@endif
					<!-- sponsorsBlock -->
					@if(count($partners) > 0)
					<section class="container sponsorsBlock">
						<h1 class="fontNeuron blockH text-uppercase"><span class="bdrBottom">OUR</span> <span class="textSecondary">PARTNERS</span></h1>
						<!-- LogosCarousel -->
						<div class="logos-slider slickSlider LogosCarousel">
							@foreach($partners as $partner)
							<div>
								<!-- logoColumn -->
								<div class="logoColumn">
									<a href="#">
										<img src="{{ asset('storage/partners/' . $partner->image) }}" alt="image">
									</a>
								</div>
							</div>
							@endforeach
						</div>
					</section>
					@endif
					<!-- signupFormAside -->
					<form action="#" id="subscribe" class="bgWhite signupFormAside">
						<div class="container signupFormAsideHolder">
							<span class="icnAbsolute elemenBlock fi flaticon-message"></span>
							<div class="col-xs-12 col-md-offset-2 col-md-6">
								<h3 class="fontNeuron textSecondary">Sign up for our newsletter.</h3>
								<p>Newsletters are sent weekly.</p>
							</div>
							<div class="col-xs-12 col-md-4">
								<div class="form-group">
									<input type="email" id="email" class="form-control elemenBlock" placeholder="Your email">
									<button type="button" class="buttonReset fi flaticon-navigation"></button>
								</div>
							</div>
						</div>
					</form>
				</main>
			</div>
			<!-- pageFooterBlock -->
			@include('partials.footer')
			<div id="loader" class="loader-holder">
				<div class="block"><img src="web/images/svg/puff.svg" width="100" alt="loader"></div>
		    </div>
		</div>
		<!-- pagePopupWrap -->
		<div class="popup-holder">
			<div id="popup1" class="lightbox-demo">
				<div class="popupHolderWrap bgLightDark center-block popupLarge popupLoginFrom">
					<ul class="list-unstyled popupTabsetList text-center fwBold text-uppercase fontNeuron">
						<li class="active"><a href="#tab01">LOGIN</a></li>
						<li><a href="#tab02">REGISTER</a></li>
					</ul>
					<div class="tab-content">
						<!-- LOGIN TAB -->
						<div id="tab01" class="tab-active">
							<div class="popupColsHolder">
								<div class="col bgWhite">
									<form action="{{ route('login') }}" method="POST">
										@csrf
										<div class="form-group">
											<input type="email" name="email" class="form-control elemenBlock" placeholder="Email Address" required>
										</div>
										<div class="form-group">
											<input type="password" name="password" class="form-control elemenBlock" placeholder="Password" required>
										</div>
										<div class="form-group">
											<label class="fwNormal customLabelCheck">
												<input type="checkbox" name="remember" class="customFormInputReset">
												<span class="fakeCheckbox"></span>
												<span class="fakeLabel">Remember me</span>
											</label>
										</div>
										<button type="submit" class="btn btnSecondary elemenBlock fontNeuron fwNormal text-uppercase btnSubmit">LOGIN</button>
										<a href="{{ route('password.request') }}" class="linkForget">Forgot Password?</a>
									</form>
								</div>
								<div class="col">
									<p>You Can Login using your Facebook Profile or Google account</p>
									<button type="button" class="btnSocial btnFb elemenBlock"><i class="fab fa-facebook-f btnIco"></i> Facebook Connect</button>
									<button type="button" class="btnSocial btnTw elemenBlock"><i class="fab fa-twitter btnIco"></i> Twitter Connect</button>
									<button type="button" class="btnSocial btnG elemenBlock"><i class="fab fa-google btnIco"></i> Google Connect</button>
								</div>
							</div>
						</div>

						<!-- REGISTER TAB -->
						<div id="tab02">
							<div class="popupColsHolder">
								<div class="col bgWhite">
									<form action="{{ route('register') }}" method="POST">
										@csrf
										<div class="form-group">
											<input type="text" name="name" class="form-control elemenBlock" placeholder="Full Name" required>
										</div>
										<div class="form-group">
											<input type="text" name="username" class="form-control elemenBlock" placeholder="User Name" required>
										</div>
										<div class="form-group">
											<input type="password" name="password" class="form-control elemenBlock" placeholder="Password" required>
										</div>
										<div class="form-group">
											<input type="password" name="password_confirmation" class="form-control elemenBlock" placeholder="Confirm Password" required>
										</div>
										<div class="form-group">
											<input type="email" name="email" class="form-control elemenBlock" placeholder="Email Address" required>
										</div>
										<div class="form-group">
											<select name="type" class="chosen-select form-control" required>
												<option value="">Select Type</option>
												<option value="For Rent">For Rent</option>
												<option value="For Sale">For Sale</option>
												<option value="House">House</option>
												<option value="Property">Property</option>
												<option value="Real Estate">Real Estate</option>
											</select>
										</div>
										<div class="form-group">
											<label class="fwNormal customLabelCheck">
												<input type="checkbox" class="customFormInputReset" checked required>
												<span class="fakeCheckbox"></span>
												<span class="fakeLabel">I have read and agree to the Terms of Service.</span>
											</label>
										</div>
										<button type="submit" class="btn btn-primary elemenBlock fontNeuron fwNormal text-uppercase btnSubmit">REGISTER</button>
									</form>
								</div>
								<div class="col">
									<p>You Can Register using your Facebook Profile or Google account</p>
									<button type="button" class="btnSocial btnFb elemenBlock"><i class="fab fa-facebook-f btnIco"></i> Facebook Connect</button>
									<button type="button" class="btnSocial btnTw elemenBlock"><i class="fab fa-twitter btnIco"></i> Twitter Connect</button>
									<button type="button" class="btnSocial btnG elemenBlock"><i class="fab fa-google btnIco"></i> Google Connect</button>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>


	</div>
	<!-- include jQuery library -->
	<script src="web/js/jquery.js"></script>
	<script src="web/js/plugins.js"></script>
	<script src="web/js/bootstrap-slider.min.js"></script>
	<script src="web/js/jquery.main.js"></script>
	<script type="text/javascript" src="web/js/init.js"></script>

</body>
</html>