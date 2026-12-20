<?php
namespace App\Http\Controllers;
use App\Models\Attempt;
use App\Models\Question;
use Illuminate\Http\Request;
class AttemptController extends Controller {
    public function index(Request $r) {
        $q = Attempt::with('category')->latest();
        if ($r->user()->role !== 'admin') $q->where('user_id', $r->user()->id);
        return $q->get();
    }
    public function store(Request $r) {
        $d = $r->validate([
            'category_id' => 'required|exists:categories,id',
            'answers' => 'required|array|min:1',
            'answers.*.question_id' => 'required|exists:questions,id',
            'answers.*.selected' => 'required|integer',
        ]);
        $questions = Question::whereIn('id', collect($d['answers'])->pluck('question_id'))->get()->keyBy('id');
        $score = 0; $details = [];
        foreach ($d['answers'] as $a) {
            $question = $questions[$a['question_id']];
            $correct = $question->correct_answer === $a['selected'];
            if ($correct) $score++;
            $details[] = ['question_id' => $question->id, 'correct' => $correct,
                'correct_answer' => $question->correct_answer, 'explanation' => $question->explanation];
        }
        $attempt = Attempt::create(['user_id' => $r->user()->id, 'category_id' => $d['category_id'],
            'score' => $score, 'total' => count($d['answers'])]);
        return ['attempt' => $attempt, 'details' => $details];
    }
}
