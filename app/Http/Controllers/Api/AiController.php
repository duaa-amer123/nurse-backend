<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AiController extends Controller
{
    private string $systemInstruction = 'أنت مساعد ذكي متخصص بالتمريض والعلوم الطبية فقط داخل تطبيق تعليمي لطلاب التمريض. أجب بالعربية البسيطة. إذا طلب المستخدم كود برمجة أو معلومات لا علاقة لها بالتمريض أو الطب، اعتذر بلطف وقل إنك تستطيع المساعدة في مواضيع التمريض فقط، ولا تقدم أي معلومة عن الموضوع المطلوب.';

    public function explain(Request $request)
    {
        $data = $request->validate([
            'question' => 'required|string|max:2000',
            'correct_answer' => 'required|string|max:1000',
            'user_answer' => 'nullable|string|max:1000',
        ]);

        $prompt = "طالب أجاب عن سؤال اختبار بشكل خاطئ.\n"
            . "السؤال: {$data['question']}\n"
            . "إجابة الطالب: " . ($data['user_answer'] ?? 'لم يجب') . "\n"
            . "الإجابة الصحيحة: {$data['correct_answer']}\n"
            . "اشرح في 3 إلى 5 جمل: لماذا الإجابة الصحيحة صحيحة، ولماذا إجابة الطالب خاطئة، مع معلومة تساعد على التذكر.";

        return $this->askGemini($request, $prompt, 'explanation');
    }

    public function chat(Request $request)
    {
        $data = $request->validate([
            'message' => 'required|string|max:2000',
        ]);

        return $this->askGemini($request, $data['message'], 'reply');
    }

    private function askGemini(Request $request, string $prompt, string $key)
    {
        $user = $request->user();

        if ($user->ai_requests_count >= 10) {
            return response()->json([
                'message' => 'لقد استنفدت الحد الأقصى لطلبات الذكاء الاصطناعي (10 طلبات)',
            ], 429);
        }

        $model = env('GEMINI_MODEL', 'gemini-2.5-flash');

        $response = Http::withHeaders([
            'x-goog-api-key' => env('GEMINI_API_KEY'),
            'Content-Type' => 'application/json',
        ])->timeout(30)->post(
            "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent",
            [
                'system_instruction' => [
                    'parts' => [['text' => $this->systemInstruction]],
                ],
                'contents' => [
                    ['parts' => [['text' => $prompt]]],
                ],
            ]
        );

        if ($response->failed()) {
            \Log::error('Gemini failed', ['status' => $response->status(), 'body' => $response->body()]);
            return response()->json([
                'message' => 'تعذر الاتصال بخدمة الذكاء الاصطناعي، حاول مرة أخرى',
            ], 502);
        }

        $user->increment('ai_requests_count');

        return response()->json([
            $key => $response->json('candidates.0.content.parts.0.text'),
            'remaining_requests' => 10 - $user->ai_requests_count,
        ]);
    }
}
