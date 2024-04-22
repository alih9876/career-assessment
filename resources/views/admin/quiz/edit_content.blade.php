@extends('layouts.master')
@section('page-css')
     <link rel="stylesheet" href="{{asset('assets/styles/vendor/datatables.min.css')}}">
     
     {{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/6.6.9/sweetalert2.min.css">
     <script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/6.6.9/sweetalert2.min.js"></script> --}}
@endsection
@section('main-content')
<div class="breadcrumb">
                <h1>Edit Content</h1>
            </div>

            <div class="separator-breadcrumb border-top"></div>
          

                <div class="col-md-12 mb-3">
                    <div class="card text-left">
                        <div class="col-md-12 mb-3">
                    <div class="card-body">
                            <div class="card-title mb-3">Edit Content</div>
                            @if(session('message'))
                            <div align="right" style="color:red" id="flash-message">
                                {{ session('message') }}
                            </div>
                        @endif
                            <form  method="POST"  action= "/admin/updatee/quiz_content/{{$testContent->id}}"    enctype="multipart/form-data">
                                @csrf
                                <div class="row">

                                    <div class="row mb-4">
                                     
                                        <div class="col-md-12 form-group mb-3">
                                            <label for="username">Content Name</label>
                                            <input class="form-control" type="text" readonly value="{{$testContent->content_name}}">
                                        </div>
        

                                        <div class="col-md-12 form-group mb-3">
                                            <label for="username">Content Data</label>
                                            <textarea class="form-control" name="content_data" id="content_data" cols="90" rows="60" required>{{$testContent->content_data}}</textarea>
                                        
                                        </div>



{{-- 
                                        <div class="col-md-12 form-group mb-3">
                                            <label for="username">Allowed Time</label>
                                            <input id="allowed_time" type="number" placeholder="Enter percentage"
                                                class="form-control @error('allowed_time') is-invalid @enderror"
                                                name="allowed_time" value="{{$quiz->allowed_time}}" required autocomplete="percentage"
                                                autofocus>
        
                                            @error('allowed_time')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                            @enderror
                                        </div> --}}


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
            $('#flash-message').css('display','none');
    }, 5000); // Hide after 5 seconds
    
        $(document).ready(function() {
             // add_new_user category

      
              
      
        });
      
    </script>

@endsection
