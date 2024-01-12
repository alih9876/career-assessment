@extends('layouts.master')
@section('page-css')
     <link rel="stylesheet" href="{{asset('assets/styles/vendor/datatables.min.css')}}">
     
     {{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/6.6.9/sweetalert2.min.css">
     <script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/6.6.9/sweetalert2.min.js"></script> --}}
@endsection
@section('main-content')
<div class="breadcrumb">
                <h1>Assign Quiz Credit</h1>
            </div>

            <div class="separator-breadcrumb border-top"></div>
            <div class="row mb-4">


                <div class="col-md-12 mb-3">
                    <div class="card text-left">
                        <div class="col-md-12 mb-3">
                    <div class="card-body">
                            @if(session('message'))
                            <div align="right" style="color:red" id="flash-message">
                                {{ session('message') }}
                            </div>
                        @endif
                            <form  method="POST"  action= "/admin/store/user/credit"    enctype="multipart/form-data">
                            {{-- <form  method="post" role="form" id="add_new_user"  enctype="multipart/form-data"> --}}
                                @csrf
                                <div class="row">
                                    <input type="hidden" name="end_user_id" value="{{$user_id}}">
                                    <label for="username"><b>Quizes:</b></label>
                                <?php foreach ($quizes as $key => $quiz) { ?>
                                    <div class="col-md-12 form-group mb-3">
                                            <input type="checkbox" id="{{$quiz->id}}" name="selected_quiz[]" value="{{$quiz->id}}">
                                            <label for="username">{{$quiz->title}}</label>
                                    </div>
                                <?php } ?>

                                <div class="col-md-12 form-group mb-3">
                                    <input type="checkbox" id="1" name="selected_quiz[]" value="1">
                                    <label for="username">Free Credit</label>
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
