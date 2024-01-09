@extends('layouts.master')
@section('page-css')
     <link rel="stylesheet" href="{{asset('assets/styles/vendor/datatables.min.css')}}">
     
     {{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/6.6.9/sweetalert2.min.css">
     <script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/6.6.9/sweetalert2.min.js"></script> --}}
@endsection
@section('main-content')
<div class="breadcrumb">
                <h1>Edit User</h1>
            </div>

            <div class="separator-breadcrumb border-top"></div>
          

                <div class="col-md-12 mb-3">
                    <div class="card text-left">
                        <div class="col-md-12 mb-3">
                    <div class="card-body">
                            <div class="card-title mb-3">Edit User</div>
                            @if(session('message'))
                            <div align="right" style="color:red" id="flash-message">
                                {{ session('message') }}
                            </div>
                        @endif
                            <form  method="POST"  action= "/admin/updatee/user/{{$user->id}}"    enctype="multipart/form-data">
                                @csrf
                                <div class="row">

                                    <div class="row mb-4">
                                     
                                <div class="col-md-12 form-group mb-3">
                                    <label for="username">Name</label>
                                    <input id="name" type="text" placeholder="Enter  name"
                                        class="form-control @error('name') is-invalid @enderror"
                                        name="name" value="{{$user->name}}" required autocomplete="name"
                                        autofocus>

                                    @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>



                                <div class="col-md-12 form-group mb-3">
                                    <label for="username">Phone</label>
                                    <input id="phone" type="text" placeholder="Enter  phone"
                                        class="form-control @error('phone') is-invalid @enderror"
                                        name="phone" value="{{$user->phone}}" required autocomplete="phone"
                                        autofocus>

                                    @error('phone')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>


                                <div class="col-md-12 form-group mb-3">
                                    <label for="username">Father Name</label>
                                    <input id="father_name" type="text" placeholder="Enter  father_name"
                                        class="form-control @error('father_name') is-invalid @enderror"
                                        name="father_name" value="{{$user->father_name}}" required autocomplete="father_name"
                                        autofocus>

                                    @error('father_name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>



                                <div class="col-md-12 form-group mb-3">
                                    <label for="username">Age</label>
                                    <input id="age" type="number" placeholder="Enter  age"
                                        class="form-control @error('age') is-invalid @enderror"
                                        name="age" value="{{$user->age}}" required autocomplete="age"
                                        autofocus>

                                    @error('age')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>


                                <div class="col-md-12 form-group mb-3">
                                    <label for="username">Gender</label>
                                    <select class="form-control" name="gender" id="gender" required>
                                        <option value="">Select Gender</option>
                                        <option value="Male"<?php
                                        if($user->gender=="Male") {
                                            echo "selected";
                                        }
                                        ?>>Male</option>
                                        <option value="Female"<?php
                                        if($user->gender=="Female") {
                                            echo "selected";
                                        }
                                        ?>>Female</option>
                                    </select>
                                

                                    @error('gender')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>




                                <div class="col-md-12 form-group mb-3">
                                    <label for="username">Grade</label>
                                    <select class="form-control" name="grade" id="grade" required>
                                        <option value="">Select Grade</option>
                                        <option value="A+"<?php
                                        if($user->grade=="A+") {
                                            echo "selected";
                                        }
                                        ?>>A+</option>
                                        <option value="A-"<?php
                                        if($user->grade=="A-") {
                                            echo "selected";
                                        }
                                        ?>>A-</option>
                                          <option value="B+"<?php
                                          if($user->grade=="B+") {
                                              echo "selected";
                                          }
                                          ?>>B+</option>
                                            <option value="B"<?php
                                            if($user->grade=="B") {
                                                echo "selected";
                                            }
                                            ?>>B</option>
                                              <option value="B-"<?php
                                              if($user->grade=="B-") {
                                                  echo "selected";
                                              }
                                              ?>>B-</option>
                                                <option value="C+"<?php
                                                if($user->grade=="C+") {
                                                    echo "selected";
                                                }
                                                ?>>C+</option>
                                                  <option value="C"<?php
                                                  if($user->grade=="C") {
                                                      echo "selected";
                                                  }
                                                  ?>>C</option>
                                                    <option value="C-"<?php
                                                    if($user->grade=="C-") {
                                                        echo "selected";
                                                    }
                                                    ?>>C-</option>
                                                      <option value="D"<?php
                                                      if($user->grade=="D") {
                                                          echo "selected";
                                                      }
                                                      ?>>D</option>
                                                        <option value="F"<?php
                                                        if($user->grade=="F") {
                                                            echo "selected";
                                                        }
                                                        ?>>F</option>
                                    </select>
                                

                                    @error('grade')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>






                                <div class="col-md-12 form-group mb-3">
                                    <label for="username">City</label>
                                    <input id="city" type="text" placeholder="Enter  city"
                                        class="form-control @error('city') is-invalid @enderror"
                                        name="city" value="{{$user->city}}" required autocomplete="city"
                                        autofocus>

                                    @error('city')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>




                                <div class="col-md-12 form-group mb-3">
                                    <label for="username">Email</label>
                                    <input id="email" type="text" placeholder="Enter  email"
                                        class="form-control @error('email') is-invalid @enderror"
                                        name="email" value="{{$user->email}}" autocomplete="email"
                                        autofocus>

                                    @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>





                           
                                <div class="col-md-12 form-group mb-3">
                                    <label for="username">Institute</label>
                                    <input id="institute" type="text" placeholder="Enter  institute"
                                        class="form-control @error('institute') is-invalid @enderror"
                                        name="institute" value="{{$user->institute}}" autocomplete="institute"
                                        autofocus>

                                    @error('institute')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>


                            
                     


                  

                                    <div class="col-md-12">
                                        <button type="submit" class="btn btn-primary" >Update</button>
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
