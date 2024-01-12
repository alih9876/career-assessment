@extends('layouts.master')
@section('page-css')
     <link rel="stylesheet" href="{{asset('assets/styles/vendor/datatables.min.css')}}">
     
     {{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/6.6.9/sweetalert2.min.css">
     <script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/6.6.9/sweetalert2.min.js"></script> --}}
@endsection
@section('main-content')
<div class="breadcrumb">
                <h1>Question Details</h1>
            </div>

            <div class="separator-breadcrumb border-top"></div>
            <div class="row mb-4">


                <div class="col-md-12 mb-3">
                    <div class="card text-left">
                        <div class="col-md-12 mb-3">
                    <div class="card-body">
                                
                                <div class="row">


                                <div class="col-md-12 form-group mb-3">
                                    <label for="username">Question</label>
                                    <textarea class="form-control" name="question" id="question" cols="30" rows="2" readonly>{{$quiz_q->question}}</textarea>
                                 
                                </div>


                                <div class="col-md-12 form-group mb-3">
                                    <label for="username">A</label>
                                    <textarea class="form-control" name="question_a" id="question_a" cols="30" rows="2" readonly>{{$quiz_q->option_a}}</textarea>
                                 
                                </div>


                                <div class="col-md-12 form-group mb-3">
                                    <label for="username">B</label>
                                    <textarea class="form-control" name="question_a" id="question_a" cols="30" rows="2" readonly>{{$quiz_q->option_b}}</textarea>
                                 
                                </div>


                                <div class="col-md-12 form-group mb-3">
                                    <label for="username">C</label>
                                    <textarea class="form-control" name="question_a" id="question_a" cols="30" rows="2" readonly>{{$quiz_q->option_c}}</textarea>
                                 
                                </div>


                                <div class="col-md-12 form-group mb-3">
                                    <label for="username">D</label>
                                    <textarea class="form-control" name="question_a" id="question_a" cols="30" rows="2" readonly>{{$quiz_q->option_d}}</textarea>
                                 
                                </div>




                                <div class="col-md-12 form-group mb-3">
                                    <label for="username">Correct Option</label>
                                    <input id="name" type="text"
                                    class="form-control @error('user_id') is-invalid @enderror"
                                    name="user_id" value="{{$quiz_q->correct_option}}" readonly autocomplete="name"
                                    autofocus>
                                 
                                </div>




                           
                                                    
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
