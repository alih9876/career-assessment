@extends('layouts.frontend.layouts.main')
@section('page-css')
     <link rel="stylesheet" href="{{asset('assets/styles/vendor/datatables.min.css')}}">
     
     <!-- {{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/6.6.9/sweetalert2.min.css">
     <script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/6.6.9/sweetalert2.min.js"></script> --}} -->
@endsection
@section('content')
<div class="tg-parallax tg-innerbanner" data-appear-top-offset="600" data-parallax="scroll" data-image-src="images/parallax/bgparallax-06.jpg">
    <div class="tg-sectionspace tg-haslayout">
        <div class="container">
            <div class="row">
                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12"></div>
            </div>
        </div>
    </div>
</div>
<main id="tg-main" class="tg-main tg-haslayout">
  <!--************************************
      Call To Action Start
  *************************************-->
  <?php //print_r($services); exit; ?>
  <div class="container">
				<div class="row">
					<div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
						<div id="tg-content" class="tg-content">
							<div class="tg-tourbookingdetail">
								<div class="tg-bookinginfo">
									<h2>{{ $services[0]->name }}</h2>
									<div class="tg-durationrating">
										<span class="tg-stars"><span></span></span>
										<em>(3 Review)</em>
									</div>
									<div class="tg-pricearea">
										<span>From</span>
										<del>$2,800</del>
										<h4>${{ $services[0]->price }}<sub>/ per person</sub></h4>
									</div>
									<div class="tg-description">
										<p>There’s only 5 spot left. Join 19 others at Travelu’s experience this Saturday.</p>
									</div>
									<form id="new_booking" class="tg-formtheme tg-formbookingdetail">
										<input type="hidden" id="place" value="{{ $services[0]->name }}">
										<input type="hidden" id="price" value="{{ $services[0]->price }}">
										<fieldset>
											<div class="form-group">
												<div class="tg-formicon"><i class="icon-user-check"></i></div>
												<span class="tg-select">
												<input type="date" id="start_date" placeholder="Date To">
												</span>
											</div>
											<div class="form-group">
												<div class="tg-formicon"><i class="icon-user-check"></i></div>
												<span class="tg-select">
													<input type="date" id="end_date" placeholder="Date From">
												</span>
											</div>
											<div class="form-group">
												<div class="tg-formicon"><i class="icon-users"></i></div>
												<span class="tg-select">
													<select class="selectpicker" id="person_no">
														<option data-tokens="Persons">Number of Person(s)</option>
														<option  data-tokens="2" value=1>1</option>
														<option data-tokens="2" value=2>2</option>
														<option data-tokens="3" value=3>3</option>
														<option data-tokens="4" value=4>4</option>
														<option data-tokens="5" value=5>5</option>
													</select>
												</span>
											</div>
											<div class="form-group">
												<button type="submit" class="tg-btn tg-btn-lg"><span>proceed boking</span></button>
											</div>
										</fieldset>
									</form>
									<ul class="tg-tripinfo">
										<li><span class="tg-tourduration">12 Days 11 Nights</span></li>
										<li><span class="tg-tourduration tg-availabilty">Availability May 12</span></li>
										<li><span class="tg-tourduration tg-location">San Francisco</span></li>
										<li><span class="tg-tourduration tg-peoples">24 People in Group</span></li>
									</ul>
									<div class="tg-refundshare">
										<div class="tg-refund">
											<figure><img src="images/img-03.jpg" alt="image description"></figure>
											<div class="tg-refundinfo">
												<h3>100% refundable</h3>
												<div class="tg-description">
													<p>Cancel up to 12 days before your trip and get a full refund, including service fees.</p>
												</div>
											</div>
										</div>
										<ul class="tg-likeshare">
											<li class="tg-shareicon">
												<a href="javascript:void(0);"><i class="icon-share-button-outline"></i>share</a>
												<ul class="tg-share">
													<li><a href="javascript:void(0);"><i class="icon-twitter"></i></a></li>
													<li><a href="javascript:void(0);"><i class="icon-facebook"></i></a></li>
													<li><a href="javascript:void(0);"><i class="icon-pinterest"></i></a></li>
												</ul>
											</li>
											<li><a href="javascript:void(0);"><i class="icon-heart"></i>save to wish list</a></li>
											<li><a href="javascript:void(0);"><i class="icon-eye"></i>3520</a></li>
										</ul>
									</div>
								</div>
								<div class="tg-sectionspace tg-haslayout">
									<div class="tg-themetabs tg-bookingtabs">
										<ul class="tg-themetabnav" role="tablist">
											<li role="presentation" class="active">
												<a href="#america" aria-controls="america" role="tab" data-toggle="tab">
													<span>Overview</span>
												</a>
											</li>
											<li role="presentation">
												<a href="#australia" aria-controls="australia" role="tab" data-toggle="tab">
													<span>Itinerary</span>
												</a>
											</li>
											<li role="presentation">
												<a href="#italy" aria-controls="italy" role="tab" data-toggle="tab">
													<span>location</span>
												</a>
											</li>
											<li role="presentation">
												<a href="#london" aria-controls="london" role="tab" data-toggle="tab">
													<span>Reviews</span>
												</a>
											</li>
											<li role="presentation">
												<a href="#india" aria-controls="india" role="tab" data-toggle="tab">
													<span>Gallery</span>
												</a>
											</li>
										</ul>
										<div class="tab-content tg-themetabcontent">
											<div role="tabpanel" class="tab-pane active tg-overviewtab" id="america">
												<div class="tg-bookingdetail">
													<div class="tg-box">
														<h2>About this listing</h2>
														<div class="tg-description">
															<p>Lorem ipsum dolor sit amet, consectetuer adipiscing elit, sed diam nonummy Etiam porta sem malesuada magna mollis euismod.</p>
															<p>Maecenas sed diam eget risus varius blandit sit amet non magna. Vivamus sagittis lacus vel augue Sed non mauris vitae;erat consequat auctor eu in elit. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Mauris in erat justo.</p>
															<p>Nullam ac urna eu felis dapibus condimentum sit amet a augue. Sed non neque elit. Sed ut imperdiet nisi.</p>
															<p>Proin condimentum fermentum nunc. Etiam pharetra, erat sed fermentum feugiat, velit mauris egestas quam.</p>
														</div>
													</div>
													<div class="tg-box">
														<h2>Guest access</h2>
														<div class="tg-description">
															<p>Proin condimentum fermentum nunc. Etiam pharetra, erat sed fermentum feugiat, velit mauris egestas quam.</p>
															<p>Maecenas sed diam eget risus varius blandit sit amet non magna. Vivamus sagittis lacus vel augue Sed non mauris vitae;erat consequat auctor eu in elit. Class aptent taciti sociosqu ad litora torquent per conubia nostra.</p>
															<ul class="tg-liststyle">
																<li><span>Ipsum Amet Mattis Pellentesque</span></li>
																<li><span>Ultricies Vehicula Mollis Vestibulum Fringilla</span></li>
																<li><span>Condimentum Sollicitudin Fusce Vestibulum Ultricies</span></li>
																<li><span>Sollicitudin Consectetur Quam Ligula Vehicula</span></li>
																<li><span>Cursus Pharetra Purus Porta Parturient</span></li>
															</ul>
														</div>
													</div>
												</div>
												<div class="tg-bookingdetail tg-bookingdetailstyle">
													<div class="tg-box tg-amentities">
														<h3>Amenities</h3>
														<div class="tg-content">
															<ul class="tg-liststyle">
																<li><span>Pets allowed</span></li>
																<li><span>Internet</span></li>
																<li><span>Gym</span></li>
																<li><span>Hot tub</span></li>
																<li><span>Doorman</span></li>
																<li><span>Wheelchair accessible</span></li>
																<li><span>Pool</span></li>
															</ul>
															<ul class="tg-liststyle">
																<li><span>Kitchen</span></li>
																<li><span>Suitable for events</span></li>
																<li><span>Dryer</span></li>
																<li><span>Family/kid friendly</span></li>
																<li><span>Cable TV</span></li>
																<li><span>Wireless Internet</span></li>
															</ul>
														</div>
													</div>
												</div>
												<div class="tg-bookingdetail tg-bookingdetailstyle">
													<div class="tg-box tg-priceinclude">
														<h3>Price Includes</h3>
														<div class="tg-content">
															<ul class="tg-liststyle">
																<li><span>Air fares</span></li>
																<li><span>3 Nights Hotel Accomodation</span></li>
																<li><span>Tour Guide</span></li>
																<li><span>Entrance Fees</span></li>
																<li><span>All transportation in destination location</span></li>
															</ul>
														</div>
													</div>
												</div>
												<div class="tg-bookingdetail tg-bookingdetailstyle">
													<div class="tg-box tg-amentities">
														<h3>Tour Rules</h3>
														<div class="tg-content">
															<div class="tg-description">
																<p>Maecenas sed diam eget risus varius blandit sit amet non magna. Vivamus sagittis lacus vel augue Sed non mauris vitae;erat consequat auctor eu in elit. Class aptent taciti sociosqu ad litora torquent.</p>
															</div>
														</div>
													</div>
												</div>
											</div>
											<div role="tabpanel" class="tab-pane tg-itinerary" id="australia">
												<div class="tg-bookingdetail">
													<div class="tg-box">
														<div class="tg-accordion" role="tablist" aria-multiselectable="true">
															<div class="tg-panel">
																<h4>Day 1<span>Lorem ipsum dolor sit amet consectetuer.</span></h4>
																<div class="tg-panelcontent">
																	<div class="tg-description">
																		<p>Maecenas sed diam eget risus varius blandit sit amet non magna. Vivamus sagittis lacus vel augue Sed non mauris vitae;erat consequat auctor eu in elit. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Mauris in erat justo.</p>
																	</div>
																</div>
															</div>
															<div class="tg-panel">
																<h4>Day 3<span>Lorem ipsum dolor sit amet consectetuer.</span></h4>
																<div class="tg-panelcontent">
																	<div class="tg-description">
																		<p>Maecenas sed diam eget risus varius blandit sit amet non magna. Vivamus sagittis lacus vel augue Sed non mauris vitae;erat consequat auctor eu in elit. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Mauris in erat justo.</p>
																	</div>
																</div>
															</div>
															<div class="tg-panel">
																<h4>Day 5<span>Lorem ipsum dolor sit amet consectetuer.</span></h4>
																<div class="tg-panelcontent">
																	<div class="tg-description">
																		<p>Maecenas sed diam eget risus varius blandit sit amet non magna. Vivamus sagittis lacus vel augue Sed non mauris vitae;erat consequat auctor eu in elit. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Mauris in erat justo.</p>
																	</div>
																</div>
															</div>
														</div>
													</div>
												</div>
												<div class="tg-bookingdetail">
													<div class="tg-box">
														<div id="tg-accordion" class="tg-accordion" role="tablist" aria-multiselectable="true">
															<div class="tg-panel">
																<h4>Day 2<span>Lorem ipsum dolor sit amet consectetuer.</span></h4>
																<div class="tg-panelcontent">
																	<div class="tg-description">
																		<p>Maecenas sed diam eget risus varius blandit sit amet non magna. Vivamus sagittis lacus vel augue Sed non mauris vitae;erat consequat auctor eu in elit. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Mauris in erat justo.</p>
																	</div>
																</div>
															</div>
															<div class="tg-panel">
																<h4>Day 4<span>Lorem ipsum dolor sit amet consectetuer.</span></h4>
																<div class="tg-panelcontent">
																	<div class="tg-description">
																		<p>Maecenas sed diam eget risus varius blandit sit amet non magna. Vivamus sagittis lacus vel augue Sed non mauris vitae;erat consequat auctor eu in elit. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Mauris in erat justo.</p>
																	</div>
																</div>
															</div>
															<div class="tg-panel">
																<h4>Day 6<span>Lorem ipsum dolor sit amet consectetuer.</span></h4>
																<div class="tg-panelcontent">
																	<div class="tg-description">
																		<p>Maecenas sed diam eget risus varius blandit sit amet non magna. Vivamus sagittis lacus vel augue Sed non mauris vitae;erat consequat auctor eu in elit. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Mauris in erat justo.</p>
																	</div>
																</div>
															</div>
														</div>
													</div>
												</div>
											</div>
											<div role="tabpanel" class="tab-pane tg-locationtab" id="italy">
												<div class="tg-box tg-location">
													<h3>The neighborhood</h3>
													<div class="tg-description">
														<p>Curabitur blandit tempus porttitor. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Cras mattis consectetur purus sit amet fermentum. Etiam porta sem malesuada magna mollis
									euismod. Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
													</div>
													<div id="tg-locationmap" class="tg-locationmap tg-map"></div>
												</div>
											</div>
											<div role="tabpanel" class="tab-pane tg-reviewtab" id="london">
												<div class="tg-reviewsarea">
													<form class="tg-formtheme tg-formreviews">
														<fieldset class="tg-filterby">
															<div class="tg-durationrating">
																<em>(3 Review)</em>
																<span class="tg-stars"><span></span></span>
															</div>
															<span class="tg-select">
																<select>
																	<option>Filter by</option>
																	<option>Rating</option>
																	<option>New</option>
																	<option>date</option>
																</select>
															</span>
														</fieldset>
														<fieldset class="tg-reviews">
															<ul>
																<li>
																	<div class="tg-review">
																		<div class="tg-author">
																			<figure class="tg-authorimg">
																				<img src="images/avatars/img-01.jpg" alt="image description">
																			</figure>
																			<div class="tg-authorinfo">
																				<h3>Katie</h3>
																				<span>Family Vacation</span>
																				<span class="tg-stars"><span></span></span>
																			</div>
																		</div>
																		<div class="tg-reviewcontent">
																			<div class="tg-reviewhead">
																				<span class="tg-tourduration">January 25, 2017</span>
																				<a class="tg-btnhelpfull" href="#"><i class="icon-thumb-up"></i>Helpful</a>
																			</div>
																			<div class="tg-description">
																				<p>Maecenas sed diam eget risus varius blandit sit amet non magna. Vivamus sagittis lacus vel augue Sed non mauris vitae;erat consequat auctor eu in elit. Class aptent taciti sociosqu.</p>
																			</div>
																		</div>
																	</div>
																</li>
																<li>
																	<div class="tg-review">
																		<div class="tg-author">
																			<figure class="tg-authorimg">
																				<img src="images/avatars/img-01.jpg" alt="image description">
																			</figure>
																			<div class="tg-authorinfo">
																				<h3>Katie</h3>
																				<span>Family Vacation</span>
																				<span class="tg-stars"><span></span></span>
																			</div>
																		</div>
																		<div class="tg-reviewcontent">
																			<div class="tg-reviewhead">
																				<span class="tg-tourduration">January 25, 2017</span>
																				<a class="tg-btnhelpfull" href="#"><i class="icon-thumb-up"></i>Helpful</a>
																			</div>
																			<div class="tg-description">
																				<p>Maecenas sed diam eget risus varius blandit sit amet non magna. Vivamus sagittis lacus vel augue Sed non mauris vitae;erat consequat auctor eu in elit. Class aptent taciti sociosqu.</p>
																				<p>First, please don’t fall sick. However, if in case something does catchup with you, we will airlift you to hospital but your insurance will have to pay for this. Ulins aliquam massa nisl quis neque. Proin condimentum fermentum nunc. Etiam pharetra, erat sed fermentum feugiat, velit mauris egestas quam, ut liquam massa nisl quis neque.</p>
																			</div>
																		</div>
																	</div>
																</li>
																<li>
																	<div class="tg-review">
																		<div class="tg-author">
																			<figure class="tg-authorimg">
																				<img src="images/avatars/img-01.jpg" alt="image description">
																			</figure>
																			<div class="tg-authorinfo">
																				<h3>Katie</h3>
																				<span>Family Vacation</span>
																				<span class="tg-stars"><span></span></span>
																			</div>
																		</div>
																		<div class="tg-reviewcontent">
																			<div class="tg-reviewhead">
																				<span class="tg-tourduration">January 25, 2017</span>
																				<a class="tg-btnhelpfull" href="#"><i class="icon-thumb-up"></i>Helpful</a>
																			</div>
																			<div class="tg-description">
																				<p>What a magical place, even better than I imagined! Teresa and Daniella were so helpful and awesome</p>
																			</div>
																		</div>
																	</div>
																</li>
																<li>
																	<div class="tg-review">
																		<div class="tg-author">
																			<figure class="tg-authorimg">
																				<img src="images/avatars/img-01.jpg" alt="image description">
																			</figure>
																			<div class="tg-authorinfo">
																				<h3>Katie</h3>
																				<span>Family Vacation</span>
																				<span class="tg-stars"><span></span></span>
																			</div>
																		</div>
																		<div class="tg-reviewcontent">
																			<div class="tg-reviewhead">
																				<span class="tg-tourduration">January 25, 2017</span>
																				<a class="tg-btnhelpfull" href="#"><i class="icon-thumb-up"></i>Helpful</a>
																			</div>
																			<div class="tg-description">
																				<p>Very nice place</p>
																			</div>
																		</div>
																	</div>
																</li>
																<li>
																	<div class="tg-review">
																		<div class="tg-author">
																			<figure class="tg-authorimg">
																				<img src="images/avatars/img-01.jpg" alt="image description">
																			</figure>
																			<div class="tg-authorinfo">
																				<h3>Katie</h3>
																				<span>Family Vacation</span>
																				<span class="tg-stars"><span></span></span>
																			</div>
																		</div>
																		<div class="tg-reviewcontent">
																			<div class="tg-reviewhead">
																				<span class="tg-tourduration">January 25, 2017</span>
																				<a class="tg-btnhelpfull" href="#"><i class="icon-thumb-up"></i>Helpful</a>
																			</div>
																			<div class="tg-description">
																				<p>Maecenas sed diam eget risus varius blandit sit amet non magna. Vivamus sagittis lacus vel augue Sed non mauris vitae;erat consequat auctor eu in elit. Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos. Mauris in erat justo First, please don’t fall sick. However, if in case something does catchup.</p>
																			</div>
																		</div>
																	</div>
																</li>
															</ul>
														</fieldset>
														<fieldset class="tg-formleavereview">
															<div class="tg-leavereviewhead">
																<h2>Leave your Comment</h2>
																<div class="tg-durationrating">
																	<h3>Your Rating</h3>
																	<span class="tg-stars"><span></span></span>
																</div>
															</div>
															<div class="tg-reviewformarea">
																<div class="form-group">
																	<input type="text" name="fullname" class="form-control" placeholder="Full Name">
																</div>
																<div class="form-group">
																	<input type="email" name="email" class="form-control" placeholder="Email Address">
																</div>
																<div class="form-group">
																	<textarea placeholder="">Your Comment</textarea>
																</div>
																<div class="form-group">
																	<a class="tg-btn" href="#"><span>submit</span></a>
																</div>
															</div>
														</fieldset>
													</form>
												</div>
											</div>
											<div role="tabpanel" class="tab-pane tg-gallerytab" id="india">
												<div class="tg-gallery">
													<ul>
														<li>
															<figure>
																<a href="images/gallery/img-01.jpg" data-rel="prettyPhoto[instagram]">
																	<img src="images/gallery/img-01.jpg" alt="image decruoton">
																</a>
															</figure>
														</li>
														<li>
															<figure>
																<a href="images/gallery/img-02.jpg" data-rel="prettyPhoto[instagram]">
																	<img src="images/gallery/img-02.jpg" alt="image decruoton">
																</a>
															</figure>
														</li>
														<li>
															<figure>
																<a href="images/gallery/img-03.jpg" data-rel="prettyPhoto[instagram]">
																	<img src="images/gallery/img-03.jpg" alt="image decruoton">
																</a>
															</figure>
														</li>
														<li>
															<figure>
																<a href="images/gallery/img-04.jpg" data-rel="prettyPhoto[instagram]">
																	<img src="images/gallery/img-04.jpg" alt="image decruoton">
																</a>
															</figure>
														</li>
														<li>
															<figure>
																<a href="images/gallery/img-05.jpg" data-rel="prettyPhoto[instagram]">
																	<img src="images/gallery/img-05.jpg" alt="image decruoton">
																</a>
															</figure>
														</li>
														<li>
															<figure>
																<a href="images/gallery/img-06.jpg" data-rel="prettyPhoto[instagram]">
																	<img src="images/gallery/img-06.jpg" alt="image decruoton">
																</a>
															</figure>
														</li>
														<li>
															<figure>
																<a href="images/gallery/img-07.jpg" data-rel="prettyPhoto[instagram]">
																	<img src="images/gallery/img-07.jpg" alt="image decruoton">
																</a>
															</figure>
														</li>
														<li>
															<figure>
																<a href="images/gallery/img-08.jpg" data-rel="prettyPhoto[instagram]">
																	<img src="images/gallery/img-08.jpg" alt="image decruoton">
																</a>
															</figure>
														</li>
														<li>
															<figure>
																<a href="images/gallery/img-09.jpg" data-rel="prettyPhoto[instagram]">
																	<img src="images/gallery/img-09.jpg" alt="image decruoton">
																</a>
															</figure>
														</li>
													</ul>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
  <!--************************************
      Call To Action End
  *************************************-->
  <!--************************************
      Our Guides Start
  *************************************-->
  <section class="tg-sectionspace tg-haslayout">
    <div class="container">
      <div class="row">
        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
          <div class="tg-sectionhead">
            <div class="tg-sectiontitle">
              <h2>Meet The Guides</h2>
            </div>
            <div class="tg-description">
              <p>Lorem ipsum dolor sit amet, consectetuer adipiscing elit, sed diam consectetuer.</p>
            </div>
          </div>
          <div id="tg-guidesslider" class="tg-guidesslider tg-guides owl-carousel">
            <div class="item tg-guide">
              <figure><img src="{{ asset('frontend/images/Guides/img-01.jpg')}}" alt="image destination"></figure>
              <div class="tg-guidecontent">
                <div class="tg-guidecontenthead">
                  <h3>Martin Blake</h3>
                  <h4>Adventure Master</h4>
                  <ul class="tg-socialicons tg-socialiconsvtwo">
                    <li><a href="javascript:void(0);"><i class="icon-facebook-logo-outline"></i></a></li>
                    <li><a href="javascript:void(0);"><i class="icon-instagram-social-outlined-logo"></i></a></li>
                    <li><a href="javascript:void(0);"><i class="icon-twitter-social-outlined-logo"></i></a></li>
                  </ul>
                </div>
                <div class="tg-description">
                  <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam.</p>
                </div>
              </div>
            </div>
            <div class="item tg-guide">
              <figure><img src="{{ asset('frontend/images/Guides/img-02.jpg')}}" alt="image destination"></figure>
              <div class="tg-guidecontent">
                <div class="tg-guidecontenthead">
                  <h3>Martin Blake</h3>
                  <h4>Adventure Master</h4>
                  <ul class="tg-socialicons tg-socialiconsvtwo">
                    <li><a href="javascript:void(0);"><i class="icon-facebook-logo-outline"></i></a></li>
                    <li><a href="javascript:void(0);"><i class="icon-instagram-social-outlined-logo"></i></a></li>
                    <li><a href="javascript:void(0);"><i class="icon-twitter-social-outlined-logo"></i></a></li>
                  </ul>
                </div>
                <div class="tg-description">
                  <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam.</p>
                </div>
              </div>
            </div>
            <div class="item tg-guide">
              <figure><img src="{{ asset('frontend/images/Guides/img-03.jpg')}}" alt="image destination"></figure>
              <div class="tg-guidecontent">
                <div class="tg-guidecontenthead">
                  <h3>Martin Blake</h3>
                  <h4>Adventure Master</h4>
                  <ul class="tg-socialicons tg-socialiconsvtwo">
                    <li><a href="javascript:void(0);"><i class="icon-facebook-logo-outline"></i></a></li>
                    <li><a href="javascript:void(0);"><i class="icon-instagram-social-outlined-logo"></i></a></li>
                    <li><a href="javascript:void(0);"><i class="icon-twitter-social-outlined-logo"></i></a></li>
                  </ul>
                </div>
                <div class="tg-description">
                  <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam.</p>
                </div>
              </div>
            </div>
            <div class="item tg-guide">
              <figure><img src="{{ asset('frontend/images/Guides/img-01.jpg')}}" alt="image destination"></figure>
              <div class="tg-guidecontent">
                <div class="tg-guidecontenthead">
                  <h3>Martin Blake</h3>
                  <h4>Adventure Master</h4>
                  <ul class="tg-socialicons tg-socialiconsvtwo">
                    <li><a href="javascript:void(0);"><i class="icon-facebook-logo-outline"></i></a></li>
                    <li><a href="javascript:void(0);"><i class="icon-instagram-social-outlined-logo"></i></a></li>
                    <li><a href="javascript:void(0);"><i class="icon-twitter-social-outlined-logo"></i></a></li>
                  </ul>
                </div>
                <div class="tg-description">
                  <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam.</p>
                </div>
              </div>
            </div>
            <div class="item tg-guide">
              <figure><img src="{{ asset('frontend/images/Guides/img-02.jpg')}}" alt="image destination"></figure>
              <div class="tg-guidecontent">
                <div class="tg-guidecontenthead">
                  <h3>Martin Blake</h3>
                  <h4>Adventure Master</h4>
                  <ul class="tg-socialicons tg-socialiconsvtwo">
                    <li><a href="javascript:void(0);"><i class="icon-facebook-logo-outline"></i></a></li>
                    <li><a href="javascript:void(0);"><i class="icon-instagram-social-outlined-logo"></i></a></li>
                    <li><a href="javascript:void(0);"><i class="icon-twitter-social-outlined-logo"></i></a></li>
                  </ul>
                </div>
                <div class="tg-description">
                  <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam.</p>
                </div>
              </div>
            </div>
            <div class="item tg-guide">
              <figure><img src="{{ asset('frontend/images/Guides/img-03.jpg')}}" alt="image destination"></figure>
              <div class="tg-guidecontent">
                <div class="tg-guidecontenthead">
                  <h3>Martin Blake</h3>
                  <h4>Adventure Master</h4>
                  <ul class="tg-socialicons tg-socialiconsvtwo">
                    <li><a href="javascript:void(0);"><i class="icon-facebook-logo-outline"></i></a></li>
                    <li><a href="javascript:void(0);"><i class="icon-instagram-social-outlined-logo"></i></a></li>
                    <li><a href="javascript:void(0);"><i class="icon-twitter-social-outlined-logo"></i></a></li>
                  </ul>
                </div>
                <div class="tg-description">
                  <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam.</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!--************************************
      Our Guides End
  *************************************-->
  <!--************************************
      Our Partners Start
  *************************************-->
  <section class="tg-parallax" data-appear-top-offset="600" data-parallax="scroll" data-image-href="{{ asset('frontend/images/parallax/bgparallax-03.jpg')}}">
    <div class="tg-sectionspace tg-haslayout">
      <div class="container">
        <div class="row">
          <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
            <div class="tg-ourpartners">
              <div class="tg-pattern"><img src="{{ asset('frontend/images/patternw.png')}}" alt="image destination"></div>
              <h2>Our Partners</h2>
              <ul class="tg-partners">
                <li><figure><a href="javascript:void(0);"><img src="{{ asset('frontend/images/partners/img-01.png')}}" alt="image destinations"></a></figure></li>
                <li><figure><a href="javascript:void(0);"><img src="{{ asset('frontend/images/partners/img-02.png')}}" alt="image destinations"></a></figure></li>
                <li><figure><a href="javascript:void(0);"><img src="{{ asset('frontend/images/partners/img-03.png')}}" alt="image destinations"></a></figure></li>
                <li><figure><a href="javascript:void(0);"><img src="{{ asset('frontend/images/partners/img-04.png')}}" alt="image destinations"></a></figure></li>
                <li><figure><a href="javascript:void(0);"><img src="{{ asset('frontend/images/partners/img-05.png')}}" alt="image destinations"></a></figure></li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!--************************************
      Our Partners End
  *************************************-->
    <!--************************************
			Login Singup Start
	*************************************-->
	<div id="tg-loginsingup" class="tg-loginsingup" data-vide-bg="poster: images/singup-img.jpg" data-vide-options="position: 0% 50%">
		<div class="tg-contentarea tg-themescrollbar">
			<div class="tg-scrollbar">
				<button type="button" class="close">x</button>
                @if (Auth::check())
          <div class="tg-logincontent text-center">
            <nav id="tg-loginnav" class="tg-loginnav">
              <ul>
                <li><a href="#">About Us</a></li>
                <li><a href="#">Contact Us</a></li>
                <li><a href="#">My Account</a></li>
                <li><a href="#">My Wishlist</a></li>
              </ul>
            </nav>
            <a href="{{ route('home') }}" class="tg-btn dropdown-item notify-item" style="margin-bottom: 10px;width:181.733px;"><span>Dashboard</span></a></br>
            <a href="{{ route('home.profile.profile') }}" class="tg-btn dropdown-item notify-item" style="margin-bottom: 10px;width:181.733px;"><span>My Profile</span></a></br>
            <a href="{{ route('logout') }}" class="tg-btn dropdown-item notify-item" style="width:181.733px;" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
              <i class="fa fa-power-off"></i>  <span>{{ __('Logout') }} </span>
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
            {{csrf_field()}}
            </form>
                @else
        <div class="tg-logincontent">
					<nav id="tg-loginnav" class="tg-loginnav">
						<ul>
							<li><a href="#">About Us</a></li>
							<li><a href="#">Contact Us</a></li>
						</ul>
					</nav>
          <div class="tg-themetabs">
            <ul class="tg-navtbs" role="tablist">
              <li role="presentation" class="active"><a href="#home" data-toggle="tab">Already Registered</a></li>
              <li role="presentation"><a href="#profile" data-toggle="tab">New to Travleu ?</a></li>
            </ul>
						<div class="tg-tabcontent tab-content">
							<div role="tabpanel" class="tab-pane active fade in" id="home">
								<form id="search_form" class="tg-formtheme tg-formlogin" action="{{ route('login') }}" method="POST" >
                      {{ csrf_field() }}
									<fieldset>
										<div class="form-group">
											<label>Email Address <sup>*</sup></label>
											<input type="email" name="email" class="form-control" placeholder="">
										</div>
										<div class="form-group">
											<label>Password <sup>*</sup></label>
											<input type="password" name="password" class="form-control" placeholder="">
										</div>
										<!-- <div class="form-group">
											<div class="tg-checkbox">
												<input type="checkbox" name="remember" id="rememberpass">
												<label for="rememberpass">Remember Me</label>
											</div>
											<span><a href="#">Lost your password?</a></span>
										</div> -->
										<button class="tg-btn tg-btn-lg" onclick="form_submit()" type="submit" >Sign in</button>
									</fieldset>
                </form>
                @endif
							</div>
							<div role="tabpanel" class="tab-pane fade" id="profile">
								<form class="tg-formtheme tg-formlogin">
									<fieldset>
										<div class="form-group">
											<label>Name or Email <sup>*</sup></label>
											<input type="text" name="firstname" class="form-control" placeholder="">
										</div>
										<div class="form-group">
											<label>Password <sup>*</sup></label>
											<input type="password" name="password" class="form-control" placeholder="">
										</div>
										<div class="form-group">
											<label>Confirm Password <sup>*</sup></label>
											<input type="password" name="password" class="form-control" placeholder="">
										</div>
										<div class="form-group">
											<div class="tg-checkbox">
												<input type="checkbox" name="remember" id="remember">
												<label for="remember">Remember Me</label>
											</div>
											<span><a href="#">Lost your password?</a></span>
										</div>
										<button class="tg-btn tg-btn-lg"><span>update profile</span></button>
									</fieldset>
								</form>
							</div>
						</div>
					</div>
					<div class="tg-shareor"><span>or</span></div>
					<div class="tg-signupwith">
						<h2>Sign in With...</h2>
						<ul class="tg-sharesocialicon">
							<li class="tg-facebook"><a href="#"><i class="icon-facebook-1"></i><span>Facebook</span></a></li>
							<li class="tg-twitter"><a href="#"><i class="icon-twitter-1"></i><span>Twitter</span></a></li>
							<li class="tg-googleplus"><a href="#"><i class="icon-google4"></i><span>Google+</span></a></li>
            </ul>
            
					</div>
				</div>
			</div>
		</div>
	</div>
	<!--************************************
			Login Singup End
	*************************************-->
</main>

@endsection

@push('scripts')
<script
  src="https://code.jquery.com/jquery-3.5.1.slim.js"
  integrity="sha256-DrT5NfxfbHvMHux31Lkhxg42LY6of8TaYyK50jnxRnM="
  crossorigin="anonymous"></script>
<script src="{{asset('assets/js/vendor/echarts.min.js')}}"></script>
<script src="{{asset('assets/js/es5/echart.options.min.js')}}"></script>
<script src="{{asset('assets/js/vendor/datatables.min.js')}}"></script>
<script src="{{asset('assets/js/es5/dashboard.v4.script.js')}}"></script>
 <!-- {{-- <script src="{{ asset('assets/js/vendor/sweetalert2.min.js')}}"></script>  --}} -->
<script src="{{ asset('assets/js/sweetalert.script.js')}}"></script>

    <script>
    //  alert("ss");
        $(document).ready(function() {
             // add_new_category category
             $("#new_booking").submit(function(e){
                // alert("aa");
                e.preventDefault();
                $("#submit_btn").attr("disabled", false);
                // console.log('pressed');
                let fd = new FormData(); 
       
                fd.append('place',$("#place").val());
                fd.append('person_no',$("#person_no").val());
                fd.append('price',$("#price").val());
                fd.append('start_date',$("#start_date").val());
                fd.append('end_date',$("#end_date").val());
                
                // fd.append('categories',categories);
    
                $('.forms_errors').fadeOut(500);
    
                $.ajax(
                    {
                        url:"{{ route('my.tours.save') }}",
                        method:"POST",
                        data:fd,
                        contentType:false,
                        cache:false,
                        processData:false,
                        dataType:'JSON',
                        headers:
                        {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        
                        success:function(data)
                        {
                            if(data.success){
                            swal(
                                'Added!',
                                'Category has been added',
                                'success'
                            );
                            $("#submit_btn").removeAttr("disabled");
                            }
    
                        
    
                        },
                        statusCode: {
                        
                        422: function(xhr) {
                            if(window.console){
                            $("#submit_btn").removeAttr("disabled");
                            $('.forms_errors').fadeIn();
                            let response =xhr.responseJSON;
                            
                        
                            $("#form_error").html('');
    
                            $.each(response.errors, function(k, v) {
                                
                                $("#form_error").append('<li>'+v[0]+'</li>');
                            });
                            }
                        }
                        }
                    }
                ) 
            });
      
              
      
        });
      
    </script>

<script>
function form_submit() {
    document.getElementById("search_form").submit();
}
</script>
@endpush