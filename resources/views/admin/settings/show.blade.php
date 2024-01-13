@extends('layouts.master')
@section('page-css')
     <link rel="stylesheet" href="{{asset('assets/styles/vendor/datatables.min.css')}}">
     
     {{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/6.6.9/sweetalert2.min.css">
     <script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/6.6.9/sweetalert2.min.js"></script> --}}
@endsection
@section('main-content')
<div class="breadcrumb">
                <h1>Setting Details</h1>
            </div>

            <div class="separator-breadcrumb border-top"></div>
            <div class="row mb-4">


                <div class="col-md-12 mb-3">
                    <div class="card text-left">
                        <div class="col-md-12 mb-3">
                    <div class="card-body">
                            {{-- <div class="card-title mb-3">Setting Detail</div>         --}}
                                <div class="row">


                                <div class="col-md-12 form-group mb-3">
                                    <label for="username">Key</label>
                                    <input id="name" type="text" placeholder="Enter  name"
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
                                <div class="col-md-12 form-group mb-3">
                                    <label for="username">Value</label>
                                    <textarea class="form-control" name="value" id="value" cols="30" rows="10" readonly>{{$setting->value}}</textarea>
                                    @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                                @elseif($setting->type == 'Audio' || $setting->type == 'audio')
                                <div class="col-md-12 form-group mb-3">
                                    <label for="username">Value</label>
                                    <br>
                                    <audio controls>
                                        <source src="{{ asset($setting->value) }}" type="audio/mpeg">
                                        Your browser does not support the audio element.
                                    </audio>
                                </div>
                           
                                @elseif($setting->type == 'Video' || $setting->type == 'video')
                                <div class="col-md-12 form-group mb-3">
                                    <label for="username">Value</label>
                                    <br>
                                    <video width="360" height="120" controls>
                                        <source src="{{ asset($setting->value) }}" type="video/mp4">
                                        Your browser does not support the video element.
                                        </video>
                                </div>
                                @elseif($setting->type == 'Image' || $setting->type == 'image')
                                <div class="col-md-12 form-group mb-3">
                                    <label for="username">Value</label>
                                    <br>
                                    <img class="pl-4" style="height:50px;width: 155px;" src="{{asset($setting->value)}}" alt="{{$setting->value}}">
                                 
                                </div>
                                @else

                                @endif
                                                    
                                </div>
                          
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
        $(document).ready(function() {
             // add_new_user category
            //  $("#add_new_user").submit(function(e){
            // //    alert('aa');
            //     e.preventDefault();
            //     $("#submit_btn").attr("disabled", false);

            //     var formData = new FormData(this);
            //     $('.forms_errors').fadeOut(500);
    
            //     $.ajax(
            //         {
            //             url:"{{ route('admin.dashboard') }}",
            //             method:"POST",
            //             data:formData,
            //             contentType:false,
            //             cache:false,
            //             processData:false,
            //             dataType:'JSON',
            //             headers:
            //             {
            //                 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            //             },
                        
            //             success:function(data)
            //             {
            //                 if(data.success){
            //                 swal(
            //                     'Created!',
            //                     'User has been created',
            //                     'success'
            //                 );
            //                 $("#submit_btn").removeAttr("disabled");
            //                 }
    
                        
    
            //             },
            //             statusCode: {
                        
            //             422: function(xhr) {
            //                 if(window.console){
            //                 $("#submit_btn").removeAttr("disabled");
            //                 $('.forms_errors').fadeIn();
            //                 let response =xhr.responseJSON;
                            
                        
            //                 $("#form_error").html('');
    
            //                 $.each(response.errors, function(k, v) {
                                
            //                     $("#form_error").append('<li>'+v[0]+'</li>');
            //                 });
            //                 }
            //             }
            //             }
            //         }
            //     ) 
            // });
      
              
      
        });
      
    </script>

@endsection
