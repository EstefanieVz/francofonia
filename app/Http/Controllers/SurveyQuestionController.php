<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\SurveyQuestion;
use Illuminate\Http\Request;

class SurveyQuestionController extends Controller
{
    public function index()
    {
        return SurveyQuestion::orderBy('order')->get();
    }

    public function store(Request $request)
    {
        return SurveyQuestion::create($request->all());
    }

    public function update(Request $request, SurveyQuestion $surveyQuestion)
    {
        $surveyQuestion->update($request->all());
        return $surveyQuestion;
    }

    public function destroy(SurveyQuestion $surveyQuestion)
    {
        $surveyQuestion->delete();
        return response()->json(['message' => 'Pregunta eliminada']);
    }
}
