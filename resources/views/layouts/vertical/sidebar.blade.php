<!-- start sidebar -->
<div class="sidebar-panel">
    <div class="gull-brand pr-3 text-center mt-4 mb-2 d-flex justify-content-center align-items-center">
        <img class="pl-4" style="height:80px;width: 160px;" src="{{asset(settings('logo_image'))}}" alt="">
        <!-- <span class=" item-name text-20 text-primary font-weight-700">GULL</span> -->
        <div class="sidebar-compact-switch ml-auto"><span></span></div>

    </div>
    <!-- user -->
    <div class="scroll-nav" data-perfect-scrollbar data-suppress-scroll-x="true">

        <!-- user close -->
        <!-- side-nav start -->
        <div class="side-nav">

            <div class="main-menu">
           
                <li class="header" style="padding-left: 25px;">MAIN ADMIN NAVIGATION</li>
                <ul class="metismenu" id="menu">
                    <li class="Ul_li--hover">
                        <a  href="{{ route('admin.dashboard') }}">
                            <i class="i-Dashboard text-20 mr-2 text-muted"></i>
                            <span class="item-name  text-muted">Dashboard</span>
                        </a>
                    </li>


                    <li class="Ul_li--hover">
                        <a class="has-arrow" href="#">
                            <i class="i-Find-User text-20 mr-2 text-muted"></i>
                            <span class="item-name  text-muted">Users</span>
                        </a>
                        <ul class="mm-collapse">
                            <li class="item-name">
                                <a class="" href="{{ route('admin.user.show.all') }}">
                                    <i class="i-Circular-Point  mr-2 text-muted"></i>
                                    <span class=" text-muted">Show</span>
                                </a>
                            </li>
                       
                        </ul>
                    </li>


                  
                @if(session('user_role') == 1) <!-- sUPER aDMIN -->
                    <li class="Ul_li--hover">
                        <a class="has-arrow" href="#">
                            <i class="i-Find-User text-20 mr-2 text-muted"></i>
                            <span class="item-name  text-muted">Admin Users</span>
                        </a>
                        <ul class="mm-collapse">
                            <li class="item-name">
                                <a class="" href="{{ route('admin.user.show.all_admins') }}">
                                    <i class="i-Circular-Point  mr-2 text-muted"></i>
                                    <span class=" text-muted">Show</span>
                                </a>
                            </li>
                       
                        </ul>
                    </li>
                @endif



                    <li class="Ul_li--hover">
                        <a class="has-arrow" href="#">
                            <i class="fa fa-question text-20 mr-2 text-muted"></i>
                            <span class="item-name  text-muted">Quizes</span>
                        </a>
                        <ul class="mm-collapse">
                            <li class="item-name">
                                <a class="" href="{{ route('admin.quiz.show.all') }}">
                                    <i class="i-Circular-Point  mr-2 text-muted"></i>
                                    <span class=" text-muted">Show</span>
                                </a>
                            </li>
                        

                       
                        </ul>
                    </li>
                    
                    <li class="Ul_li--hover">
                        <a class="has-arrow" href="#">
                            <i class="fa fa-question text-20 mr-2 text-muted"></i>
                            <span class="item-name  text-muted">Quiz Credits</span>
                        </a>
                        <ul class="mm-collapse">
                            <li class="item-name">
                                <a class="" href="{{ route('admin.quiz.show.all_credits') }}">
                                    <i class="i-Circular-Point  mr-2 text-muted"></i>
                                    <span class=" text-muted">Show</span>
                                </a>
                            </li>
                        

                       
                        </ul>
                    </li>




                    <li class="Ul_li--hover">
                        <a class="has-arrow" href="#">
                            <i class="fa fa-credit-card text-20 mr-2 text-muted"></i>
                            <span class="item-name  text-muted">Payments</span>
                        </a>
                        <ul class="mm-collapse">
                            <li class="item-name">
                                <a class="" href="{{ route('admin.payment.show.all') }}">
                                    <i class="i-Circular-Point  mr-2 text-muted"></i>
                                    <span class=" text-muted">Show</span>
                                </a>
                            </li>
                        

                       
                        </ul>
                    </li>



                    
                @if(session('user_role') == 1) <!-- sUPER aDMIN -->
                    <li class="Ul_li--hover">
                        <a class="has-arrow" href="#">
                            <i class="fa fa-cog text-20 mr-2 text-muted"></i>
                            <span class="item-name  text-muted">Site Config</span>
                        </a>
                        <ul class="mm-collapse">
                            <li class="item-name">
                                <a class="" href="{{ route('admin.setting.show.all') }}">
                                    <i class="i-Circular-Point  mr-2 text-muted"></i>
                                    <span class=" text-muted">Show</span>
                                </a>
                            </li>
                        

                       
                        </ul>
                    </li>
                @endif




                    <li class="Ul_li--hover">
                        <a class="" href="{{ route('admin.quiz.show.all.submissions') }}">
                            <i class="fa fa-question text-20 mr-2 text-muted"></i>
                            <span class="item-name  text-muted">Test Submissions</span>
                        </a>
                       
                    </li>



                    <li class="Ul_li--hover">
                        <a class="" href="{{ route('admin.quiz.show.all.content.tests') }}">
                            <i class="fa fa-database text-20 mr-2 text-muted"></i>
                            <span class="item-name  text-muted">Test Report Content</span>
                        </a>
                       
                    </li>



                 





                    {{-- <li class="item-name">
                        <a class="" href="{{ route('admin.booking.payments') }}">
                            <i class="i-Circular-Point  mr-2 text-muted"></i>
                            <span class=" text-muted">Payments</span>
                        </a>
                    </li> --}}


                    {{-- <li class="Ul_li--hover">
                        <a class="has-arrow" href="#">
                            <i class="i-Folder-Organizing text-20 mr-2 text-muted"></i>
                            <span class="item-name  text-muted">Bookings</span>
                        </a>
                        <ul class="mm-collapse">
                          
                            <li class="item-name">
                                <a class="" href="{{ route('admin.approved.order') }}">
                                    <i class="i-Circular-Point  mr-2 text-muted"></i>
                                    <span class=" text-muted">Active</span>
                                </a>
                            </li>
                            <li class="item-name">
                                <a class="" href="{{ route('admin.cancel.order.provider') }}">
                                    <i class="i-Circular-Point  mr-2 text-muted"></i>
                                    <span class=" text-muted">Refunded</span>
                                </a>
                            </li>
                       
                            <li class="item-name">
                                <a class="" href="{{ route('admin.complete.order.provider') }}">
                                    <i class="i-Circular-Point  mr-2 text-muted"></i>
                                    <span class=" text-muted">Completed By Provider</span>
                                </a>
                            </li>
                            <li class="item-name">
                                <a class="" href="{{ route('admin.complete.order.seeker') }}">
                                    <i class="i-Circular-Point  mr-2 text-muted"></i>
                                    <span class=" text-muted">Completed By Seeker</span>
                                </a>
                            </li>
                            <li class="item-name">
                                <a class="" href="{{ route('admin.complete.order') }}">
                                    <i class="i-Circular-Point  mr-2 text-muted"></i>
                                    <span class=" text-muted">Complete</span>
                                </a>
                            </li>
                         

                        </ul>
                    </li> --}}

                
                        {{-- <li class="Ul_li--hover">
                        <a href="{{ route('admin.chat.show') }}">
                            <i class="i-File-Text--Image text-20 mr-2 text-muted"></i>
                            <span class="item-name  text-muted">Provider/Seeker Chats</span>
                        </a>
                    </li> --}}
                         {{-- <li class="Ul_li--hover">
                        <a href="{{ route('admin.service.show') }}">
                            <i class="i-File-Text--Image text-20 mr-2 text-muted"></i>
                            <span class="item-name  text-muted">Services</span>
                        </a>
                    </li> --}}

              

                    {{-- <li class="Ul_li--hover">
                        <a href="{{ route('home.profile.profile') }}">
                            <i class="i-Administrator text-20 mr-2 text-muted"></i>
                            <span class="item-name  text-muted">Profile</span>
                        </a>
                    </li> --}}

                     

                

          
              


            </div>
        </div>
    </div>

    <!-- side-nav-close -->
</div>
<!-- end sidebar -->
{{-- <div class="switch-overlay"></div> --}}