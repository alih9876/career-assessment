<style>
    table {
        width: 100%;
        font-size: 1.4vw;
        table-layout: fixed;
        text-align: center;
        border-collapse: collapse;
        width: 50%;
        float: left;
    }

    th,
    td {
        border: 1px solid black;
    }

    .second-column {
        float: right;
    }

    .question-1 {
        height: fit-content;
    }

    .question-2 {
        margin-top: 10vw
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
                <h1>Core Values Test</h1>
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
                <?php if(!$checkTestSubmissions->isEmpty()){  ?>  
                    <?php  foreach ($checkTestSubmissions as $key => $submission) {
                   
                        $optionsArray = json_decode($submission->user_answer);
                     ?>
                <div class="question-<?php echo $key+1; ?>">
                    <h2><?php
                        if(App::getLocale() === 'en'){
                            echo  $submission->question->question;
                        }
                        else{
                            echo $submission->question->question_ur ; 
                        }
                     
                         ?></h2>
                    <table id="ans-table-<?php echo $key+1; ?>">
                        <?php
                        foreach ($optionsArray as $key => $option) { 
                        
                            $getCoreTestOptionInfo = getCoreTestOptionInfo($option,$checkTestSubmissions[0]->question_id);
                            // print_r($getCoreTestOptionInfo['value']);
                            ?>
                        <tr>
                            <td><?php echo $key+1 ?></td>
                            <td><?php
                                if(App::getLocale() === 'en'){
                                    echo $getCoreTestOptionInfo['value'];
                                }
                                else{
                                    echo $getCoreTestOptionInfo['value_ur'];
                                }
                                ?></td>
                        </tr>
                        <?php } ?>
                    </table>
                    <table id="second-ans-col-1" class="second-column">
                        <!-- This table will be populated dynamically based on the data length -->
                    </table>
                </div>
                {{-- <div class="question-2">
                    <h2>Question 2</h2>
                    <table id="ans-table-2">
                        <tr>
                            <td>1</td>
                            <td>Patience</td>
                        </tr>
                        <tr>
                            <td>2</th>
                            <td>Influence</td>
                        </tr>
                        <tr>
                            <td>3</th>
                            <td>Dependablity</td>
                        </tr>
                        <tr>
                            <td>4</th>
                            <td>Influence</td>
                        </tr>
                        <tr>
                            <td>5</th>
                            <td>Dependablity</td>
                        </tr>
                    </table>
                 
                    <table id="second-ans-col-2" class="second-column">
                        <!-- This table will be populated dynamically based on the data length -->
                    </table>
                </div> --}}
                <?php }} ?>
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
      
</script> @endsection <script>
    document.addEventListener("DOMContentLoaded", function () {
        var ansTable = document.getElementById("ans-table-1");
        var secondColumn = document.getElementById("second-ans-col-1");

        var midpoint = Math.ceil(ansTable.rows.length / 2);

        for (var i = midpoint; i < ansTable.rows.length; i++) {
            var newRow = secondColumn.insertRow();
            newRow.innerHTML = ansTable.rows[i].innerHTML;
        }

        for (var i = ansTable.rows.length - 1; i >= midpoint; i--) {
            ansTable.deleteRow(i);
        }
    });
    document.addEventListener("DOMContentLoaded", function () {
        var ansTable = document.getElementById("ans-table-2");
        var secondColumn = document.getElementById("second-ans-col-2");

        var midpoint = Math.ceil(ansTable.rows.length / 2);

        for (var i = midpoint; i < ansTable.rows.length; i++) {
            var newRow = secondColumn.insertRow();
            newRow.innerHTML = ansTable.rows[i].innerHTML;
        }

        for (var i = ansTable.rows.length - 1; i >= midpoint; i--) {
            ansTable.deleteRow(i);
        }
    });
</script>