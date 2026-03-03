<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\SurveyAnswer;
use Illuminate\Http\Request;

class SurveyAnswerController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'answers' => 'required|array'
        ]);

        foreach ($request->answers as $question_id => $answer) {
            SurveyAnswer::create([
                'participant_id' => auth()->user()->participant->id,
                'survey_question_id' => $question_id,
                'answer' => $answer
            ]);
        }

        return response()->json(['message' => 'Encuesta enviada']);
    }
}
