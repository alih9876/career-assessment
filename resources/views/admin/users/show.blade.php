@extends('layouts.master')
@section('page-css')
     <link rel="stylesheet" href="{{asset('assets/styles/vendor/datatables.min.css')}}">
     
     {{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/6.6.9/sweetalert2.min.css">
     <script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/6.6.9/sweetalert2.min.js"></script> --}}
@endsection
@section('main-content')
<div class="breadcrumb">
                <h1>User Details</h1>
            </div>

            <div class="separator-breadcrumb border-top"></div>
            <div class="row mb-4">


                <div class="col-md-12 mb-3">
                    <div class="card text-left">
                        <div class="col-md-12 mb-3">
                    <div class="card-body">
                            {{-- <div class="card-title mb-3">User Detail</div> --}}
                            <form  method="POST"  action= "/admin/updatee/user/{{$user->id}}"    enctype="multipart/form-data">
                              
                                <div class="row">


                                <div class="col-md-12 form-group mb-3">
                                    <label for="username">Name</label>
                                    <input id="name" type="text" placeholder="Enter  name"
                                        class="form-control @error('name') is-invalid @enderror"
                                        name="name" value="{{$user->name}}" readonly autocomplete="name"
                                        autofocus>

                                    @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>

                                <div class="col-md-12 form-group mb-3">
                                    <label for="username">Phone</label>
                                    <input id="name" type="text"
                                        class="form-control @error('user_id') is-invalid @enderror"
                                        name="user_id" value="{{$user->phone}}" readonly autocomplete="name"
                                        autofocus>

                                    @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>


                                <div class="col-md-12 form-group mb-3">
                                    <label for="username">Father Name</label>
                                    <input id="name" type="text"
                                        class="form-control @error('user_id') is-invalid @enderror"
                                        name="user_id" value="{{$user->father_name}}" readonly autocomplete="name"
                                        autofocus>

                                    @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>


                                <div class="col-md-12 form-group mb-3">
                                    <label for="username">Age</label>
                                    <input id="name" type="text"
                                        class="form-control @error('user_id') is-invalid @enderror"
                                        name="user_id" value="{{$user->age}}" readonly autocomplete="name"
                                        autofocus>

                                    @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>




                                <div class="col-md-12 form-group mb-3">
                                    <label for="username">Gender</label>
                                    <input id="name" type="text"
                                        class="form-control @error('user_id') is-invalid @enderror"
                                        name="user_id" value="{{$user->gender}}" readonly autocomplete="name"
                                        autofocus>

                                    @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                           


                                <div class="col-md-12 form-group mb-3">
                                    <label for="username">Grade</label>
                                    <input id="name" type="text"
                                        class="form-control @error('user_id') is-invalid @enderror"
                                        name="user_id" value="{{$user->grade}}" readonly autocomplete="name"
                                        autofocus>

                                    @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>




                                <div class="col-md-12 form-group mb-3">
                                    <label for="username">City</label>
                                    <input id="name" type="text"
                                        class="form-control @error('user_id') is-invalid @enderror"
                                        name="user_id" value="{{$user->city}}" readonly autocomplete="name"
                                        autofocus>

                                    @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>

                                @if ($user->email)
                                <div class="col-md-12 form-group mb-3">
                                    <label for="username">Email</label>
                                    <input id="name" type="text"
                                        class="form-control @error('user_id') is-invalid @enderror"
                                        name="user_id" value="{{$user->email}}" readonly autocomplete="name"
                                        autofocus>

                                    @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
                                @endif
                         


                                @if ($user->institute)
                                <div class="col-md-12 form-group mb-3">
                                    <label for="username">Institute</label>
                                    <input id="name" type="text"
                                        class="form-control @error('user_id') is-invalid @enderror"
                                        name="user_id" value="{{$user->institute}}" readonly autocomplete="name"
                                        autofocus>

                                    @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                    @enderror
                                </div>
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
