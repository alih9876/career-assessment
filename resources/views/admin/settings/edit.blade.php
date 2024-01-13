@extends('layouts.master')
@section('page-css')
     <link rel="stylesheet" href="{{asset('assets/styles/vendor/datatables.min.css')}}">
     
     {{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/6.6.9/sweetalert2.min.css">
     <script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/6.6.9/sweetalert2.min.js"></script> --}}
@endsection
@section('main-content')
<div class="breadcrumb">
                <h1>Edit Setting</h1>
            </div>

            <div class="separator-breadcrumb border-top"></div>
          

                <div class="col-md-12 mb-3">
                    <div class="card text-left">
                        <div class="col-md-12 mb-3">
                    <div class="card-body">
                            <div class="card-title mb-3">Edit Setting</div>
                            @if(session('message'))
                            <div align="right" style="color:red" id="flash-message">
                                {{ session('message') }}
                            </div>
                        @endif
                            <form  method="POST"  action= "/admin/updatee/setting/{{$setting->id}}"    enctype="multipart/form-data">
                                @csrf
                                <div class="row">

                                    <div class="row mb-4">
                                     
                                <div class="col-md-12 form-group mb-3">
                                    <label for="username">Key</label>
                                    <input id="name" type="text" placeholder="Enter name"
                                        class="form-control @error('name') is-invalid @enderror"
                                        name="name" value="{{$setting->name}}" readonly autocomplete="name"
                                        autofocus>

                                    @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>


                                @if ($setting->type == 'Text' || $setting->type == 'text')
                                
                                <div id = "text_box" class="col-md-12 form-group mb-3">
                                    <label for="username">Value</label>
                                    <textarea class="form-control @error('value_text') is-invalid @enderror"
                                     name="value_text" id="value_text" cols="30" rows="10"
                                     placeholder="Enter value">{{$setting->value}}</textarea>
                                 
                                    @error('value_text')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                                @elseif($setting->type == 'Audio' || $setting->type == 'Video'|| $setting->type == 'Image' || $setting->type == 'audio' || $setting->type == 'video' 
                                || $setting->type == 'image')
                                 
                                <div id = "file_box" class="col-md-12 form-group mb-3">
                                    <label for="username">File</label>
                                    <input id="value_file" type="file"
                                        class="form-control @error('value_file') is-invalid @enderror"
                                        name="value_file" value=""
                                        >

                                    @error('value_file')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror

                                    @if ($setting->type == 'Audio' || $setting->type == 'audio')
                                        <br>
                                        <audio controls>
                                            <source src="{{ asset($setting->value) }}" type="audio/mpeg">
                                            Your browser does not support the audio element.
                                        </audio>
                                    @elseif($setting->type == 'Video' || $setting->type == 'video')
                                    <br>
                                    <video width="360" height="120" controls>
                                        <source src="{{ asset($setting->value) }}" type="video/mp4">
                                        Your browser does not support the video element.
                                        </video>
                                    @elseif($setting->type == 'Image' || $setting->type == 'image')
                                        <br>
                                        <div class="col-md-12 form-group mb-3">
                                            <label for="username">Value</label>
                                            <br>
                                            <img class="pl-4" style="height:50px;width: 155px;" src="{{asset($setting->value)}}" alt="{{$setting->value}}">
                                         
                                        </div>
                                    @else
                                    
                                    @endif
                                </div>
                                @endif
                            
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
