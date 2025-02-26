@extends('master')

@section('title', 'Our Values')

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
									<li><a href="#">Home</a></li>
									<li class="active">Agencies</li>
								</ol>
								<h1 class="fontNeuron">Agencies List</h1>
							</div>
							<div class="col-xs-12 col-sm-2">
								<!-- viewFilterLinks -->
								<ul class="list-unstyled viewFilterLinks">
									<li><a href="#"><i class="fi flaticon-share"></i></a></li>
									<li><a href="#"><i class="fi flaticon-printer"></i></a></li>
								</ul>
							</div>
						</header>
						<!-- userProfile -->
                      <div class="userProfile">
                        <div class="row">
                          <div class="col-xs-12 col-sm-12 col-md-8">
                            <!-- accountData -->
                            <div class="accountData style2">
	                            <div class="accountHolder">
	                              <div class="imgProfile">
	                                <div class="imgThumbnail">
	                                  <img src="images/img60.jpg" alt="image description">
	                                </div>
	                              </div>
	                              <div class="accountContent">
	                              	<strong class="title fontNeuron">All American Real Estate</strong>
	                              	<span class="sub-title"><i class="fi flaticon-pin"></i> London, United Kingdom</span>
	                              	<p>Ut euismod ultricies sollicitudin. Curabitur sed dapibus neque. Nam in mauris quis libero sodales eleifend. tristique turpis, et iaculis mi tortor finibus.</p>
	                              	<div class="contactInfo">
										<address class="adr">
											<div class="item">
												<i class="fi flaticon-24-hours"></i>
												<span class="text"><a href="tel:+12463450695">+1 246-345-0695</a></span>
											</div>
											<div class="item">
												<i class="fi flaticon-mail"></i>
												<span class="text"><a href="mailto:info@LemanHouse.com">info@LemanHouse.com</a></span>
											</div>
										</address>
									</div>
									<ul class="list-unstyled socialNetworks profileColumnSocial">
										<li><a href="#" tabindex="0"><i class="fab fa-facebook-f"></i></a></li>
										<li><a href="#" tabindex="0"><i class="fab fa-twitter"></i></a></li>
										<li><a href="#" tabindex="0"><i class="fab fa-instagram"></i></a></li>
										<li><a href="#" tabindex="0"><i class="fab fa-google"></i></a></li>
									</ul>
									<span class="btn btnSmall btn-success text-capitalize">For Sale: 12</span>
									<span class="btn btnSmall btn-info text-capitalize">For Rent: 14</span>
	                              </div>
	                            </div>
                            </div>
                            <div class="tabSetholder bgWhite">
                            	<ul class="list-unstyled tabset">
							        <li class="active">
							            <a href="#tab1-0">Overview </a>
							        </li>
							        <li>
							            <a href="#tab2-0">Find on Map </a>
							        </li>
							        <li>
							            <a href="#tab3-0">Agents</a>
							        </li>
							    </ul>
							    <div class="tab-content">
							        <div id="tab1-0">
							        	<p>With technology being a major theme in most businesses worldwide, Agency has embraced it totally. We have links to all major property portals to ensure we achieve the widest and best marketing exposure for our clients. Agency are committed to providing each of our clients with relevant and reliable information using our knowledge, professionalism and integrity helping them keep ahead of London’s fast-paced property market.</p>
							        	<p>Vivamus vel lacus lacinia, condimentum nunc non, iaculis diam. Proin in mollis augue, eget fermentum quam. Donec semper purus ut ante tempus gravida. Quisque et ante orci. Sed venenatis turpis mi, non varius justo scelerisque id. Maecenas fermentum nunc sed maximus efficitur. Pellentesque nec turpis</p>
							        </div>
							        <div id="tab2-0">
							        	<iframe src="https://www.google.com/maps/embed?pb=!1m23!1m12!1m3!1d39733.11938503574!2d-0.1627775524531611!3d51.5073456865004!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!4m8!3e0!4m5!1s0x47d8a00baf21de75%3A0x52963a5addd52a99!2sLondon%2C+United+Kingdom!3m2!1d51.5073509!2d-0.1277583!4m0!5e0!3m2!1sen!2s!4v1530281946864" width="100%" height="400" frameborder="0" style="border:0" allowfullscreen=""></iframe>
							        </div>
							        <div id="tab3-0">
							        	<div class="col-xs-12 col-sm-4">
								        	<article class="profileColumn hasOver style2">
												<div class="aligncenter">
													<a href="agent-detail.html">
														<img src="images/img14.jpg" alt="Veronica Green Sales Executive">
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
										<div class="col-xs-12 col-sm-4">
											<article class="profileColumn hasOver style2">
												<div class="aligncenter">
													<a href="agent-detail.html">
														<img src="images/img14.jpg" alt="Veronica Green Sales Executive">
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
										<div class="col-xs-12 col-sm-4">
											<article class="profileColumn hasOver style2">
												<div class="aligncenter">
													<a href="agent-detail.html">
														<img src="images/img14.jpg" alt="Veronica Green Sales Executive">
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
							        </div>
							    </div>
                            </div>
                            <header class="row rowHead rowHead2">
								<div class="col-xs-12">
									<!-- postsFiltersList -->
									<ul class="list-unstyled postsFiltersList postsFiltersList2 text-capitalize text-center isoFiltersList pull-right">
										<li class="active"><a href="#">All</a></li>
										<li><a href="#" data-filter=".rent">For Rent</a></li>
										<li><a href="#" data-filter=".sale">For Sale</a></li>
									</ul>
								</div>
							</header>
                            <article class="postColumn__ListView hasOver bgWhite">
								<div class="alignleft noShrink">
									<!-- postColumnImageSlider -->
									<div class="slick-carousel slickSlider postColumnImageSlider">
										<div>
											<div class="imgHolder">
												<a href="properties-single1.html">
													<img src="images/img31.jpg" alt="image description">
												</a>
											</div>
										</div>
										<div>
											<div class="imgHolder">
												<a href="properties-single1.html">
													<img src="images/img31.jpg" alt="image description">
												</a>
											</div>
										</div>
										<div>
											<div class="imgHolder">
												<a href="properties-single1.html">
													<img src="images/img31.jpg" alt="image description">
												</a>
											</div>
										</div>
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
								<div class="descrWrap">
									<h2 class="fontNeuron text-capitalize"><a href="properties-single1.html">Elegant studio flat</a></h2>
									<address>
										<span class="icn"><i class="fi flaticon-pin-1"></i></span>
										<p>The Village, Jersey City, NJ 07302, USA </p>
									</address>
									<div class="stampWrap">
										<span class="btn btnSmall btn-success text-capitalize">For Sale</span>
										<time datetime="2011-01-12" class="timing">1 day ago</time>
									</div>
									<div class="priceWrap">
										<h3 class="fontNeuron fwSemi"><span class="textSecondary">$ 490,000</span> <span class="textUnit fwNormal">/ monthly</span></h3>
										<!-- linkDistributer -->
										<a href="#" class="linkDistributer text-capitalize hidden-xs-ph"><i class="distributerIcn fi flaticon-social"></i> ali tufan</a>
									</div>
									<!-- postColumnFoot -->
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
								</div>
							</article>
							<article class="postColumn__ListView hasOver bgWhite">
								<div class="alignleft noShrink">
									<!-- postColumnImageSlider -->
									<div class="slick-carousel slickSlider postColumnImageSlider">
										<div>
											<div class="imgHolder">
												<a href="properties-single1.html">
													<img src="images/img33.jpg" alt="image description">
												</a>
											</div>
										</div>
										<div>
											<div class="imgHolder">
												<a href="properties-single1.html">
													<img src="images/img33.jpg" alt="image description">
												</a>
											</div>
										</div>
										<div>
											<div class="imgHolder">
												<a href="properties-single1.html">
													<img src="images/img33.jpg" alt="image description">
												</a>
											</div>
										</div>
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
								<div class="descrWrap">
									<h2 class="fontNeuron text-capitalize"><a href="properties-single1.html">4 Bedroom New House For Sale</a></h2>
									<address>
										<span class="icn"><i class="fi flaticon-pin-1"></i></span>
										<p>The Village, Jersey City, NJ 07302, USA </p>
									</address>
									<div class="stampWrap">
										<span class="btn btnSmall btn-success text-capitalize">For Sale</span>
										<time datetime="2011-01-12" class="timing">1 day ago</time>
									</div>
									<div class="priceWrap">
										<h3 class="fontNeuron fwSemi"><span class="textSecondary">$ 490,000</span> <span class="textUnit fwNormal">/ monthly</span></h3>
										<!-- linkDistributer -->
										<a href="#" class="linkDistributer text-capitalize hidden-xs-ph"><i class="distributerIcn fi flaticon-social"></i> ali tufan</a>
									</div>
									<!-- postColumnFoot -->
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
								</div>
							</article>
							<article class="postColumn__ListView hasOver bgWhite">
								<div class="alignleft noShrink">
									<!-- postColumnImageSlider -->
									<div class="slick-carousel slickSlider postColumnImageSlider">
										<div>
											<div class="imgHolder">
												<a href="properties-single1.html">
													<img src="images/img34.jpg" alt="image description">
												</a>
											</div>
										</div>
										<div>
											<div class="imgHolder">
												<a href="properties-single1.html">
													<img src="images/img34.jpg" alt="image description">
												</a>
											</div>
										</div>
										<div>
											<div class="imgHolder">
												<a href="properties-single1.html">
													<img src="images/img34.jpg" alt="image description">
												</a>
											</div>
										</div>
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
								<div class="descrWrap">
									<h2 class="fontNeuron text-capitalize"><a href="properties-single1.html">Villa on Hollywood Boulevard </a></h2>
									<address>
										<span class="icn"><i class="fi flaticon-pin-1"></i></span>
										<p>The Village, Jersey City, NJ 07302, USA </p>
									</address>
									<div class="stampWrap">
										<span class="btn btnSmall btn-success text-capitalize">For Sale</span>
										<time datetime="2011-01-12" class="timing">1 day ago</time>
									</div>
									<div class="priceWrap">
										<h3 class="fontNeuron fwSemi"><span class="textSecondary">$ 490,000</span> <span class="textUnit fwNormal">/ monthly</span></h3>
										<!-- linkDistributer -->
										<a href="#" class="linkDistributer text-capitalize hidden-xs-ph"><i class="distributerIcn fi flaticon-social"></i> ali tufan</a>
									</div>
									<!-- postColumnFoot -->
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
								</div>
							</article>
                          </div>
                          <div class="col-xs-12 col-sm-12 col-md-4">
                           <!-- contactFormPage -->
							<div class="contactFormPage mb-30">
								<h4 class="fontNeuron">Contact All American Real Estate</h4>
								<form>
									<div class="row">
										<div class="col-xs-12">
											<div class="form-group">
												<input type="text" placeholder="Your Name" class="form-control">
											</div>
										</div>
										<div class="col-xs-12">
											<div class="form-group">
												<input type="tel" placeholder="Phone" class="form-control">
											</div>
										</div>
										<div class="col-xs-12">
											<div class="form-group">
												<input type="email" placeholder="Email" class="form-control">
											</div>
										</div>
									</div>
									<div class="form-group">
										<textarea class="form-control" placeholder="Hi Jennie Wilson, I saw your profile on LemanHouse and wanted to see if you could help me"></textarea>
									</div>
									<button type="submit" class="btn btnDark fontNeuron buttonXL">Send Message</button>
								</form>
							</div>
							<div class="widget widgetPadding widgetCalc bgWhite">
								<h3 class="fontNeuron fwBold text-capitalize">Opening Time</h3>
								<ul class="list-unstyled OpeningTimelist">
									<li><span class="day pull-left">Monday</span><time class="pull-right" datetime="2018-03-02 20:00">:  12:15 am - 12:15 am</time></li>
									<li><span class="day pull-left">Tuesday</span><time class="pull-right" datetime="2018-03-02 20:00">:  12:15 am - 12:15 am</time></li>
									<li><span class="day pull-left">Wendnesday</span><time class="pull-right" datetime="2018-03-02 20:00">:  12:15 am - 12:15 am</time></li>
									<li><span class="day pull-left">Thursday</span><time class="pull-right" datetime="2018-03-02 20:00">:  12:15 am - 12:15 am</time></li>
									<li><span class="day pull-left">Friday</span><time class="pull-right" datetime="2018-03-02 20:00">:  12:15 am - 12:15 am</time></li>
									<li><span class="day pull-left">Saturday</span><time class="pull-right clr" datetime="2018-03-02 20:00">:  Closed</time></li>
									<li><span class="day pull-left">Sunday</span><time class="pull-right clr" datetime="2018-03-02 20:00">:  Closed</time></li>
								</ul>
							</div>
                          </div>
                        </div>
                      </div>
					</section>

@endsection