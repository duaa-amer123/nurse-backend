<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AiController extends Controller
{
    public function explain(Request $request)
    {
        $data = $request->validate([
            'question' => 'required|string|max:2000',
            'correct_answer' => 'required|string|max:1000',
            'user_answer' => 'nullable|string|max:1000',
        ]);

        $prompt = "أنت مدرس تمريض ودود. طالب أجاب عن سؤال اختبار بشكل خاطئ.\n"
            . "السؤال: {$data['question']}\n"
            . "إجابة الطالب: " . ($data['user_answer'] ?? 'لم يجب') . "\n"
            . "الإجابة الصحيحة: {$data['correct_answer']}\n"
            . "اشرح بالعربية البسيطة في 3 إلى 5 جمل: لماذا الإجابة الصحيحة صحيحة، ولماذا إجابة الطالب خاطئة، مع معلومة تساعد على التذكر.";

        $model = env('GEMINI_MODEL', 'gemini-2.5-flash');

        $response = Http::withHeaders([
            'x-goog-api-key' => env('GEMINI_API_KEY'),
            'Content-Type' => 'application/json',
        ])->timeout(30)->post(
            "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent",
            [
                'contents' => [
                    ['parts' => [['text' => $prompt]]],
                ],
            ]
        );

        if ($response->failed()) {
            return response()->json([
                'message' => 'تعذر الاتصال بخدمة الذكاء الاصطناعي، حاول مرة أخرى',
            ], 502);
        }

        $text = $response->json('candidates.0.content.parts.0.text');

        return response()->json([
            'explanation' => $text,
        ]);
    }
}
