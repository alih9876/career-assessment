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
                <h1>Spatial Recognition Test</h1>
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
                        <th>Opt 1</th>
                        <th>Ans 1</th>
                        <th>Is Corr 1</th>
                        <th>Opt 2</th>
                        <th>Ans 2</th>
                        <th>Is Corr 2</th>
                        <th>Opt 3</th>
                        <th>Ans 3</th>
                        <th>Is Corr 3</th>
                        <th>Opt 4</th>
                        <th>Ans 4</th>
                        <th>Is Corr 4</th>
                        <th>Opt 5</th>
                        <th>Ans 5</th>
                        <th>Is Corr 5</th>
                    </tr>
                    <?php  foreach ($checkTestSubmissions as $key => $submission) {
                            $getAllAnswers = getSpatialTestAllAnswers($submission->question_id);
                            $getAllAnswerOptions = getSpatialTestAllAnswerOptions($submission->question_id);
                            if($getAllAnswerOptions != null){
                            foreach ($getAllAnswerOptions as $key => $allAnsOpt) {
                                if($key+1 === 1){
                                     $Opt_one = $allAnsOpt->value;
                                }
                                elseif($key+1 === 2){
                                     $Opt_two = $allAnsOpt->value;
                                }
                                elseif($key+1 === 3){
                                     $Opt_three = $allAnsOpt->value;
                                }
                                elseif($key+1 === 4){
                                     $Opt_four = $allAnsOpt->value;
                                }
                                elseif($key+1 === 5){
                                     $Opt_five = $allAnsOpt->value;
                                } 
                            }
                            if($getAllAnswers != null){
                            foreach ($getAllAnswers as $key => $allAns) {
                                if($key+1 === 1){
                                     $Opt_one_answer = $allAns->user_answer;
                                     $isCorrectOne = $allAns->is_correct;
                                }
                                else if($key+1 === 2){
                                    $Opt_two_answer = $allAns->user_answer;
                                     $isCorrectTwo = $allAns->is_correct;
                                }
                                else if($key+1 === 3){
                                    $Opt_three_answer = $allAns->user_answer;
                                     $isCorrectThree = $allAns->is_correct;
                                }   
                                else if($key+1 === 4){
                                    $Opt_four_answer = $allAns->user_answer;
                                     $isCorrectFour = $allAns->is_correct;
                                }   
                                else if($key+1 === 5){
                                    $Opt_five_answer = $allAns->user_answer;
                                     $isCorrectFive = $allAns->is_correct;
                                }   
                            }
                         
                        }
                        ?>
                    <tr>
                        <td><?php
                            if(App::getLocale() === 'en'){
                                if($submission->question->type == 'Text'){
                                    echo  $submission->question->question;
                                } else { ?>
                              <img src="{{ asset( $submission->question->question) }}" alt="" width="150vw" height="58vw">
                              <?php } } else{
                                 if($submission->question->type == 'Text'){
                                    echo  $submission->question->question_ur;
                                } else { ?>
                                   <img src="{{ asset( $submission->question->question_ur) }}" alt="" width="150vw" height="58vw">
                                <?php } } ?>
                        
                            </td>
                        <td>
                            <img src="{{ asset( $Opt_one) }}" alt="" width="150vw" height="58vw">
                        </td>
                        <td>
                            <?php echo $Opt_one_answer; ?>
                        </td>
                            <td>
                                <?php
                                    if($isCorrectOne){?>
                                    <i class="fa fa-check" style="color: #35f500;"></i>
                                    <?php } else{ ?>
                                        <i class="fa fa-x" style="color: #ff0000;"></i>
                                        <?php }  ?>
                            </td>

                            <td>
                                <img src="{{ asset( $Opt_two) }}" alt="" width="150vw" height="58vw">
                            </td>
                            <td>
                                <?php echo $Opt_two_answer; ?>
                            </td>
                                <td>
                                    <?php
                                        if($isCorrectTwo){?>
                                        <i class="fa fa-check" style="color: #35f500;"></i>
                                        <?php } else{ ?>
                                            <i class="fa fa-x" style="color: #ff0000;"></i>
                                            <?php }  ?>
                                </td>


                     <td>
                        <img src="{{ asset( $Opt_three) }}" alt="" width="150vw" height="58vw">
                        </td>
                        <td>
                            <?php echo $Opt_three_answer; ?>
                        </td>
                            <td>
                                <?php
                                    if($isCorrectThree){?>
                                    <i class="fa fa-check" style="color: #35f500;"></i>
                                    <?php } else{ ?>
                                        <i class="fa fa-x" style="color: #ff0000;"></i>
                                        <?php }  ?>
                    </td>


                    <td>
                        <img src="{{ asset( $Opt_four) }}" alt="" width="150vw" height="58vw">
                    </td>
                    <td>
                        <?php echo $Opt_four_answer; ?>
                    </td>
                        <td>
                            <?php
                                if($isCorrectFour){?>
                                <i class="fa fa-check" style="color: #35f500;"></i>
                                <?php } else{ ?>
                                    <i class="fa fa-x" style="color: #ff0000;"></i>
                                    <?php }  ?>
                    </td>

                    <td>
                        <img src="{{ asset( $Opt_five) }}" alt="" width="150vw" height="58vw">
                    </td>
                    <td>
                        <?php echo $Opt_five_answer; ?>
                    </td>
                        <td>
                            <?php
                                if($isCorrectOne){?>
                                <i class="fa fa-check" style="color: #35f500;"></i>
                                <?php } else{ ?>
                                    <i class="fa fa-x" style="color: #ff0000;"></i>
                                    <?php }  ?>
                    </td>
                    </tr>
                    <?php } }  }?>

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
                    <H4>Total Percentage: <B><?php
                    $percentage = $checkTestAttempt['spatial_percent'];
                    $level = $checkTestAttempt['spatial_level'];
                         echo $percentage.'%('.$level.')';
                          ?></B></H4>
                </div>
        
            </div>
            <?php }  ?>   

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