@extends('layouts.master')
@section('page-css')
     <link rel="stylesheet" href="{{asset('assets/styles/vendor/datatables.min.css')}}">
@endsection
@section('main-content')
<div class="breadcrumb">
    <div class="container">
        <div class="row">
            <div class="col-sm">
                <h1>Credit Tests</h1>
            </div>
          
        </div>
    </div>
</div>

            <div class="separator-breadcrumb border-top"></div>
            <div class="row mb-4">
              
                <div class="col-md-12 mb-3">
               
                    <div class="card text-left">
                    
                        <div class="card-body">
                         
                        <div class="row">
                      
                            <div class="col-md-12">
                                <input type="hidden" name="credit_id" id="credit_id" value="{{$credit_id}}">
                                <?php if($isReportGeneratedCheck){ ?>
                                    <div align="right">
                                <a target='_blank' style="" class="btn btn-primary" href="{{route('admin.user.generate.report',$credit_id)}}">{{__('Generate Report')}}</a>
                            
                                <a  style="" class="btn btn-primary" href="{{route('admin.user.send.report',$credit_id)}}">{{__('Send Report')}}</a>
                            </div>
                                <?php } ?>
                                <!-- <h3 class="card-title" style=" display: inline-block;margin-bottom:-15px;">User List</h3> -->
                            </div>
                         
                        </div>
                                         <div class="table-responsive">
                                            <input type="hidden" name="slug" id="slug" value="{{$slug}}">
                                            <input type="hidden" name="base_url" id="base_url" value="{{$baseUrl}}">
                                           
                                      
                                            <table id="user_credit_datatable" class="display table table-striped table-bordered" style="width:100%">
                                                <thead>
                                                    <tr>
                                                        <th>Id</th>
                                                        <th>Test</th>
                                                        <th>Accepted Percentage</th>
                                                        <th>Completion Status</th>
                                                        <th>Attempt Status</th>
                                                        <th>Attempted Percentage</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                               
                                            </table>
                                        </div>
            
                                

                            {{-- <div class="table-responsive">
                                <table id="" class="table">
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
                                      
                                            @foreach ($users as $user)
                                                
                                            
                                                <tr>
                                                    <th scope="row">{{$user->id}}</th>
                                                    <td>{{$user->name}}</td>
                                                    <td>
                                                        <img class="rounded-circle m-0 avatar-sm-table " src="{{ asset($user->profile_img) }}" alt="">
                                                    </td>
        
                                                    <td>{{$user->email}}</td>
                                                        @if ($user->admin_status == 'active')
                                                            <td><span class="badge badge-success">Active</span></td>
                                                        @elseif($user->admin_status == 'pending')
                                                            <td><span class="badge badge-info">Pending</span></td>
                                                        @elseif($user->admin_status == 'deactive')
                                                            <td><span class="badge badge-warning">Not Active</span></td>
                                                        @endif


                                                        @if ($user->admin_status == 'active')
                                                            <td>
                                                                <a href="{{route('admin.deactive.user',$user->id)}}" class="text-success mr-2">
                                                                <span class="badge badge-warning">Deactive</span>
                                                             </a>
                                                             
                                                             <a href="{{route('admin.chat.user',$user->id)}}" class="text-primary mr-2">
                                                                <span class="badge badge-primary">Chat</span>
                                                             </a>
                                                             <a href="{{route('admin.user.edit.show',$user->id)}}" class="text-primary mr-2">
                                                                <span class="badge badge-primary">Edit</span>
                                                             </a>
                                                              <span class=" delete-user text-primary mr-2" data-id="{{$user->id}}">
                                                                <span class="badge badge-danger">Delete</span>
                                                           </span>
                                                           <a  href="{{route('admin.user.services',$user->id)}}" class=" text-primary mr-2" data-id="{{$user->id}}">
                                                                <span class="badge badge-success">Services</span>
                                                            </a>
                                                            </td>
                                                        @elseif($user->admin_status == 'deactive')
                                                         <td>
                                                                <a href="{{route('admin.active.user',$user->id)}}" class="text-success mr-2">
                                                                <span class="badge badge-success">Active</span>
                                                             </a>
                                                             <a href="{{route('admin.chat.user',$user->id)}}" class="text-primary mr-2">
                                                                <span class="badge badge-primary">Chat</span>
                                                             </a>
                                                             <a href="{{route('admin.user.edit.show',$user->id)}}" class="text-primary mr-2">
                                                                <span class="badge badge-primary">Edit</span>
                                                             </a>
                                                             <span class=" delete-user text-primary mr-2" data-id="{{$user->id}}">
                                                                <span class="badge badge-danger">Delete</span>
                                                           </span>
                                                           <a  href="{{route('admin.user.services',$user->id)}}" class=" text-primary mr-2" data-id="{{$user->id}}">
                                                                <span class="badge badge-success">Services</span>
                                                            </a>
                                                            </td>
                                                        @endif
                                                    <!-- <td>
                                                        <a href="#" class="text-success mr-2">
                                                            <i class="nav-icon i-Pen-2 font-weight-bold"></i>
                                                        </a>
                                                        <a href="#" class="text-danger mr-2">
                                                            <i class="nav-icon i-Close-Window font-weight-bold"></i>
                                                        </a>
                                                    </td> -->
                                                </tr>
                                            @endforeach
                                        
                                    </tbody>
                                </table>
                            </div>   --}}
                        </div>
                    </div>
                </div>
            
@endsection

@section('page-js')
     <script src="{{asset('assets/js/vendor/echarts.min.js')}}"></script>
     <script src="{{asset('assets/js/es5/echart.options.min.js')}}"></script>
     <script src="{{asset('assets/js/vendor/datatables.min.js')}}"></script>
     <script src="{{asset('assets/js/datatables.script.js')}}"></script>
     <script src="{{asset('assets/js/es5/dashboard.v4.script.js')}}"></script>

     {{-- datatable buttons --}}
<script src="https://cdn.datatables.net/buttons/1.6.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.1/js/buttons.flash.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.1/js/buttons.print.min.js"></script>
{{-- responsive --}}
<script src="https://cdn.datatables.net/responsive/2.2.3/js/dataTables.responsive.min.js"></script>

    <script>
        $(document).ready(function() {
            var slug = $('#slug').val();
            var credit_id = $('#credit_id').val();
            var base_url = $('#base_url').val();
        //   alert(base_url)
          $('#user_credit_datatable').DataTable({
                dom: 'Bfrtip',
                processing: true,
                serverSide: true,
                responsive: true,
                autoWidth:false,
                
                ajax: base_url+'/admin/user_credits/Ajaxlist/'+credit_id,
    
    
                columns: [
                { data: 'id', name: 'id' },
                { data: 'quiz', name: 'quiz' },
                { data: 'quizPercent', name: 'quizPercent' },
                { data: 'isCompleted', name: 'isCompleted' },
                { data: 'isFinished', name: 'isFinished' },
                { data: 'Percentage', name: 'Percentage' },
                { data: 'action', name: 'action' },
                ],
    
                dom: 'lfrBtip',
                // dom: '<"top"fB>rt<"bottom"lip><"clear">',
                buttons: [
                'excel', 'csv', 'pdf', 'copy'
                ],
                "lengthMenu": [ [25, 100, 500, -1], [25, 100, 500, "All"] ]
                 
                  
          });
          //   end list service
      
          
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
                                $('#setting_datatable').DataTable().draw(false);
                            });
                })
            });
      
      
      
        
        });
      
    </script>

@endsection
