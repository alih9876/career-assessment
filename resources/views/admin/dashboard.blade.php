@extends('layouts.master')
@section('page-css')
     <link rel="stylesheet" href="{{asset('assets/styles/vendor/datatables.min.css')}}">
     <link rel="stylesheet" href="{{asset('assets/css/cards.css')}}">
@endsection
@section('main-content')
@if(session('error'))
<div id="flash-message" class="alert alert-danger">
    {{ session('error') }}
</div>
@endif


             <div class="breadcrumb">

                @if(session('user_role') == 1) <!-- sUPER aDMIN -->
                    <h1>{{__('Super Admin')}}</h1>
                @else
                    <h1>{{__('Admin')}}</h1>
                @endif
                <ul>
                    <li><a href="">Dashboard</a></li>
                </ul>
            </div>
            <div class="separator-breadcrumb border-top"></div>


            <div class="stats-row">
                @if(session('user_role') == 1) <!-- sUPER aDMIN -->
                <!-- First Card -->
                <div class="stats-card">
                    <div class="stats-card-content">
                        <div class="stats-card-text">
                            <h2 class="stats-card-value">{{ $totalSuperAdmins }}</h2>
                            <h3 class="stats-card-label">{{ $totalSuperAdmins > 1 ? __('Super Admins') :  __('Super Admin') }}</h3>
                        </div>
                    </div>
                </div>
                @endif

                @if(session('user_role') == 1) <!-- sUPER aDMIN -->
                  <!-- Second Card -->
                  <div class="stats-card">
                    <div class="stats-card-content">
                        <div class="stats-card-text">
                            <h2 class="stats-card-value">{{ $totalAdmins }}</h2>
                            <h3 class="stats-card-label">{{ $totalAdmins > 1 ? __('Admins') :  __('Admin') }}</h3>
                        </div>
                    </div>
                </div>
                @endif

                  <!-- Third Card -->
                <div class="stats-card">
                    <div class="stats-card-content">
                        <div class="stats-card-text">
                            <h2 class="stats-card-value">{{ $totalActiveStudents }}</h2>
                            <h3 class="stats-card-label">{{ $totalActiveStudents > 1 ? __('Active Students') :  __('Active Student') }}</h3>
                        </div>
                    </div>
                </div>


                    <!-- Four Card -->
                    <div class="stats-card">
                        <div class="stats-card-content">
                            <div class="stats-card-text">
                                <h2 class="stats-card-value">{{ $totalPendingStudents }}</h2>
                                <h3 class="stats-card-label">{{ $totalActiveStudents > 1 ? __('Registered Pending Students') : __('Registered Pending Student') }}</h3>
                            </div>
                        </div>
                    </div>



                     <!-- Four Card -->
                     <div class="stats-card">
                        <div class="stats-card-content">
                            <div class="stats-card-text">
                                <h2 class="stats-card-value">{{ 'Rs. '.$totalAmount }}</h2>
                                <h3 class="stats-card-label">{{ \Carbon\Carbon::create()->month($currentMonth)->format('F').__(' Total Payments') }}</h3>
                            </div>
                        </div>
                    </div>



            </div>



            <div class="row">
                <div class="col-md-12">
                    <div class="card o-hidden mb-4">
                        <div class="card-header">
                            <h3 class="w-100 float-left card-title m-0">New Users</h3>
                      

                        </div>
                        <div class="card-body">

                            <div class="table-responsive">

                                <table class="table table-bordered text-center">
                                    <thead>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">Name</th>
                                            <th scope="col">ID</th>
                                            <th scope="col">Phone</th>
                                            <th scope="col">City</th>
                                            <th scope="col">Gender</th>
                                            <th scope="col">Status</th>
                                            <th scope="col">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $i = 0;
                                        @endphp
                                         @foreach ($users as $user)
                                        <tr>
                                            <th scope="row">{{++$i}}</th>
                                            <td>{{$user->name}}</td>
                                            <td>{{$user->user_name}}</td>
                                            <td>{{$user->phone}}</td>
                                            <td>{{$user->city?->name}}</td>
                                            <td>{{$user->gender}}</td>
                                            <td>
                                                @if ($user->is_paid)
                                                    <span class="badge badge-success">Active</span>
                                                @else
                                                    <span class="badge badge-danger">InActive</span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{route('admin.user.show',$user->id)}}" class="text-success mr-2">
                                                    <i class="nav-icon fa fa-eye font-weight-bold"></i>
                                                </a>
                                                {{-- <a data-id="{{$user->id}}" href="#" class="text-danger mr-2 delete-user">
                                                    <i class="nav-icon i-Close-Window font-weight-bold"></i>
                                                </a> --}}
                                            </td>
                                        </tr>
                                        @endforeach
                                      
                                     
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end of col-->

         
                <!-- end of col-->
            </div>

      
            

            

            <div class="row">
                <div class="col-md-12">
                    <div class="card o-hidden mb-4">
                        <div class="card-header">
                            <h3 class="w-100 float-left card-title m-0">Payments</h3>
                 

                        </div>
                        <div class="card-body">

                            <div class="table-responsive">

                                <table class="table table-bordered text-center">
                                    <thead>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">User</th>
                                            <th scope="col">Amount</th>
                                            <th scope="col">Month</th>
                                            <th scope="col">Created At</th>
                                            <th scope="col">Created By</th>
                                            <th scope="col">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $i = 0;
                                        @endphp
                                         @foreach ($payments as $payment)
                                        <tr>
                                            <th scope="row">{{++$i}}</th>
                                            <td>{{$payment->user?->name}}</td>
                                            <td>{{$payment->total_amount}}</td>
                                            <td>{{\Carbon\Carbon::parse($payment->created_at)->format('F')}}</td>
                                            <td>{{\Carbon\Carbon::parse($payment->created_at)->format('d-m-Y')}}</td>
                                            <td>{{$payment->creator?->name}}</td>
                                            <td>
                                                <a href="{{route('admin.payment.show',$payment->id)}}" class="text-success mr-2">
                                                    <i class="nav-icon fa fa-eye font-weight-bold"></i>
                                                </a>
                                              
                                              
                                                
                                            </td>
                                        </tr>
                                        @endforeach
                                      
                                     
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end of col-->

         
                <!-- end of col-->
            </div>







            
            <div class="row">
                <div class="col-md-12">
                    <div class="card o-hidden mb-4">
                        <div class="card-header">
                            <h3 class="w-100 float-left card-title m-0">Credits</h3>
                 

                        </div>
                        <div class="card-body">

                            <div class="table-responsive">

                                <table class="table table-bordered text-center">
                                    <thead>
                                        <tr>
                                            {{-- <th scope="col">#</th> --}}
                                            <th>Credit</th>
                                            <th>Used</th>
                                            <th>Free</th>
                                            <th>Total Tests</th>
                                            <th>Created By</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $i = 0;
                                        @endphp
                                         @foreach ($credits as $credit)
                                        <tr>
                                            {{-- <th scope="row">{{++$i}}</th> --}}
                                            <td>{{$credit->id}}</td>
                    
                                            <td><?php
                                                if( $credit->used){
                                                    $ans = "Yes";
                                                }
                                                else{
                                                    $ans =  "No";
                                                }
                                                ?>
                                              {{$ans}}
                                            </td>
                                            <td>
                                                <?php
                                                if(  $credit->free){
                                                    $ans = "Yes";
                                                }
                                                else{
                                                    $ans = "No";
                                                }
                                                ?>
                                            {{$ans}}
                                            </td>
                                            <td>
                                                {{
                                                    $TestCount = getTestsCount($credit->id);
                                                }}
                                            </td>
                                            <td>{{$credit->creator->name}}</td>
                                            <td>
                                                <a href="{{route('admin.user.view.credit',$credit->id)}}" class="text-success mr-2">
                                                    <i class="nav-icon fa fa-eye font-weight-bold"></i>
                                                </a> 
                                            </td>
                                        
                                        </tr>
                                        @endforeach
                                      
                                     
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end of col-->

         
                <!-- end of col-->
            </div>



        @if(session('user_role') == 1) <!-- sUPER aDMIN -->
            <div class="row">
                <div class="col-md-12">
                    <div class="card o-hidden mb-4">
                        <div class="card-header">
                            <h3 class="w-100 float-left card-title m-0">Site Config</h3>
                 

                        </div>
                        <div class="card-body">

                            <div class="table-responsive">

                                <table class="table table-bordered text-center">
                                    <thead>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">Name</th>
                                            <th scope="col">Type</th>
                                            <th scope="col">Description</th>
                                            <th scope="col">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $i = 0;
                                        @endphp
                                         @foreach ($settings as $setting)
                                        <tr>
                                            <th scope="row">{{++$i}}</th>
                                            <td>{{$setting->name}}</td>
                                            <td>{{$setting->type}}</td>
                                            <td>{{$setting->description}}</td>
                                            <td>
                                                <a href="{{route('admin.setting.show',$setting->id)}}" class="text-success mr-2">
                                                    <i class="nav-icon fa fa-eye font-weight-bold"></i>
                                                </a>
                                                @if($setting->name == 'test_guidelines_ur' || $setting->name == 'test_guidelines_en' || $setting->name == 'payment_instructions_ur'
                                                || $setting->name == 'payment_instructions_en' || $setting->name == 'test_guidelines_audio' || $setting->name == 'test_guidelines_video')  
                                              
                                                @else
                                                {{-- <a data-id="{{$setting->id}}" href="#" class="text-danger mr-2 delete-setting">
                                                    <i class="nav-icon i-Close-Window font-weight-bold"></i>
                                                </a> --}}
                                                @endif
                                                
                                            </td>
                                        </tr>
                                        @endforeach
                                      
                                     
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end of col-->

         
                <!-- end of col-->
            </div>
        @endif





            <!-- <div class="row">
                <div class="col-md-6">
                    <div class="card o-hidden mb-4">
                        <div class="card-header">
                            <h3 class="w-50 float-left card-title m-0">New Users in Datatable</h3>
                            <div class="dropdown dropleft text-right w-50 float-right">
                                           <button class="btn bg-gray-100" type="button" id="dropdownMenuButton_table3"
                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="nav-icon i-Gear-2"></i>
                                        </button>
                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton_table3">
                                    <a class="dropdown-item" href="#">Add new user</a>
                                    <a class="dropdown-item" href="#">View All users</a>
                                    <a class="dropdown-item" href="#">Something else here</a>
                                </div>
                            </div>

                        </div>
                        <div class="card-body">

                            <div class="table-responsive">

                                <table id="user_table" class=" table table-borderless  text-center">
                                    <thead>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">Name</th>
                                            <th scope="col">Avatar</th>
                                            <th scope="col">Email</th>
                                            <th scope="col">Status</th>
                                            <th scope="col">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <th scope="row">1</th>
                                            <td>Smith Doe</td>
                                            <td>

                                                <img class="rounded-circle m-0 avatar-sm-table " src="{{asset('assets/images/faces/1.jpg')}}" alt="">

                                            </td>

                                            <td>Smith@gmail.com</td>
                                            <td><span class="badge badge-success">Active</span></td>
                                            <td>
                                                <a href="#" class="text-success mr-2">
                                                    <i class="nav-icon i-Pen-2 font-weight-bold"></i>
                                                </a>
                                                <a href="#" class="text-danger mr-2">
                                                    <i class="nav-icon i-Close-Window font-weight-bold"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th scope="row">2</th>
                                            <td>Jhon Doe</td>
                                            <td>

                                                <img class="rounded-circle m-0 avatar-sm-table " src="{{asset('assets/images/faces/1.jpg')}}" alt="">

                                            </td>

                                            <td>Jhon@gmail.com</td>
                                            <td><span class="badge badge-info">Pending</span></td>
                                            <td>
                                                <a href="#" class="text-success mr-2">
                                                    <i class="nav-icon i-Pen-2 font-weight-bold"></i>
                                                </a>
                                                <a href="#" class="text-danger mr-2">
                                                    <i class="nav-icon i-Close-Window font-weight-bold"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th scope="row">3</th>
                                            <td>Alex</td>
                                            <td>

                                                <img class="rounded-circle m-0 avatar-sm-table " src="{{asset('assets/images/faces/1.jpg')}}" alt="">

                                            </td>

                                            <td>Otto@gmail.com</td>
                                            <td><span class="badge badge-warning">Not Active</span></td>
                                            <td>
                                                <a href="#" class="text-success mr-2">
                                                    <i class="nav-icon i-Pen-2 font-weight-bold"></i>
                                                </a>
                                                <a href="#" class="text-danger mr-2">
                                                    <i class="nav-icon i-Close-Window font-weight-bold"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end of col

                <div class="col-md-6">
                    <div class="card o-hidden mb-4">
                        <div class="card-header">
                            <h3 class="w-50 float-left card-title m-0">Sales in Datatable</h3>
                            <div class="dropdown dropleft text-right w-50 float-right">
                                           <button class="btn bg-gray-100" type="button" id="dropdownMenuButton_table4"
                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="nav-icon i-Gear-2"></i>
                                        </button>
                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton_table4">
                                    <a class="dropdown-item" href="#">Add new user</a>
                                    <a class="dropdown-item" href="#">View All users</a>
                                    <a class="dropdown-item" href="#">Something else here</a>
                                </div>
                            </div>

                        </div>
                        <div class="card-body">

                            <div class="table-responsive">

                                <table id="sales_table" class="table table-bordered text-center">
                                    <thead>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">Product</th>
                                            <th scope="col">Date</th>

                                            <th scope="col">Price</th>
                                            <th scope="col">Status</th>
                                            <th scope="col">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <th scope="row">1</th>
                                            <td>Watch</td>
                                            <td>

                                                12-10-2019

                                            </td>

                                            <td>$30</td>
                                            <td><span class="badge badge-success">Delivered</span></td>
                                            <td>
                                                <a href="#" class="text-success mr-2">
                                                    <i class="nav-icon i-Pen-2 font-weight-bold"></i>
                                                </a>
                                                <a href="#" class="text-danger mr-2">
                                                    <i class="nav-icon i-Close-Window font-weight-bold"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th scope="row">2</th>
                                            <td>Iphone</td>
                                            <td>

                                                23-10-2019

                                            </td>

                                            <td>$300</td>
                                            <td><span class="badge badge-info">Pending</span></td>
                                            <td>
                                                <a href="#" class="text-success mr-2">
                                                    <i class="nav-icon i-Pen-2 font-weight-bold"></i>
                                                </a>
                                                <a href="#" class="text-danger mr-2">
                                                    <i class="nav-icon i-Close-Window font-weight-bold"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th scope="row">3</th>
                                            <td>Watch</td>
                                            <td>

                                                12-10-2019

                                            </td>

                                            <td>$30</td>
                                            <td><span class="badge badge-warning">Not Delivered</span></td>
                                            <td>
                                                <a href="#" class="text-success mr-2">
                                                    <i class="nav-icon i-Pen-2 font-weight-bold"></i>
                                                </a>
                                                <a href="#" class="text-danger mr-2">
                                                    <i class="nav-icon i-Close-Window font-weight-bold"></i>
                                                </a>
                                            </td>
                                        </tr>

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end of col
            </div> -->
            <!-- end of row-->

@endsection

@section('page-js')
     <script src="{{asset('assets/js/vendor/echarts.min.js')}}"></script>
     <script src="{{asset('assets/js/es5/echart.options.min.js')}}"></script>
     <script src="{{asset('assets/js/vendor/datatables.min.js')}}"></script>
     <script src="{{asset('assets/js/es5/dashboard.v4.script.js')}}"></script>
     <script>
          $(document).ready(function() {
            $('body').on('click','.delete-user',function(){
                let _self = $(this);
                swal({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    type: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then(function(){

                       
                        let data = {
                            'id' : _self.data('id'),
                            "_token": $('meta[name="csrf-token"]').attr('content'),
                        }
                        $.ajax({
                            type: 'delete',
                            url:'{{ route("admin.user.delete") }}',
                            data: data,
                            headers:
                            {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            success:function(data) {
                                $("#msg").html(data.msg);
                                swal(
                            'Deleted!',
                            'User has been deleted.',
                            'success'
                        )
                        location.reload();
                            }
                            }).always(function (data) {
                                $('#category_datatable').DataTable().draw(false);
                            });
                })
            });





            $('body').on('click','.delete-setting',function(){
                let _self = $(this);
                swal({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    type: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, delete it!'
                }).then(function(){

                        swal(
                            'Deleted!',
                            'Setting has been deleted.',
                            'success'
                        )
                        let data = {
                            'id' : _self.data('id'),
                            "_token": $('meta[name="csrf-token"]').attr('content'),
                        }
                        $.ajax({
                            type: 'delete',
                            url:'{{ route("admin.setting.delete") }}',
                            data: data,
                            headers:
                            {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            success:function(data) {
                                $("#msg").html(data.msg);
                            }
                            }).always(function (data) {
                                $('#category_datatable').DataTable().draw(false);
                            });
                })
            });

        });
     </script>

@endsection
