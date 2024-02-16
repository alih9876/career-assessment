<?php

namespace App\Imports;

use App\Models\Quiz;
use App\Models\QuizQuestion;
use App\Models\QuestionOption;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Row;
use Illuminate\Support\Collection;
use Redirect,Response,Config;
use Datatables;
use Spatie\Permission\Models\Role;
// use App\Imports\PhpOffice\PhpSpreadsheet\Shared\Date;
use Hash;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\OnEachRow;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\WithUpserts;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsFailures;

class TestDataImport implements WithHeadingRow, SkipsOnError, ToModel
{
    /**
    * @param Collection $collection
    */
    use Importable;
    public $message='';
    public $count=0;
    public $label='B';
    public $is_correct=0;
    public $total=0;
    public $error=0;
    public $quizes;
    public $quiz_questions;
    public $question_options;

    public function onError(\Throwable $e)
    {
            // Handle the exception how you'd like.
    }


    public function model(array $row)
    {
        $this->quizes=Quiz::all();

        $this->total++;

        if((isset($row['title_en']) && $row['title_en'] != '') || (isset($row['title_ur']) && $row['title_ur'] != '')){
            $quiz=$this->quizes->where('title',$row['title_en'])->first();
            if($quiz == null){
                try {
                    $date = \Carbon\Carbon::now()->toDateTimeString();
                    $quiz = Quiz::create([
                        'title' => $row['title'],
                        'title_ur' => $row['title_ur'],
                        'description' => isset($row['desc_en']) ? $row['desc_en'] : '',
                        'description_ur' => isset($row['desc_ur']) ? $row['desc_ur'] : '',
                        'instruction' => isset($row['inst_en']) ? $row['inst_en'] : '',
                        'instruction_ur' => isset($row['inst_ur']) ? $row['inst_ur'] : '',
                        'type' => 'Full',
                        'accepted_percentage' => 70,
                        'allowed_time' => 45,
                        'created_at'=>$date,
                        'updated_at'=>$date
                    ]);
                
                    $quiz->save();
                    $quiz_id = $quiz->id;
                } catch (Exception $e) {
                    $this->error++;
                    return;
                }
            }
            else{
                $date = \Carbon\Carbon::now()->toDateTimeString();
                $quiz->title = $row['title_en'];
                $quiz->title_ur = isset($row['title_ur']) ? $row['title_ur'] : '';
                if(isset($row['desc_en'])){
                    $quiz->description = $row['desc_en'];
                }
                if(isset($row['desc_ur'])){
                    $quiz->description_ur = $row['desc_ur'];
                }
                if(isset($row['inst_en'])){
                    $quiz->instruction = $row['inst_en'];
                }
                if(isset($row['inst_ur'])){
                    $quiz->instruction_ur = $row['inst_ur'];
                }
                $quiz->updated_at = $date;
                $quiz->update();
                $quiz_id = $quiz->id;
            }
            // dd($row['title_en']);
        }
        else{
            $this->error++;
            return;
        }

        $this->quiz_questions=QuizQuestion::all();
        $quiz_question=$this->quiz_questions->where('question',$row['ques_en'])->first();
        if($quiz_question == null){
            try {
                $date = \Carbon\Carbon::now()->toDateTimeString();
                $quiz_question = QuizQuestion::create([
                    'quiz_id' => $quiz_id,
                    'question' => $row['ques_en'],
                    'question_ur' => $row['ques_ur'],
                    'created_at'=>$date,
                    'updated_at'=>$date
                ]);
            
                $quiz_question->save();
                $quiz_question_id = $quiz_question->id;
            } catch (Exception $e) {
                $this->error++;
                return;
            }
        }
        else{
            $date = \Carbon\Carbon::now()->toDateTimeString();
            $quiz_question->quiz_id = $quiz_id;
            $quiz_question->question = $row['ques_en'];
            $quiz_question->question_ur = $row['ques_ur'];
            $quiz_question->updated_at = $date;
            $quiz_question->update();
            $quiz_question_id = $quiz_question->id;
        }


        $this->options=QuestionOption::all();
        $option=$this->options->where('value',$row['option_en'])->first();
        if($option == null){
            try {
                $date = \Carbon\Carbon::now()->toDateTimeString();
                if($this->label == 'A'){
                    $this->label = 'B';
                }
                else{
                    $this->label = 'A'; 
                }

                if($this->is_correct == 1){
                    $this->is_correct = 0;
                }
                else{
                    $this->is_correct = 1; 
                }

                $option = QuestionOption::create([
                    'question_id' => $quiz_question_id,
                    'label' => $this->label,
                    'type' => 'Text',
                    'value' => $row['option_en'],
                    'value_ur' => $row['option_ur'],
                    'is_correct' => $this->is_correct,
                    'created_at'=>$date,
                    'updated_at'=>$date
                ]);
            
                $option->save();
                $option_id = $option->id;
            } catch (Exception $e) {
                $this->error++;
                return;
            }
        }
        else{
            $date = \Carbon\Carbon::now()->toDateTimeString();
            $option->question_id = $quiz_question_id;
            $option->label = $this->label;
            $option->type = 'Text';
            $option->value = $row['option_en'];
            $option->value_ur = $row['option_ur'];
            $option->is_correct = $this->is_correct;
            $option->updated_at = $date;
            $option->update();
            $option_id = $option->id;
        }
        $this->count++;

    }

    public function gettotal():int
    {
        return $this->total;
    }


    public function getcount():int
    {
        return $this->count;
    }

    public function geterror():int
    {
        return $this->error;
    }

    public function getmessage():string
    {
        return $this->message;
    }
}
