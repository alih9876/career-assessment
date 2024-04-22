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
                <?php if($checkTestAttempt != null){  ?>  
                    <div style="margin-left: 25px">
                        <div>
                            <H1>Three Dimensional Test<B><?php
                            $percentage = $checkTestAttempt['three_d_percent'];
                            $level = $checkTestAttempt['three_d_level'];
                                 echo '('.$percentage.'%('.$level.')'.')';
                                  ?></B></H1>
                        </div>
                
                    </div>
                    <?php } else {  ?>
                        <h1>Three Dimensional Test</h1>
                        <?php } ?>
            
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
                        <th>Side A</th>
                        <th>Is Correct A</th>
                        <th>Side B</th>
                        <th>Is Correct B</th>
                        <th>Side C</th>
                        <th>Is Correct C</th>
                    </tr>
                    <?php  foreach ($checkTestSubmissions as $key => $submission) {
                        // $optionsArray = json_decode( $submission->user_answer);
                    
                        $getAllSideAnswers = get3dTestAllAnswers($submission->question_id);
                        if($getAllSideAnswers != null){
                            foreach ($getAllSideAnswers as $key => $allSide) {
                                if($key+1 === 1){
                                     $sideA_answer = $allSide->user_answer;
                                     $isCorrectA = $allSide->is_correct;
                                }
                                else if($key+1 === 2){
                                     $sideB_answer = $allSide->user_answer;
                                     $isCorrectB = $allSide->is_correct;
                                }
                                else if($key+1 === 3){
                                     $sideC_answer = $allSide->user_answer;
                                     $isCorrectC = $allSide->is_correct;
                                }   
                            }
                         
                        }
                    
                        // $get3dTestSideAInfo = get3dTestSideAInfo($sideA_answer,$submission->question_id);
                        ?>
                    <tr>
                        <td><?php
                            if(App::getLocale() === 'en'){
                                if($submission->question->type == 'Text'){
                                    echo  $submission->question->question;
                                } else { ?>
                              <img src="{{ asset( $submission->question->question) }}" alt="" width="170vw" height="98vw">
                              <?php } } else{
                                 if($submission->question->type == 'Text'){
                                    echo  $submission->question->question_ur;
                                } else { ?>
                                   <img src="{{ asset( $submission->question->question_ur) }}" alt="" width="170vw" height="98vw">
                                <?php } } ?>
                        
                            </td>
                        <td>
                            <?php
                            $get3dTestSideAInfo = get3dTestSideAInfo($sideA_answer,$submission->question_id);
                            ?>
                             <?php
                             if(App::getLocale() === 'en'){ ?>
                            <img src="{{ asset($get3dTestSideAInfo['value']) }}" alt="" width="65vw" height="58vw">
                            <?php }else{ ?>
                                <img src="{{ asset($get3dTestSideAInfo['value_ur']) }}" alt="" width="65vw" height="58vw">  
                            <?php }  ?>
                        </td>
                        <td>
                            <?php
                            if($isCorrectA){?>
                            <i class="fa fa-check" style="color: #35f500;"></i>
                            <?php } else{ ?>
                                <i class="fa fa-x" style="color: #ff0000;"></i>
                                <?php }  ?>
                        </td>   
                        <td>
                            <?php
                            $get3dTestSideBInfo = get3dTestSideBInfo($sideB_answer,$submission->question_id);
                            ?>
                             <?php
                             if(App::getLocale() === 'en'){ ?>
                            <img src="{{ asset($get3dTestSideBInfo['value']) }}" alt="" width="65vw" height="58vw">
                            <?php }else{ ?>
                                <img src="{{ asset($get3dTestSideBInfo['value_ur']) }}" alt="" width="65vw" height="58vw">  
                            <?php }  ?>
                        </td>
                        <td>
                            <?php
                            if($isCorrectB){?>
                            <i class="fa fa-check" style="color: #35f500;"></i>
                            <?php } else{ ?>
                                <i class="fa fa-x" style="color: #ff0000;"></i>
                                <?php }  ?>
                        </td>   
                        <td>
                            <?php
                            $get3dTestSideCInfo = get3dTestSideCInfo($sideC_answer,$submission->question_id);
                            ?>
                             <?php
                             if(App::getLocale() === 'en'){ ?>
                            <img src="{{ asset($get3dTestSideCInfo['value']) }}" alt="" width="65vw" height="58vw">
                            <?php }else{ ?>
                                <img src="{{ asset($get3dTestSideCInfo['value_ur']) }}" alt="" width="65vw" height="58vw">  
                            <?php }  ?>
                        </td>
                        <td>
                            <?php
                            if($isCorrectC){?>
                            <i class="fa fa-check" style="color: #35f500;"></i>
                            <?php } else{ ?>
                                <i class="fa fa-x" style="color: #ff0000;"></i>
                                <?php }  ?>
                        </td>   
                    </tr>
                    <?php } } ?>

                </table>
            </div>
        </div>

        <br>
        <br>
        <br>
      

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