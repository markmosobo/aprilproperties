@extends('master')

@section('title', 'Blogs')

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
                    <li><a href="#">Pages</a></li>
                    <li class="active">Blog</li>
                </ol>
                <h1 class="fontNeuron">Blog</h1>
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
            <!-- content -->
            <div id="content">
                <div class="col-xs-12 col-sm-6 col-md-4">
                    <!-- newsPostColumn -->
                    <article class="newsPostColumn newsPostColumn2 bgWhite bdr-none mb-30">
                        <div class="aligncenter">
                            <a href="properties-single1.html">
                                <img src="web/images/img40.jpg" alt="image description">
                            </a>
                        </div>
                        <h2 class="fontNeuron"><a href="properties-single1.html">Getting Started Designing Apps for the Apple Watch</a></h2>
                        <p>
                            <a href="#" class="btn btnSmall btn-info">Ali Tufan</a>
                            <time datetime="2011-01-12">February 9, 2017</time>
                            <a href="#" class="commentsCount">12 comment</a>
                        </p>
                        <p>Integer mattis magna volutpat euismod habitant mi faucibus elementum proin mi, lobortis iaculis dolor torquent...</p>
                        <footer class="PostColumnFoot">
                            <a href="#" class="elemenBlock readMore text-capitalize">Read Article <i class="fi flaticon-arrows readMoreIcn"></i></a>
                        </footer>
                    </article>
                </div>
                <div class="col-xs-12 col-sm-6 col-md-4">
                    <!-- newsPostColumn -->
                    <article class="newsPostColumn newsPostColumn2 bgWhite bdr-none mb-30">
                        <div class="aligncenter">
                            <a href="properties-single1.html">
                                <img src="web/images/img41.jpg" alt="image description">
                            </a>
                        </div>
                        <h2 class="fontNeuron"><a href="properties-single1.html">Getting Started Designing Apps for the Apple Watch</a></h2>
                        <p>
                            <a href="#" class="btn btnSmall btn-info">Ali Tufan</a>
                            <time datetime="2011-01-12">February 9, 2017</time>
                            <a href="#" class="commentsCount">12 comment</a>
                        </p>
                        <p>Integer mattis magna volutpat euismod habitant mi faucibus elementum proin mi, lobortis iaculis dolor torquent...</p>
                        <footer class="PostColumnFoot">
                            <a href="#" class="elemenBlock readMore text-capitalize">Read Article <i class="fi flaticon-arrows readMoreIcn"></i></a>
                        </footer>
                    </article>
                </div>
                <div class="col-xs-12 col-sm-6 col-md-4">
                    <!-- newsPostColumn -->
                    <article class="newsPostColumn newsPostColumn2 bgWhite bdr-none mb-30">
                        <div class="aligncenter">
                            <a href="properties-single1.html">
                                <img src="web/images/img42.jpg" alt="image description">
                            </a>
                        </div>
                        <h2 class="fontNeuron"><a href="properties-single1.html">Take Away You Can Get<br class="hidden-xs"> From</a></h2>
                        <p>
                            <a href="#" class="btn btnSmall btn-info">Ali Tufan</a>
                            <time datetime="2011-01-12">February 9, 2017</time>
                            <a href="#" class="commentsCount">12 comment</a>
                        </p>
                        <p>Integer mattis magna volutpat euismod habitant mi faucibus elementum proin mi, lobortis iaculis dolor torquent...</p>
                        <footer class="PostColumnFoot">
                            <a href="#" class="elemenBlock readMore text-capitalize">Read Article <i class="fi flaticon-arrows readMoreIcn"></i></a>
                        </footer>
                    </article>
                </div>
                <div class="col-xs-12 col-sm-6 col-md-4">
                    <!-- newsPostColumn -->
                    <article class="newsPostColumn newsPostColumn2 bgWhite bdr-none mb-30">
                        <div class="aligncenter">
                            <a href="properties-single1.html">
                                <img src="web/images/img43.jpg" alt="image description">
                            </a>
                        </div>
                        <h2 class="fontNeuron"><a href="properties-single1.html">One Thing That Is Really Make This Blog ...</a></h2>
                        <p>
                            <a href="#" class="btn btnSmall btn-info">Ali Tufan</a>
                            <time datetime="2011-01-12">February 9, 2017</time>
                            <a href="#" class="commentsCount">12 comment</a>
                        </p>
                        <p>Integer mattis magna volutpat euismod habitant mi faucibus elementum proin mi, lobortis iaculis dolor torquent...</p>
                        <footer class="PostColumnFoot">
                            <a href="#" class="elemenBlock readMore text-capitalize">Read Article <i class="fi flaticon-arrows readMoreIcn"></i></a>
                        </footer>
                    </article>
                </div>
                <div class="col-xs-12 col-sm-6 col-md-4">
                    <!-- newsPostColumn -->
                    <article class="newsPostColumn newsPostColumn2 bgWhite bdr-none mb-30">
                        <div class="aligncenter">
                            <a href="properties-single1.html">
                                <img src="web/images/img44.jpg" alt="image description">
                            </a>
                        </div>
                        <h2 class="fontNeuron"><a href="properties-single1.html">This Week I Thought It Would Be Good ...</a></h2>
                        <p>
                            <a href="#" class="btn btnSmall btn-info">Ali Tufan</a>
                            <time datetime="2011-01-12">February 9, 2017</time>
                            <a href="#" class="commentsCount">12 comment</a>
                        </p>
                        <p>Integer mattis magna volutpat euismod habitant mi faucibus elementum proin mi, lobortis iaculis dolor torquent...</p>
                        <footer class="PostColumnFoot">
                            <a href="#" class="elemenBlock readMore text-capitalize">Read Article <i class="fi flaticon-arrows readMoreIcn"></i></a>
                        </footer>
                    </article>
                </div>
                <div class="col-xs-12 col-sm-6 col-md-4">
                    <!-- newsPostColumn -->
                    <article class="newsPostColumn newsPostColumn2 bgWhite bdr-none mb-30">
                        <div class="aligncenter">
                            <a href="properties-single1.html">
                                <img src="web/images/img45.jpg" alt="image description">
                            </a>
                        </div>
                        <h2 class="fontNeuron"><a href="properties-single1.html">The Leader In Real Estate Information Systems</a></h2>
                        <p>
                            <a href="#" class="btn btnSmall btn-info">Ali Tufan</a>
                            <time datetime="2011-01-12">February 9, 2017</time>
                            <a href="#" class="commentsCount">12 comment</a>
                        </p>
                        <p>Integer mattis magna volutpat euismod habitant mi faucibus elementum proin mi, lobortis iaculis dolor torquent...</p>
                        <footer class="PostColumnFoot">
                            <a href="#" class="elemenBlock readMore text-capitalize">Read Article <i class="fi flaticon-arrows readMoreIcn"></i></a>
                        </footer>
                    </article>
                </div>
                <div class="col-xs-12">
                    <!-- navigation pagination -->
                    <nav class="navigation pagination pagination1 fontNeuron" role="navigation">
                        <div class="nav-links">
                            <a class="prev page-numbers" href="#">Previous</a>
                            <a class="page-numbers" href="#">1</a>
                            <span class="page-numbers current">2</span>
                            <a class="page-numbers" href="#">3</a>
                            <span class="page-numbers dots">&hellip;</span>
                            <a class="page-numbers" href="#">22</a>
                            <a class="next page-numbers" href="#">Next</a>
                        </div>
                    </nav>
                </div>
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