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
</style> @extends('layouts.master') @section('page-css')
<link rel="stylesheet" href="{{asset('assets/styles/vendor/datatables.min.css')}}">
{{-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/6.6.9/sweetalert2.min.css">
     <script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/6.6.9/sweetalert2.min.js"></script> --}}
@endsection @section('main-content') 
<div class="breadcrumb">
    <div class="container">
        <div class="row">
            <div class="col-sm">
                <h1>Carrier Test</h1>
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
                <table id="ans-table">
                    <tr>
                        <th>Question</th>
                        <th>Answer</th>
                        {{-- <th>Is Correct</th> --}}
                    </tr>
                    <?php  foreach ($checkTestSubmissions as $key => $submission) {?>
                    <tr>
                        <td><?php
                            if(App::getLocale() === 'en'){
                                echo  $submission->question->question;
                            }
                            else{
                                echo $submission->question->question_ur ; 
                            }
                         
                             ?></td>
                          <td><?php
                            if(App::getLocale() === 'en'){
                               $option= $submission->option->value;
                               $optionLabel= $submission->option->label;
                            }
                            else{
                               $option= $submission->option->value_ur;
                               $optionLabel= $submission->option->label;
                            }
                            echo  $optionLabel.': '.$option;
                            ?></td>
                   
                    </tr>
                    <?php } } ?>
                </table>
                <table id="second-ans-col" class="second-column">
                    <!-- This table will be populated dynamically based on the data length -->
                </table>

            

            </div>
            
        </div>
        <br>
        <br>
        <br>
        <?php if($checkTestAttempt != null){  ?>  
    <div style="margin-left: 25px">
            <div>
                <H4>A: <B><?php
                $numberFloat = (float)$checkTestAttempt['A'];
                $roundedNumber = round($numberFloat, 2);
                $roundedStr = number_format($roundedNumber, 2);
                     echo $roundedStr
                      ?></B></H4>
        </div>
        <div>
            <H4>B: <B><?php   $numberFloat = (float)$checkTestAttempt['B'];
                $roundedNumber = round($numberFloat, 2);
                $roundedStr = number_format($roundedNumber, 2);
                     echo $roundedStr ?></B></H4>
        </div>
        <div>
            <H4>C: <B><?php   $numberFloat = (float)$checkTestAttempt['C'];
                $roundedNumber = round($numberFloat, 2);
                $roundedStr = number_format($roundedNumber, 2);
                     echo $roundedStr ?></B></H4>
        </div>
        <div>
            <H4>D: <B><?php   $numberFloat = (float)$checkTestAttempt['D'];
                $roundedNumber = round($numberFloat, 2);
                $roundedStr = number_format($roundedNumber, 2);
                     echo $roundedStr ?></B></H4>
        </div>
        <div>
            <H4>E: <B><?php  $numberFloat = (float)$checkTestAttempt['E'];
                $roundedNumber = round($numberFloat, 2);
                $roundedStr = number_format($roundedNumber, 2);
                     echo $roundedStr ?></B></H4>
        </div>
        <div>
            <H4>F: <B><?php  $numberFloat = (float)$checkTestAttempt['F'];
                $roundedNumber = round($numberFloat, 2);
                $roundedStr = number_format($roundedNumber, 2);
                     echo $roundedStr ?></B></H4>
        </div>
        <div>
            <H4>J: <B><?php   $numberFloat = (float)$checkTestAttempt['J'];
                $roundedNumber = round($numberFloat, 2);
                $roundedStr = number_format($roundedNumber, 2);
                     echo $roundedStr ?></B></H4>
        </div>
        <div>
            <H4>H: <B><?php   $numberFloat = (float)$checkTestAttempt['H'];
                $roundedNumber = round($numberFloat, 2);
                $roundedStr = number_format($roundedNumber, 2);
                     echo $roundedStr ?></B></H4>
        </div>
        <div>
            <H4>I: <B><?php   $numberFloat = (float)$checkTestAttempt['I'];
                $roundedNumber = round($numberFloat, 2);
                $roundedStr = number_format($roundedNumber, 2);
                     echo $roundedStr ?></B></H4>
        </div>
        <div>
            <H4>J: <B><?php   $numberFloat = (float)$checkTestAttempt['J'];
                $roundedNumber = round($numberFloat, 2);
                $roundedStr = number_format($roundedNumber, 2);
                     echo $roundedStr ?></B></H4>
        </div>
        <div>
            <H4>K: <B><?php   $numberFloat = (float)$checkTestAttempt['K'];
                $roundedNumber = round($numberFloat, 2);
                $roundedStr = number_format($roundedNumber, 2);
                     echo $roundedStr ?></B></H4>
        </div>
    </div>
            <?php } ?>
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
<script>
    document.addEventListener("DOMContentLoaded", function () {
        var ansTable = document.getElementById("ans-table");
        var secondColumn = document.getElementById("second-ans-col");

        var headerRow = ansTable.rows[0].cloneNode(true);
        secondColumn.appendChild(headerRow.cloneNode(true));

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