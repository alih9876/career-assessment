<style>
    table {
        width: 100%;
        font-size: 1.4vw;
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
    .third-column {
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
                <h1>Personality Test</h1>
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
                        <th>Submitted Answers</th>
                        <th>Is Correct</th>
                    </tr>
                    <tr>
                        <td>Question 1</td>
                        <td>Alone or relaxing with family</td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>Question 2</th>
                        <td>Logical Judgments</td>
                    </tr>
                    <tr>
                        <td>Question 3</th>
                        <td>Objective</td>
                    </tr>
                    <tr>
                        <td>Question 4</th>
                        <td>Circumstances than law</td>
                    </tr>
                    <tr>
                        <td>Question 5</th>
                        <td>Objective</td>
                    </tr>
                    <tr>
                        <td>Question 6</th>
                        <td>Logical Judgments</td>
                    </tr>
                    <tr>
                        <td>Question 7</th>
                        <td>Logical Judgments</td>
                    </tr>
                    <tr>
                        <td>Question 8</th>
                        <td>Logical Judgments</td>
                    </tr>
                </table>
                <table id="second-ans-col" class="second-column">
                    <!-- This table will be populated dynamically based on the data length -->
                </table>
                <table id="third-ans-col" class="third-column">
                    <!-- This table will be populated dynamically based on the data length -->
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