@extends('master')

@section('title', 'Contact Us')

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
                            <li><a href="/">Home</a></li>
                            <li class="active">@yield('title')</li>
                        </ol>
                        <h1 class="fontNeuron textWhite">@yield('title')</h1>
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
    <!-- mapFull -->
    <div class="map-area mapPlacer">
    <!-- <div id="map-container">
        <div id="map_div">&nbsp;</div>
    </div> -->
    </div>
    <!-- content -->
    <section id="content" class="container pabIndent">
        <!-- contentFiltersHeadingWrap -->
        <header class="contentFiltersHeadingWrap row">
            <div class="col-xs-12 col-sm-10">
                <!-- breadcrumb -->
                <ol class="breadcrumb breadcrumb1">
                    <li><a href="#">Home</a></li>
                    <li class="active">@yield('title')</li>
                </ol>
                <h1 class="fontNeuron">@yield('title')</h1>
            </div>
            <div class="col-xs-12 col-sm-2">
                <!-- viewFilterLinks -->
                <ul class="list-unstyled viewFilterLinks">
                    <li><a href="#"><i class="fi flaticon-share"></i></a></li>
                    <li><a href="#"><i class="fi flaticon-printer"></i></a></li>
                </ul>
            </div>
        </header>
        <!-- contactMain -->
        <div class="contactMain">
            <div class="row flexSameHeight">
                <div class="col-xs-12 col-sm-7 col-md-8">
                    <!-- contactFormPage -->
                    <div class="contactFormPage">
                        <h4 class="fontNeuron">Send Us Message</h4>
                        <form id="contactForm" method="POST" action="{{ route('contact.submit') }}">
                            @csrf
                            <div class="row">
                                <div class="col-xs-12 col-md-6">
                                    <div class="form-group">
                                        <input type="text" name="name" placeholder="Your Name" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-xs-12 col-md-6">
                                    <div class="form-group">
                                        <input type="email" name="email" placeholder="Email" class="form-control" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-xs-12 col-md-6">
                                    <div class="form-group">
                                        <input type="tel" name="phone" placeholder="Phone Number" class="form-control" required>
                                    </div>
                                </div>
                                <div class="col-xs-12 col-md-6">
                                    <div class="form-group">
                                        <input type="url" name="website" placeholder="Subject" class="form-control">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <textarea class="form-control" name="message" placeholder="Message" required></textarea>
                            </div>
                            <div id="msgSubmit" class="form-message hidden"></div>
                            <button type="submit" class="btn btnDark fontNeuron buttonXL">Submit</button>
                        </form>

                    </div>
                </div>
                <div class="col-xs-12 col-sm-5 col-md-4">
                    <!-- contactInfoPage -->
                    <div class="contactInfoPage">
                        <h4 class="fontNeuron">Get In Touch</h4>
                        <p>Please note we do sell houses, we are a real estate company. For any questions regarding a property please contact us.</p>
                        <address class="adr">
                            <div class="item">
                                <i class="fi flaticon-navigation"></i>
                                <span class="text">{!! $contact->address !!}</span>
                            </div>
                            <div class="item">
                                <i class="fi flaticon-24-hours"></i>
                                <span class="text"><a href="#">+254{{ substr(ltrim($contact->phone, '0'), -9) }}</a></span>
                            </div>
                            <div class="item">
                                <i class="fi flaticon-24-hours"></i>
                                <span class="text"><a href="#">+254{{ substr(ltrim($contact->phone_2, '0'), -9) }}</a></span>
                            </div>
                            <div class="item">
                                <i class="fi flaticon-mail"></i>
                                <span class="text"><a href="mailto:info@LemanHouse.com">{!! $contact->email !!}</a></span>
                            </div>
                        </address>
                        <ul class="socialNetworks list-unstyled">
                            <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                            <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                            <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                            <li><a href="#"><i class="fab fa-pinterest"></i></a></li>
                            <li><a href="#"><i class="fab fa-dribbble"></i></a></li>
                            <li><a href="#"><i class="fab fa-google"></i></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
    $(document).ready(function() {
        $("#contactForm").on("submit", function(e) {
            e.preventDefault(); // Prevent default form submission

            $.ajax({
                type: "POST",
                url: "{{ route('contact.submit') }}",
                data: $(this).serialize(),
                success: function(response) {
                    if (response.status) {
                        Swal.fire({
                            title: "Success!",
                            text: response.message,
                            icon: "success",
                            confirmButtonText: "OK"
                        }).then(() => {
                            $("#contactForm")[0].reset();
                        });
                    } else {
                        Swal.fire({
                            title: "Error!",
                            text: "Something went wrong. Please try again.",
                            icon: "error",
                            confirmButtonText: "OK"
                        });
                    }
                },
                error: function(xhr) {
                    let errors = xhr.responseJSON.errors;
                    let errorMsg = "";
                    $.each(errors, function(key, value) {
                        errorMsg += value + "\n";
                    });

                    Swal.fire({
                        title: "Validation Error!",
                        text: errorMsg,
                        icon: "warning",
                        confirmButtonText: "OK"
                    });
                }
            });
        });
    });
    </script>


    
@endsection