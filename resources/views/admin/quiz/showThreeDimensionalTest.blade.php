<style>
    table {
        width: 100%;
        font-size: 1.4vw;
        table-layout: fixed;
        text-align: center;
        border-collapse: collapse;
    }

    th,
    td {
        border: 1px solid black;
    }

    .second-column {
        float: right;
    }
</style> @extends('layouts.master') @section('page-css')
<link rel="stylesheet" href="{{asset('assets/styles/vendor/datatables.min.css')}}">
{{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/6.6.9/sweetalert2.min.css">
     <script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/6.6.9/sweetalert2.min.js"></script> --}}
@endsection @section('main-content') 
<div class="breadcrumb">
    <div class="container">
        <div class="row">
            <div class="col-sm">
                <h1>Three Dimensional Test</h1>
            </div> 
            <div align="right" class="col-sm">
                <a  href="{{route('admin.quiz.view.user.submission',$user_id)}}"><-User Submissions</a>
            </div>
        </div>
    </div>
</div>
<div class="separator-breadcrumb border-top"></div>
<div class="col-md-12 mb-3">
    <div class="card text-left">
        <div class="col-md-12 mb-3">
            <div class="card-body">
                <table id="ans-table">
                    <tr>
                        <th>Questions No</th>
                        <th>Side A</th>
                        <th>Side B</th>
                        <th>Side C</th>
                    </tr>
                    <tr>
                        <td>Question 1</td>
                        <td><img src="{{ asset('images/ans.png') }}" alt="" width="60vw" height="58vw"></td>
                        <td><img src="{{ asset('images/ans.png') }}" alt="" width="60vw" height="58vw"></td>
                        <td><img src="{{ asset('images/ans.png') }}" alt="" width="60vw" height="58vw"></td>
                    </tr>
                    <tr>
                        <td>Question 2</td>
                        <td><img src="{{ asset('images/ans.png') }}" alt="" width="60vw" height="58vw"></td>
                        <td><img src="{{ asset('images/ans.png') }}" alt="" width="60vw" height="58vw"></td>
                        <td><img src="{{ asset('images/ans.png') }}" alt="" width="60vw" height="58vw"></td>
                    </tr>
                    <tr>
                        <td>Question 3</td>
                        <td><img src="{{ asset('images/ans.png') }}" alt="" width="60vw" height="58vw"></td>
                        <td><img src="{{ asset('images/ans.png') }}" alt="" width="60vw" height="58vw"></td>
                        <td><img src="{{ asset('images/ans.png') }}" alt="" width="60vw" height="58vw"></td>
                    </tr>
                    <tr>
                        <td>Question 4</td>
                        <td><img src="{{ asset('images/ans.png') }}" alt="" width="60vw" height="58vw"></td>
                        <td><img src="{{ asset('images/ans.png') }}" alt="" width="60vw" height="58vw"></td>
                        <td><img src="{{ asset('images/ans.png') }}" alt="" width="60vw" height="58vw"></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
<!-- end of col-->
</div> @endsection @section('page-js') <script src="{{asset('assets/js/vendor/echarts.min.js')}}"></script>
<script src="{{asset('assets/js/es5/echart.options.min.js')}}"></script>
<script src="{{asset('assets/js/vendor/datatables.min.js')}}"></script>
<script src="{{asset('assets/js/es5/dashboard.v4.script.js')}}"></script>
{{-- <script src="{{ asset('assets/js/sweetalert.script.js')}}"></script> --}} <script>
    setTimeout(function(){
            $('#flash-message').css('display','none');
    }, 5000); // Hide after 5 seconds
    
        $(document).ready(function() {
             // add_new_user category

      
              
      
        });
      
</script> @endsection