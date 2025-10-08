<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Answer;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    public function checkAnswer(Request $request, $questionId)
    {
        $request->validate([
            'answer_id' => 'required|exists:answers,id'
        ]);

        $selectedAnswer = Answer::findOrFail($request->answer_id);
        $correctAnswer = Answer::where('question_id', $questionId)
            ->where('is_correct', true)
            ->first();

        return response()->json([
            'is_correct' => $selectedAnswer->is_correct,
            'message' => $selectedAnswer->is_correct
                ? 'Cevabınız doğru!'
                : 'Cevabınız yanlış. Doğru cevap: ' . $correctAnswer->answer_text,
            'correct_answer' => $correctAnswer
        ]);
    }
}
