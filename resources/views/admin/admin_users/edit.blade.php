@extends('layouts.master')
@section('page-css')
     <link rel="stylesheet" href="{{asset('assets/styles/vendor/datatables.min.css')}}">
     
     {{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/6.6.9/sweetalert2.min.css">
     <script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/6.6.9/sweetalert2.min.js"></script> --}}
@endsection
@section('main-content')
<div class="breadcrumb">
                <h1>Edit Admin User</h1>
            </div>

            <div class="separator-breadcrumb border-top"></div>
            <div class="row mb-4">


                <div class="col-md-12 mb-3">
                    <div class="card text-left">
                        <div class="col-md-12 mb-3">
                    <div class="card-body">
                            <div class="card-title mb-3">Edit Admin User</div>
                            @if(session('message'))
                            <div align="right" style="color:red" id="flash-message">
                                {{ session('message') }}
                            </div>
                        @endif
                        <form  method="POST"  action= "/admin/updatee/admin_user/{{$user->id}}"    enctype="multipart/form-data">
                            {{-- <form  method="post" role="form" id="add_new_user"  enctype="multipart/form-data"> --}}
                                @csrf
                                <div class="row">

                            

                                    <div class="col-md-12 form-group mb-3">
                                        <label for="username">Name</label>
                                        <input id="name" type="text" placeholder="Enter name"
                                            class="form-control @error('name') is-invalid @enderror"
                                            name="name" value="{{ old('name', $user->name) }}" required autocomplete="name"
                                            autofocus>
    
                                        @error('name')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
    
    
    
                                    <div class="col-md-12 form-group mb-3">
                                        <label for="email">Email</label>
                                        <input id="email" type="text" placeholder="Enter email"
                                            class="form-control @error('email') is-invalid @enderror"
                                            name="email" value="{{ old('email', $user->email) }}" required autocomplete="email"
                                            autofocus>
    
                                        @error('email')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
    
    
                                    <div class="col-md-12 form-group mb-3">
                                        <label for="role">Role</label>
                                        <select class="form-control" name="role" id="role" required>
                                            <option value="">Select Role</option>
                                            <option value="1"{{ $user->role == 1 ? 'selected' : '' }}>{{__('Super Admin')}}</option>
                                            <option value="2"{{ $user->role == 2 ? 'selected' : '' }}>{{__('Admin')}}</option>
                                        </select>
    
                                        @error('role')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
    
    
    
                                    <div class="col-md-12 form-group mb-3">
                                        <label for="city_id">City</label>
                                        <select class="form-control" name="city_id" id="city_id" required>
                                            <option value="">Select City</option>
                                            @if (!$cities->isEmpty())
                                                @foreach ($cities as $city)
                                                    <option value="{{$city->id}}"
                                                        {{ $user->city_id == $city->id ? 'selected' : '' }}
                                                        >{{__($city->name)}}</option>
                                                @endforeach
                                            @endif
                                        </select>
    
                                        @error('city_id')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
    
    
                              
    

    
                                    <div class="col-md-12 form-group mb-3">
                                        <label for="password">Password (Optional)</label>
                                        <input id="password" type="password" placeholder="Enter password"
                                            class="form-control @error('password') is-invalid @enderror"
                                            name="password" autocomplete="new-password">
                                    
                                        @error('password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                        @enderror
                                    </div>
    
    
    
    
                                    <div class="col-md-12 form-group mb-3">
                                        <label for="password_confirmation">Confirm Password</label>
                                        <input id="password_confirmation" type="password" placeholder="Confirm password"
                                            class="form-control"
                                            name="password_confirmation" autocomplete="new-password">
                                    </div>
    
    
    
    
                              
                
                                <div class="col-md-4 form-group mb-3">
                       
                                    <div class="col-md-12">
                                        <button type="submit" class="btn btn-primary" id="submit_btn">Submit</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                </div>
                    </div>
                </div>
                <!-- end of col-->

            </div>

               
@endsection

@section('page-js')
     <script src="{{asset('assets/js/vendor/echarts.min.js')}}"></script>
     <script src="{{asset('assets/js/es5/echart.options.min.js')}}"></script>
     <script src="{{asset('assets/js/vendor/datatables.min.js')}}"></script>
     <script src="{{asset('assets/js/es5/dashboard.v4.script.js')}}"></script>
     {{-- <script src="{{ asset('assets/js/sweetalert.script.js')}}"></script> --}}

    <script>
                 setTimeout(function(){
        document.getElementById('flash-message').style.display = 'none';
    }, 5000); // Hide after 5 seconds
        $(document).ready(function() {
             // add_new_user category
       
      
        });
      
    </script>

@endsection
