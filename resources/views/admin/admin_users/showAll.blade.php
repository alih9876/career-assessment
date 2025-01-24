@extends('layouts.master')
@section('page-css')
     <link rel="stylesheet" href="{{asset('assets/styles/vendor/datatables.min.css')}}">
@endsection
@section('main-content')
<div class="breadcrumb">
    <div class="container">
        <div class="row">
            <div class="col-sm">
                <h1>Admin Users</h1>
            </div>
            <div class="col-sm float-right">
                <a href="{{route('admin.admin_user.add.show')}}" class="btn btn-md btn-primary text-white float-right">Add New</a>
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
                                <!-- <h3 class="card-title" style=" display: inline-block;margin-bottom:-15px;">User List</h3> -->
                            </div>
                        </div>
                                         <div class="table-responsive">
                                            <input type="hidden" name="login_user_id" id="login_user_id" value="{{$login_user_id}}">
                                            <input type="hidden" name="slug" id="slug" value="{{$slug}}">
                                            <input type="hidden" name="base_url" id="base_url" value="{{$baseUrl}}">
                                            <table id="admin_user_datatable" class="display table table-striped table-bordered" style="width:100%">
                                                <thead>
                                                    <tr>
                                                        <th>Id</th>
                                                        <th>Name</th>
                                                        <th>Email</th>
                                                        <th>City</th>
                                                        <th>Role</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                               
                                            </table>
                                        </div>
            
                                

                   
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
            var login_user_id = $('#login_user_id').val();
            var slug = $('#slug').val();
            var base_url = $('#base_url').val();
        //   alert(base_url)
          $('#admin_user_datatable').DataTable({
                dom: 'Bfrtip',
                processing: true,
                serverSide: true,
                responsive: true,
                autoWidth:false,
                
                ajax: base_url+'/admin/admin_user/Ajaxlist/'+login_user_id,
    
    
                columns: [
                { data: 'id', name: 'id' },
                { data: 'name', name: 'name' },
                { data: 'email', name: 'email' },
                { data: 'city', name: 'city' },
                { data: 'role', name: 'role' },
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
      
          
          $('body').on('click','.delete-admin-user',function(){
                let _self = $(this);
                swal({
                    title: 'Are you sure you want to delete selected admin user?',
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
                            url:'{{ route("admin.admin_user.delete") }}',
                            data: data,
                            headers:
                            {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            success:function(data) {
                                swal(
                            'Deleted!',
                            'Admin User has been deleted.',
                            'success'
                        )
                            }
                            }).always(function (data) {
                                $('#admin_user_datatable').DataTable().draw(false);
                            });
                })
            });
      
      
      
        
        });
      
    </script>

@endsection
