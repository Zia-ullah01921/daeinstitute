<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class ResultController extends Controller
{
     public function getResult($roll){
    $student = Student::with('subjects')->where('roll_no', $roll)->first();
    if(!$student){
        return response()->json(['success'=>false, 'msg'=>'No record found']);
    }
    return response()->json(['success'=>true, 'student'=>$student]);
}
}