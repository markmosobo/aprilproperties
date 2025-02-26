<div class="pageFooterBlock">
				<!-- pageAside -->
				<aside class="pageAside textWhite">
					<div class="container">
						<div class="row">
							<div class="col-xs-12 col-sm-4 col">
								<h2 class="fontNeuron fwSemi text-uppercase">April Properties</h2>
								<p>We specialize in buying, selling, renting, managing, or developing properties, including residential homes, commercial buildings, land, and industrial spaces.</p>
								<address>
									<dl>
										<dt><i class="fi flaticon-navigation"></i></dt>
										<dd>{!! $contact->address !!}</dd>
										<dt><i class="fi flaticon-24-hours"></i></dt>
										<dd><a href="tel:+12463450695">+254{{ substr(ltrim($contact->phone, '0'), -9) }}</a></dd>
										<dt><i class="fi flaticon-mail"></i></dt>
										<dd><a href="mailto:info@homesweet.com">{!! $contact->email !!}</a></dd>
									</dl>
								</address>
							</div>
							<!-- ftNav -->
							<nav class="col-xs-12 ftNav col-sm-4 col">
								<h2 class="fontNeuron fwSemi text-uppercase">Useful Links</h2>
								<div class="ftNavListsHolder">
									<ul class="list-unstyled">
										<li><a href="#">Terms of Use</a></li>
										<li><a href="/about">About US</a></li>
										<li><a href="#">Privacy Policy</a></li>
										<li><a href="/contact">Contact Support</a></li>
										<li><a href="#">Careers</a></li>
										<li><a href="/properties-faqs">FAQs</a></li>
									</ul>
									<ul class="list-unstyled">
										<li><a href="/properties-faqs">FAQ</a></li>
										<li><a href="/blogs">Blog</a></li>
										<li><a href="/team">Our Agents</a></li>
										<li><a href="#">How It Works</a></li>
										<li><a href="/contact">Contact</a></li>
									</ul>
								</div>
							</nav>
							<div class="col-xs-12 col-sm-4 col">
								<h2 class="fontNeuron fwSemi text-uppercase">LATEST BLOGS</h2>
								<!-- postsWidgetList -->
								<ul class="list-unstyled postsWidgetList">
									@foreach($footerblogs as $blog)
									<li>
										<div class="alignleft">
											<a href="/blogs/{{ $blog->id }}">
												<img src="{{ asset('storage/blogs/' . $blog->image_path) }}" alt="image description">
											</a>
										</div>
										<div class="descrWrap">
											<h3 class="fwNormal"><a href="/blogs/{{ $blog->id }}">{!! $blog->title !!}</a></h3>
											<h4 class="fwSemi">{{ $blog->created_at->format('F j, Y') }}
											</h4>
										</div>
									</li>
									@endforeach
								</ul>
							</div>
						</div>
					</div>
				</aside>
				<!-- pageFooter -->
				<footer id="pageFooter">
					<div class="container pageFooterHolder">
						<div class="row">
							<div class="col-xs-12 col-sm-push-6 col-sm-6">
								<!-- pageFooterSocial -->
								<ul class="socialNetworks list-unstyled pageFooterSocial">
									<li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
									<li><a href="#"><i class="fab fa-twitter"></i></a></li>
									<li><a href="#"><i class="fab fa-instagram"></i></a></li>
									<li><a href="#"><i class="fab fa-pinterest"></i></a></li>
									<li><a href="#"><i class="fab fa-dribbble"></i></a></li>
									<li><a href="#"><i class="fab fa-google"></i></a></li>
								</ul>
							</div>
							<div class="col-xs-12 col-sm-pull-6 col-sm-6">
								<p>{{ now()->year }} <a href="#">April Properties</a> - All rights reserved</p>
							</div>
						</div>
					</div>
				</footer>
				<!-- btnScrollToTop -->
				<a href="#pageWrapper" class="btnScrollToTop smooth textWhite">Scroll Top <i class="fi flaticon-arrows btnScrollIcn"></i></a>
				<span class="bgCover elemenBlock" style="background-image: url(images/img21.jpg);"></span>
			</div>