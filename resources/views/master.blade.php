<!DOCTYPE html>
<html>
<head>
	<!-- set the encoding of your site -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<!-- set the page title -->
	<title>April Properties -   @yield('title')</title>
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
					@yield('content')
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
	<script src="web/js/jquery.js"></script>
	<script src="web/js/plugins.js"></script>
	<script src="web/js/bootstrap-slider.min.js"></script>
	<script src="web/js/jquery.main.js"></script>
	<script type="text/javascript" src="web/js/init.js"></script>

	



</body>
</html>