<!DOCTYPE html>
<html>
<head>
	<!-- set the encoding of your site -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<!-- set the page title -->
	<title>April Properties -   {!! $blog->title !!}</title>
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
					<!-- twoColumns -->
					<section class="twoColumns container">
						<!-- contentFiltersHeadingWrap -->
						<header class="contentFiltersHeadingWrap row">
							<div class="col-xs-12 col-sm-10">
								<!-- breadcrumb -->
								<ol class="breadcrumb breadcrumb1">
									<li><a href="#">Home</a></li>
									<li><a href="/blogs">Blogs</a></li>
									<li class="active">{!! $blog->title !!}</li>
								</ol>
								<h1 class="fontNeuron">{!! $blog->title !!}</h1>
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
							<div class="col-xs-12 col-md-8">
								<!-- content -->
								<div id="content">
									<div class="post-detail">
										<!-- newsPostColumn -->
										<article class="accountData newsPostColumn newsPostColumn2 bgWhite bdr-none mb-30">
											<div class="aligncenter">
												<img src="{{ asset('storage/blogs/' . $blog->image_path) }}" alt="image description">
											</div>
											<h2 class="fontNeuron">{!! $blog->title !!}</h2>
											<p>
												<a href="#" class="btn btnSmall btn-info">{!! $blog->author->first_name !!} {!! $blog->author->last_name !!}</a>
												<time datetime="2011-01-12">{{ $blog->created_at->format('F j, Y') }}</time>
												<!-- <a href="#" class="commentsCount">12 comment</a> -->
											</p>
											<p>{!! $blog->content !!}</p>
										</article>
										<!-- <div class="accountData tags bgWhite">
											<h3 class="fontNeuron fwBold text-capitalize">Tags</h3>
											<ul class="list-unstyled widgetTaglist">
												<li><a href="#">Apartment</a></li>
												<li><a href="#">Luxury </a></li>
												<li><a href="#">Real Estate</a></li>
												<li><a href="#">LemanHouse</a></li>
												<li><a href="#">For Rent</a></li>
											</ul>
										</div> -->
										<!-- <div class="accountData arrowbox bgWhite">
											<span class="pull-left">Prev Post
												<em>10 Things Your Competitors </em>
											</span>
											<span class="pull-right">
												Next Post
												<em>About Real Estate</em>
											</span>
										</div> -->

									</div>
								</div>
							</div>
							<div class="col-xs-12 col-md-4">
	                          	<!-- sidebar -->
								<aside id="sidebar">
									<!-- widgetCalc -->
									<section class="widget widgetPadding widgetCalc bgWhite">
										<!-- widgetCalcForm -->
										<form action="#" class="widgetSearchForm">
											<div class="form-group">
												<input type="text" class="form-control elemenBlock" placeholder="Search">
												<button type="submit" class="elemenBlock btn btnSecondary fontNeuron text-uppercase bdr-none"><i class="fi flaticon-search"></i></button>
											</div>
										</form>
									</section>
									<section class="widget widgetPadding widgetCalc bgWhite">
										<h3 class="fontNeuron fwBold text-capitalize">Categories</h3>
										<ul class="list-unstyled widgetCategoryList">
                                            @foreach($blogcategories as $category)
											<li><a href="#">{!! $category->name !!}</a></li>
                                            @endforeach
										</ul>
									</section>
									<!-- widgetRecentPosts -->
									<section class="widget widgetPadding widgetRecentPosts bgWhite">
										<h3 class="fontNeuron fwBold text-capitalize">Recent Post</h3>
										<!-- widgetRecentPostsList -->
										<ul class="list-unstyled widgetRecentPostsList padlReset">
                                            @foreach($recentblogs as $blog)
											<li>
												<div class="alignleft">
													<a href="/blogs/{{ $blog->id }}">
                                                        <img src="{{ asset('storage/blogs/' . $blog->image_path) }}" alt="image description"></a>
												</div>
												<div class="descrWrap">
													<h4 class="fontNeuron fwBold"><a href="/blogs/{{ $blog->id }}">{!! $blog->title !!}</a></h4>
													<p>{{ $blog->created_at->format('F j, Y') }}</p>
												</div>
											</li>
                                            @endforeach
										</ul>
									</section>
								</aside>
                    		</div>
                        </div>
					</section>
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


	<!-- include jQuery library -->
    <script src="{{ asset('web/js/jquery.js') }}"></script>
    <script src="{{ asset('web/js/plugins.js') }}"></script>
    <script src="{{ asset('web/js/bootstrap-slider.min.js') }}"></script>
    <script src="{{ asset('web/js/jquery.main.js') }}"></script>
    <script src="{{ asset('web/js/init.js') }}"></script>



	



</body>
</html>