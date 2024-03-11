<style>
    table {
        width: 100%;
        font-size: 1.4vw;
        table-layout: fixed;
        text-align: center;
    }

    th,
    td {
        border: 1px solid black;
    }

    .user-answer {
        background: #d3d3d3;
    }
</style> @extends('layouts.master') @section('page-css')
<link rel="stylesheet" href="{{asset('assets/styles/vendor/datatables.min.css')}}">
{{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/6.6.9/sweetalert2.min.css">
     <script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/6.6.9/sweetalert2.min.js"></script> --}}
@endsection @section('main-content') <div class="breadcrumb">
    <h1>Emotional Intelligence Test</h1>
</div>
<div class="separator-breadcrumb border-top"></div>
<div class="col-md-12 mb-3">
    <div class="card text-left">
        <div class="col-md-12 mb-3">
            <div class="card-body">
                <table>
                    <tr>
                        <th>Question 1</th>
                        <td>Never</td>
                        <td class="user-answer">Rarely</td>
                        <td>Sometimes</td>
                        <td>Often</td>
                        <td>Always</td>
                    </tr>
                    <tr>
                        <th>Question 2</th>
                        <td>Never</td>
                        <td>Rarely</td>
                        <td>Sometimes</td>
                        <td class="user-answer">Often</td>
                        <td>Always</td>
                    </tr>
                    <tr>
                        <th>Question 3</th>
                        <td>Never</td>
                        <td>Rarely</td>
                        <td>Sometimes</td>
                        <td>Often</td>
                        <td class="user-answer">Always</td>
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