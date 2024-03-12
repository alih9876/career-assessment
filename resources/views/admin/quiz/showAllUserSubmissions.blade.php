@extends('layouts.master')
@section('page-css')
     <link rel="stylesheet" href="{{asset('assets/styles/vendor/datatables.min.css')}}">
@endsection
@section('main-content')
<div class="breadcrumb">
    <div class="container">
        <div class="row">
            <div class="col-sm">
                <h1>User Submissions</h1>
            </div>
            <div align="right" class="col-sm">
                <a  href="{{route('admin.quiz.show.all.submissions')}}"><-Submission Users List</a>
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
                                {{-- <h3 class="card-title" style=" display: inline-block;margin-bottom:-15px;">User List</h3> --}}
                            </div>
                        </div>
                                         <div class="table-responsive">
                                            <input type="hidden" name="slug" id="slug" value="{{$slug}}">
                                            <input type="hidden" name="base_url" id="base_url" value="{{$baseUrl}}">
                                            <input type="hidden" name="user_id" id="user_id" value="{{$user_id}}">
                                            <table id="user_submission_datatable" class="display table table-striped table-bordered" style="width:100%">
                                                <thead>
                                                    <tr>
                                                        {{-- <th>Id</th> --}}
                                                        <th>Test</th>
                                                        <th>Credit</th>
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
            var slug = $('#slug').val();
            var user_id = $('#user_id').val();
            var base_url = $('#base_url').val();
        //   alert(base_url)
          $('#user_submission_datatable').DataTable({
                dom: 'Bfrtip',
                processing: true,
                serverSide: true,
                responsive: true,
                autoWidth:false,
                
                ajax: base_url+'/admin/quiz/show_all_user_submissions/Ajaxlist/'+user_id,
    
    
                columns: [
                // { data: 'submission_id', name: 'submission_id' },
                { data: 'quiz', name: 'quiz' },
                { data: 'credit', name: 'credit' },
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
